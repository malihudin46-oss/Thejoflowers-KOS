<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    protected $serverKey;
    protected $clientKey;
    protected $isProduction;
    protected $apiUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->clientKey = config('services.midtrans.client_key');
        $this->isProduction = config('services.midtrans.environment', 'sandbox') === 'production';

        $this->apiUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    /**
     * Create Snap transaction token
     */
    public function createSnapToken(array $transactionDetails)
    {
        try {
            $payload = [
                'transaction_details' => $transactionDetails,
                'credit_card' => [
                    'secure' => true,
                ],
                'enabled_payments' => [
                    'credit_card',
                    'gopay',
                    'shopeepay',
                    'bca_va',
                    'bni_va',
                    'bri_va',
                    'permata_va',
                    'cimb_va',
                    'echannel',
                    'other_va',
                    'qris',
                ],
            ];

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
            ])->post($this->apiUrl . '/transaction', $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Midtrans API Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Midtrans Service Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get transaction status
     */
    public function getTransactionStatus(string $orderId)
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
            ])->get($this->apiUrl . '/transaction/' . $orderId . '/status');

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Midtrans Status Check Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Midtrans Status Check Service Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Cancel transaction
     */
    public function cancelTransaction(string $orderId)
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
            ])->post($this->apiUrl . '/transaction/' . $orderId . '/cancel');

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Midtrans Cancel Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Refund transaction
     */
    public function refundTransaction(string $orderId)
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
            ])->post($this->apiUrl . '/transaction/' . $orderId . '/refund');

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Midtrans Refund Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get client key for frontend
     */
    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    /**
     * Get Snap URL for redirect
     */
    public function getSnapUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Handle webhook notification
     */
    public function handleNotification(array $notification)
    {
        try {
            // Verify notification signature
            $signatureKey = $notification['signature_key'] ?? '';
            $orderId = $notification['order_id'] ?? '';
            $statusCode = $notification['status_code'] ?? '';
            $grossAmount = $notification['gross_amount'] ?? '';

            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

            if ($signatureKey !== $expectedSignature) {
                Log::warning('Invalid Midtrans webhook signature');
                return false;
            }

            // Process the notification based on transaction status
            $transactionStatus = $notification['transaction_status'] ?? '';
            $fraudStatus = $notification['fraud_status'] ?? '';

            return [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $notification['payment_type'] ?? '',
                'transaction_time' => $notification['transaction_time'] ?? '',
                'settlement_time' => $notification['settlement_time'] ?? null,
                'gross_amount' => $grossAmount,
                'raw_notification' => $notification,
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return false;
        }
    }
}