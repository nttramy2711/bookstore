# Bookstore - PHP 5.6 + MySQL 8.0 + Nginx

This starter project provides a Docker-based development environment. PHP 5.6 runs in PHP-FPM, Nginx serves the application, and MySQL 8.0 stores data.

## Requirements

- Docker Desktop
- Docker Compose v2 (`docker compose`)

## Project structure

```text
bookstore/
├── database/
│   └── init.sql
├── nginx/
│   └── default.conf
├── src/
│   ├── config/
│   │   └── database.php
│   └── index.php
├── .dockerignore
├── .gitignore
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Start

Open PowerShell in this folder and run:

```powershell
docker compose up -d --build
```

Open the application:

- http://localhost:8080

The page should display the PHP version, MySQL version, and database connection status.

## Useful commands

```powershell
# Show running services
docker compose ps

# View logs
docker compose logs

# Stop containers (keep database data)
docker compose down

# Stop containers and delete database data
docker compose down -v
```

## Database connection

From PHP, use host `db` and port `3306` (the service name inside the Docker network).
From a database client on Windows, use host `127.0.0.1` and port `3307`.

Demo database:
- Database: `bookstore`
- User: `bookstore_user`
- Password: `bookstore123`
- Root password: `root123`

Change these demo credentials before using this project beyond local practice.

## Important compatibility note

PHP 5.6 is end-of-life and should only be used when required for a legacy assignment. The MySQL 8.0 service is configured to use `mysql_native_password` for compatibility with older PHP clients. This is a local learning configuration, not a production security recommendation.

The SQL initialization script runs only when the MySQL data volume is first created. If you change `database/init.sql` after the volume already exists, the changes will not automatically be re-applied.
