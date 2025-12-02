<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RajaOngkirService
{
    protected $apiKey;
    protected $accountType;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.rajaongkir.api_key');
        $this->accountType = config('services.rajaongkir.account_type', 'starter');

        $this->apiUrl = match ($this->accountType) {
            'starter' => 'https://api.rajaongkir.com/starter',
            'basic' => 'https://api.rajaongkir.com/basic',
            'pro' => 'https://pro.rajaongkir.com/api',
            default => 'https://api.rajaongkir.com/starter',
        };
    }

    /**
     * Get all provinces
     */
    public function getProvinces()
    {
        return Cache::remember('rajaongkir_provinces', 3600, function () {
            try {
                $response = Http::withHeaders([
                    'key' => $this->apiKey,
                ])->get($this->apiUrl . '/province');

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['rajaongkir']['results'] ?? [];
                }

                Log::error('RajaOngkir Provinces Error: ' . $response->body());
                return [];

            } catch (\Exception $e) {
                Log::error('RajaOngkir Provinces Service Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get cities by province
     */
    public function getCities(string $provinceId = null)
    {
        $cacheKey = $provinceId ? "rajaongkir_cities_{$provinceId}" : 'rajaongkir_cities_all';

        return Cache::remember($cacheKey, 3600, function () use ($provinceId) {
            try {
                $url = $provinceId
                    ? $this->apiUrl . "/city?province={$provinceId}"
                    : $this->apiUrl . '/city';

                $response = Http::withHeaders([
                    'key' => $this->apiKey,
                ])->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['rajaongkir']['results'] ?? [];
                }

                Log::error('RajaOngkir Cities Error: ' . $response->body());
                return [];

            } catch (\Exception $e) {
                Log::error('RajaOngkir Cities Service Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get subdistricts by city (Pro account only)
     */
    public function getSubdistricts(string $cityId)
    {
        if ($this->accountType !== 'pro') {
            return [];
        }

        $cacheKey = "rajaongkir_subdistricts_{$cityId}";

        return Cache::remember($cacheKey, 3600, function () use ($cityId) {
            try {
                $response = Http::withHeaders([
                    'key' => $this->apiKey,
                ])->get($this->apiUrl . "/subdistrict?city={$cityId}");

                if ($response->successful()) {
                    $data = $response->json();
                    return $data['rajaongkir']['results'] ?? [];
                }

                Log::error('RajaOngkir Subdistricts Error: ' . $response->body());
                return [];

            } catch (\Exception $e) {
                Log::error('RajaOngkir Subdistricts Service Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Calculate shipping cost
     */
    public function getCost(array $origin, array $destination, int $weight, array $couriers = ['jne', 'tiki', 'pos'])
    {
        try {
            $payload = [
                'origin' => $origin,
                'destination' => $destination,
                'weight' => $weight,
                'courier' => implode(':', $couriers),
            ];

            $response = Http::withHeaders([
                'key' => $this->apiKey,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post($this->apiUrl . '/cost', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $data['rajaongkir']['results'] ?? [];
            }

            Log::error('RajaOngkir Cost Error: ' . $response->body());
            return [];

        } catch (\Exception $e) {
            Log::error('RajaOngkir Cost Service Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get international shipping cost (Pro account only)
     */
    public function getInternationalCost(array $origin, string $destination, int $weight, array $couriers = ['pos', 'tiki', 'jne'])
    {
        if ($this->accountType !== 'pro') {
            return [];
        }

        try {
            $payload = [
                'origin' => $origin,
                'destination' => $destination,
                'weight' => $weight,
                'courier' => implode(':', $couriers),
            ];

            $response = Http::withHeaders([
                'key' => $this->apiKey,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post($this->apiUrl . '/internationalCost', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $data['rajaongkir']['results'] ?? [];
            }

            Log::error('RajaOngkir International Cost Error: ' . $response->body());
            return [];

        } catch (\Exception $e) {
            Log::error('RajaOngkir International Cost Service Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get waybill tracking
     */
    public function getWaybill(string $waybill, string $courier)
    {
        try {
            $payload = [
                'waybill' => $waybill,
                'courier' => $courier,
            ];

            $response = Http::withHeaders([
                'key' => $this->apiKey,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post($this->apiUrl . '/waybill', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $data['rajaongkir']['result'] ?? null;
            }

            Log::error('RajaOngkir Waybill Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('RajaOngkir Waybill Service Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Find city by name
     */
    public function findCityByName(string $cityName, string $provinceName = null)
    {
        $cities = $this->getCities();

        return collect($cities)->first(function ($city) use ($cityName, $provinceName) {
            $nameMatch = str_contains(strtolower($city['city_name']), strtolower($cityName));

            if ($provinceName) {
                $provinceMatch = str_contains(strtolower($city['province']), strtolower($provinceName));
                return $nameMatch && $provinceMatch;
            }

            return $nameMatch;
        });
    }

    /**
     * Find province by name
     */
    public function findProvinceByName(string $provinceName)
    {
        $provinces = $this->getProvinces();

        return collect($provinces)->first(function ($province) use ($provinceName) {
            return str_contains(strtolower($province['province']), strtolower($provinceName));
        });
    }

    /**
     * Format address for RajaOngkir API
     */
    public function formatAddress(string $cityId, string $subdistrictId = null): array
    {
        if ($subdistrictId && $this->accountType === 'pro') {
            return [
                'city_id' => $cityId,
                'subdistrict_id' => $subdistrictId,
            ];
        }

        return [
            'city_id' => $cityId,
        ];
    }

    /**
     * Clear cache
     */
    public function clearCache(): void
    {
        Cache::forget('rajaongkir_provinces');
        Cache::forget('rajaongkir_cities_all');

        // Clear all city caches
        $cities = $this->getCities();
        foreach ($cities as $city) {
            Cache::forget("rajaongkir_cities_{$city['province_id']}");
        }
    }
}