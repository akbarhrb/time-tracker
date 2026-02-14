# TimeTracker Setup

## Prerequisites
- Docker
- Docker Compose

## Setup (Docker Required)
1. Start containers:
```bash
docker-compose up -d
```

2. Enter app container:
```bash
docker exec -it timetracker_app bash
```

3. Install dependencies and prepare env:
```bash
composer install
cp .env.example .env
php artisan key:generate
```

4. Update DB config in `.env` for Docker:
```env
DB_CONNECTION=mysql
DB_HOST=timetracker_db
DB_PORT=3306
DB_DATABASE=timetracker
DB_USERNAME=root
DB_PASSWORD=root
```

5. Run migrations and seeders:
```bash
php artisan migrate --seed
```

6. Build frontend assets:
```bash
npm install
npm run build
```

7. Clear caches (recommended):
```bash
php artisan optimize:clear
```

## Access URLs
- Docker (nginx): `http://localhost:8080`
- Admin login: `/admin/login`
- Portal login (non-admin): `/login`
- Portal dashboard (non-admin after login): `/`

## Seeded Demo Users
- `admin@demo.com` / `demo123` (`Admin`)
- `secretary@demo.com` / `demo123` (`Admin-Secretary`)
- `accounting@demo.com` / `demo123` (`Admin-Accounting`)
- `manager@demo.com` / `demo123` (`Manager`)
- `employee@demo.com` / `demo123` (`Employee`)
- `partner@demo.com` / `demo123` (`Partner`)
- `regional@demo.com` / `demo123` (`Regional-Partner`)
