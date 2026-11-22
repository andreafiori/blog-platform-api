# Blog Platform API

A RESTful blogging platform API built with Laravel, following the [Roadmap.sh Blogging Platform API](https://roadmap.sh/projects/blogging-platform-api) specification.

## Requirements

- PHP 8.4.1 or newer
- Composer
- MySQL (or SQLite for local/in-memory testing)

## Installation

1. **Install PHP dependencies:**

   ```bash
   composer install

2. **Run migrations:**

   ```bash
   php artisan migrate

## Public endpoints (with sample data)

/register
{
	"name": "John Doe",
	"email": "john@example.com",
	"password": "password",
	"password_confirmation": "password"
}

/login
{
   "email": "john@example.com",
   "password": "password"
}

## Protected endpoints (with sample data)

Protected endpoints must be executed with the header "Authentication: Bearer <session_id>"

GET /posts
GET /postt/1
POST /post
PUT /post
DELETE /post/1

/logout

## Testing

Run unit tests

    ```bash
    php artisan test
