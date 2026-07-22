# InnKeep Hotel Booking System - Architecture Diagram

## System Overview
This is a Laravel-based hotel booking management system with both web UI and API interfaces.

## Architecture Diagram

```mermaid
graph TB
    subgraph "Client Layer"
        WEB[Web Browser - Blade Views]
        API[API Client - Postman/External]
    end
    
    subgraph "Route Layer"
        WEB_ROUTES[web.php]
        API_ROUTES[api.php]
        AUTH_ROUTES[auth.php]
    end
    
    subgraph "Middleware Layer"
        AUTH[auth:sanctum]
        OTP[otp.verified]
        GUEST[guest middleware]
    end
    
    subgraph "Controller Layer"
        BC[BookingController]
        RC[RoomController]
        RTC[RoomTypeController]
        GC[GuestController]
        PC[ProfileController]
        AC[AuthController]
        OC[OtpVerificationController]
        API_BC[Api/BookingController]
    end
    
    subgraph "Model Layer"
        USER[User]
        BOOKING[Booking]
        ROOM[Room]
        ROOM_TYPE[RoomType]
        GUEST[Guest]
        OTP[Otp]
    end
    
    subgraph "Service Layer"
        NOTIFICATIONS[Notifications]
        PDF[DomPDF]
    end
    
    subgraph "Database Layer"
        DB[(MySQL/SQLite)]
    end
    
    subgraph "External Services"
        EMAIL[Email Service]
    end
    
    WEB --> WEB_ROUTES
    API --> API_ROUTES
    
    WEB_ROUTES --> AUTH_ROUTES
    WEB_ROUTES --> AUTH
    WEB_ROUTES --> OTP
    
    AUTH_ROUTES --> AC
    AUTH_ROUTES --> OC
    
    WEB_ROUTES --> BC
    WEB_ROUTES --> RC
    WEB_ROUTES --> RTC
    WEB_ROUTES --> GC
    WEB_ROUTES --> PC
    
    API_ROUTES --> AUTH
    API_ROUTES --> API_BC
    
    BC --> BOOKING
    BC --> ROOM
    BC --> NOTIFICATIONS
    
    RC --> ROOM
    RC --> ROOM_TYPE
    
    RTC --> ROOM_TYPE
    
    GC --> GUEST
    
    AC --> USER
    AC --> OTP
    
    OC --> OTP
    
    API_BC --> BOOKING
    API_BC --> ROOM
    
    USER --> BOOKING
    ROOM_TYPE --> ROOM
    ROOM --> BOOKING
    GUEST --> BOOKING
    
    BOOKING --> DB
    ROOM --> DB
    ROOM_TYPE --> DB
    USER --> DB
    GUEST --> DB
    OTP --> DB
    
    NOTIFICATIONS --> EMAIL
    BC --> PDF
```

## Data Flow Diagrams

### Guest Booking Workflow

```mermaid
sequenceDiagram
    participant G as Guest
    participant W as Web Routes
    participant BC as BookingController
    participant S as Session
    participant M as Models
    participant N as Notifications
    participant E as Email
    
    G->>W: GET /booking-wizard/welcome
    W->>BC: wizardWelcome()
    BC->>S: Clear session data
    BC-->>G: Show welcome view
    
    G->>W: POST /booking-wizard/room
    W->>BC: wizardRoomStore()
    BC->>M: Validate room & dates
    BC->>M: Calculate price
    BC->>S: Store booking data
    BC-->>G: Redirect to upload
    
    G->>W: POST /booking-wizard/upload
    W->>BC: wizardUploadStore()
    BC->>S: Store ID image path
    BC-->>G: Redirect to confirm
    
    G->>W: POST /booking-wizard/confirm
    W->>BC: wizardConfirmStore()
    BC->>M: Check room availability
    BC->>M: Create booking
    BC->>M: Update room status
    BC->>N: Send notification
    N->>E: Email booking confirmation
    BC->>S: Clear session
    BC-->>G: Redirect to receipt
```

