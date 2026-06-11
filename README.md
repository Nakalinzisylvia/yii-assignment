<<<<<<< HEAD
# Yii2 Assignment

Three tasks built with **PHP + Yii2 Framework + PostgreSQL**:

1. **Login Screen** — Responsive login form with validation, password toggle, Remember Me, and social login placeholders.  
2. **URL Shortener** — Shorten URLs, track visit counts, redirect via short codes, and expand codes via AJAX.  
3. **Job Queue in SQL** — PostgreSQL-backed priority job queue with row-level locking via a stored procedure (`fetch_next_job()`).

---

## Requirements

- PHP 8.1+  
- Composer  
- PostgreSQL 13+  
- A web server (Apache/Nginx) or PHP's built-in server  

---

## Setup

### 1. Install dependencies

```bash
composer install
```

### 2. Configure database

Edit `config/db.php`:

```php
return [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'pgsql:host=localhost;port=5432;dbname=yii2_assignment',
    'username' => 'postgres',
    'password' => 'your_password',
    'charset'  => 'utf8',
];
```

### 3. Create the database

```bash
psql -U postgres -c "CREATE DATABASE yii2_assignment;"
```

### 4. Run migrations (or import SQL directly)

**Option A — Yii migrations:**
```bash
php yii migrate
```

**Option B — Direct SQL:**
```bash
psql -U postgres -d yii2_assignment -f sql/schema.sql
```

### 5. Set permissions

```bash
chmod 755 web/
chmod -R 777 runtime/ web/assets/
```

### 6. Start the development server

```bash
php -S localhost:8080 -t web/
```

Visit: http://localhost:8080

---

## Demo Credentials

| Username | Password  |
|----------|-----------|
| admin    | admin123  |
| demo     | demo123   |

---

## Project Structure

```
yii2-assignment/
├── config/
│   ├── web.php          # App configuration
│   └── db.php           # Database connection
├── controllers/
│   ├── SiteController.php
│   ├── UrlShortenerController.php
│   └── QueueController.php
├── models/
│   ├── User.php
│   ├── LoginForm.php
│   ├── UrlShortener.php
│   └── JobQueue.php
├── views/
│   ├── layouts/main.php
│   ├── site/{index,login}.php
│   ├── url-shortener/index.php
│   └── queue/index.php
├── sql/
│   └── schema.sql       # PostgreSQL schema + stored procedures
├── migrations/
│   └── m240101_000001_create_tables.php
└── web/
    ├── index.php
    ├── .htaccess
    ├── css/app.css
    └── js/app.js
```

---

## Key Features

### Task 2 — URL Shortener
- Generates a unique 6-character alphanumeric code per URL  
- Redirects `/<code>` → original URL and increments visit counter  
- AJAX expand tool to look up a short code without redirecting  
- Delete URLs from the dashboard  

### Task 3 — Job Queue
- Jobs have: name, JSON payload, status (`pending`/`processing`/`completed`), priority 1–10  
- **`fetch_next_job()`** — PostgreSQL stored procedure using `SELECT … FOR UPDATE SKIP LOCKED` for safe concurrent worker access  
- **`complete_job(id)`** — marks a job completed  
- **`requeue_stale_jobs(minutes)`** — re-queues jobs stuck in processing (crash recovery)  
- High-concurrency note: multiple workers can call `fetch_next_job()` simultaneously with no conflicts  

---

## Concurrency Strategy

```sql
-- fetch_next_job() core logic
UPDATE job_queue
SET status = 'processing', updated_at = NOW()
WHERE id = (
    SELECT id FROM job_queue
    WHERE status = 'pending'
    ORDER BY priority DESC, created_at ASC
    LIMIT 1
    FOR UPDATE SKIP LOCKED  -- ← key: skips rows locked by other workers
)
RETURNING *;
```

`SKIP LOCKED` ensures each worker picks a **unique** job with no blocking or deadlocks, making this suitable for high-throughput multi-worker environments.
=======
# yii-assignment
take home assignment from serveSpace
>>>>>>> 23ac8dd76b7e5e25514d3b62b92c7920422c5d01
