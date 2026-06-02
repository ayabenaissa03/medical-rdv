# Medical RDV

A Laravel application for managing medical appointments with authentication, appointment CRUD, live search, and JSON API support.

## Installation

1. Clone the repository:

```bash
git clone <your-repository-url> medical-rdv
cd medical-rdv
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install frontend dependencies:

```bash
npm install
```

4. Copy the environment file and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure the database in `.env`.

6. Run migrations and seeders:

```bash
php artisan migrate --seed
```

7. Build frontend assets:

```bash
npm run dev
```

8. Start the application:

```bash
php artisan serve
```

The application will run by default at `http://127.0.0.1:8000`.

## Default Login Credentials

Use the seeded administrator account to log in:

- Email: `admin@test.com`
- Password: `123456`

## API Endpoints

The application exposes a JSON API for external appointment management.

### List Appointments

- URL: `GET /api/appointments`
- Response: JSON array of appointments with related user and service information.

Example response:

```json
[
  {
    "id": 1,
    "user_id": 2,
    "service_id": 1,
    "appointment_date": "2026-06-15",
    "appointment_time": "10:30:00",
    "status": "pending",
    "created_at": "2026-06-02T08:00:00.000000Z",
    "updated_at": "2026-06-02T08:00:00.000000Z",
    "user": {
      "id": 2,
      "name": "Jane Doe",
      "email": "jane@example.com"
    },
    "service": {
      "id": 1,
      "name": "Cardiology",
      "price": 200
    }
  }
]
```

### Create Appointment

- URL: `POST /api/appointments`
- Content-Type: `application/json`
- Required fields:
  - `user_id` (existing user ID)
  - `service_id` (existing service ID)
  - `appointment_date` (`YYYY-MM-DD`)
  - `appointment_time` (`HH:MM:SS` or `HH:MM`)
- Optional field:
  - `status` (`pending`, `confirmed`, or `cancelled`)

Example request:

```bash
curl -X POST http://127.0.0.1:8000/api/appointments \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 2,
    "service_id": 1,
    "appointment_date": "2026-06-20",
    "appointment_time": "14:00",
    "status": "pending"
  }'
```

Example response:

```json
{
  "id": 21,
  "user_id": 2,
  "service_id": 1,
  "appointment_date": "2026-06-20",
  "appointment_time": "14:00:00",
  "status": "pending",
  "created_at": "2026-06-02T09:00:00.000000Z",
  "updated_at": "2026-06-02T09:00:00.000000Z",
  "user": {
    "id": 2,
    "name": "Jane Doe",
    "email": "jane@example.com"
  },
  "service": {
    "id": 1,
    "name": "Cardiology",
    "price": 200
  }
}
```

## Notes

- The API endpoints are available under the default Laravel prefix `/api`.
- Creating a new appointment sends a confirmation email to the appointment user.
- The application includes appointment management, modal delete confirmation, quick-add appointment modal, and live AJAX search.
- To reset the database and seed again:

```bash
php artisan migrate:fresh --seed
```