### Admin Dashboard Workflow

```mermaid
sequenceDiagram
    participant A as Admin
    participant W as Web Routes
    participant M as Middleware
    participant C as Controllers
    participant Mdl as Models
    participant DB as Database
    
    A->>W: GET /dashboard
    W->>M: auth + otp.verified
    M->>C: Dashboard data
    C->>Mdl: Get stats
    Mdl->>DB: Query bookings/rooms
    DB-->>Mdl: Data
    Mdl-->>C: Aggregated stats
    C-->>A: Dashboard view
    
    A->>W: POST /bookings/{id}/check-out
    W->>M: auth + otp.verified
    M->>C: checkOut()
    C->>Mdl: Update booking status
    C->>Mdl: Update room status
    Mdl->>DB: Save changes
    C-->>A: Success message
```

### API Workflow

```mermaid
sequenceDiagram
    participant C as API Client
    participant A as API Routes
    participant M as Sanctum Auth
    participant BC as BookingController
    participant Mdl as Models
    participant DB as Database
    
    C->>A: POST /api/login
    A->>Mdl: Validate credentials
    Mdl->>DB: Check user
    DB-->>Mdl: User data
    Mdl-->>A: Generate token
    A-->>C: Bearer token
    
    C->>A: GET /api/bookings
    A->>M: Validate token
    M->>BC: index()
    BC->>Mdl: Get bookings
    Mdl->>DB: Query
    DB-->>Mdl: Booking data
    Mdl-->>BC: Bookings
    BC-->>C: JSON response
    
    C->>A: POST /api/bookings
    A->>M: Validate token
    M->>BC: store()
    BC->>Mdl: Create booking
    Mdl->>DB: Insert
    BC-->>C: JSON response
```

## Model Relationships

```mermaid
erDiagram
    USER ||--o{ BOOKING : creates
    USER {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }
    
    ROOM_TYPE ||--o{ ROOM : has
    ROOM_TYPE {
        bigint id PK
        string name
        text description
        decimal base_price
        integer max_occupancy
        string image
    }
    
    ROOM ||--o{ BOOKING : accommodates
    ROOM {
        bigint id PK
        bigint room_type_id FK
        string room_number UK
        integer floor
        string status
        string image
    }
    
    BOOKING {
        bigint id PK
        bigint user_id FK
        bigint room_id FK
        string guest_name
        integer guest_count
        string status
        date check_in_date
        date check_out_date
        decimal total_price
        string reservation_code UK
        string id_image
        text special_requests
    }
    
    GUEST ||--o{ BOOKING : makes
    GUEST {
        bigint id PK
        string full_name
        string email
        string phone
    }
    
    OTP {
        bigint id PK
        string email
        string code_hash
        timestamp expires_at
    }
```

## Key Features

### Authentication & Security
- Laravel Sanctum for API token authentication
- Session-based authentication for web
- OTP verification middleware for additional security
- Role-based access control (admin/guest)

### Booking System
- Multi-step booking wizard for guests
- Room availability checking with date overlap prevention
- Automatic price calculation based on room type and duration
- ID image upload requirement
- Reservation code generation (INK-YYYY-NNNN format)

### Admin Features
- Dashboard with statistics (occupancy rate, revenue, bookings)
- Room and room type management
- Booking management (create, edit, delete, check-out)
- Guest management
- PDF receipt generation

### API Endpoints
- POST /api/login - Authentication
- POST /api/register - User registration
- GET /api/bookings - List bookings (protected)
- POST /api/bookings - Create booking (protected)
- GET /api/availability - Check room availability
- GET /api/stats - Dashboard statistics
- GET /api/room-types - List room types

### Notifications
- Login notification email
- Booking confirmation email
- OTP code email

## Technology Stack

- **Framework**: Laravel 13.8
- **PHP**: 8.3+
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Sanctum
- **PDF Generation**: barryvdh/laravel-dompdf
- **Frontend**: Blade Templates, Vite
- **Testing**: Pest PHP
