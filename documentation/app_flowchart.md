flowchart TD
    A[User requests URL] --> B[Web route matched]
    B --> C[Controller action invoked]
    C --> D[Fetch data from database]
    D --> E[Inertia render response]
    E --> F[HandleInertiaRequests middleware]
    F --> G[Blade template served]
    G --> H[Initialize Vue and Inertia in app js]
    H --> I[Mount Vue component with props]
    I --> J[Render UI]
    J --> K[User interacts]
    K --> L[XHR request by Inertia]
    L --> C