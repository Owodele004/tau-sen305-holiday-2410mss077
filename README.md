# TAU SEN305 – Multi-User Blog Application

A full-stack multi-user blogging platform built with Laravel, PHP, and MySQL. The application provides web-based blog management and a RESTful API secured with JSON Web Tokens (JWT).

## Student Information

- **Name:** Abisade Owodele
- **Matric Number:** 2410MSS077
- **Course:** SEN 305
- **Framework:** Laravel 12
- **Language:** PHP 8.3.38
- **Composer:** 2.11.4
- **Database:** MySQL
- **API Authentication:** JWT
- **Frontend:** Blade and Bootstrap

## Features

### Web Application
- User registration, login, and logout.
- Public homepage displaying published blog posts.
- Individual blog post pages.
- Search posts by title and body.
- Filter posts by category.
- Create, edit, and delete personal blog posts.
- Publish posts or save them as drafts.
- Add comments to published posts.
- Delete personal comments.
- Pagination and form validation.
- Ownership protection for posts and comments.

### RESTful API

The API uses the `/api/v1` prefix and returns JSON responses.

**Authentication**
- User registration.
- User login.
- Retrieve authenticated user details.
- Refresh JWT access tokens.
- Logout.

**Blog API**
- Retrieve all published posts.
- Retrieve individual published posts.
- Search posts.
- Filter posts by category.
- Create posts.
- Update personal posts.
- Delete personal posts.

**Category API**
- Retrieve all categories.

**Comment API**
- Add comments to published posts.
- Delete personal comments.

### Security
- JWT-based API authentication.
- Protected API endpoints.
- Ownership verification to prevent unauthorized modifications.
- Request validation.
- Appropriate HTTP response codes, including 401, 403, 404, and 422.

## Project Structure

```text
tau-sen305-holiday-2410mss077/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Resources/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
│   └── api_collection.json
├── public/
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── screenshots/
├── tests/
├── .env.example
└── README.md
```

## Installation and Setup

### Requirements
- PHP 8.3 or later
- Composer
- MySQL
- Node.js and npm
- Laragon or another compatible local development environment

### 1. Clone the repository

```bash
git clone https://github.com/Owodele004/tau-sen305-holiday-2410mss077.git
```

### 2. Enter the project directory

```bash
cd tau-sen305-holiday-2410mss077
```

### 3. Install dependencies

```bash
composer install
npm install
```

### 4. Configure environment variables

Copy `.env.example` to `.env` and configure your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tau_sen305_blog
DB_USERNAME=root
DB_PASSWORD=
```

Create the `tau_sen305_blog` database in MySQL.

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Run database migrations and seeders

```bash
php artisan migrate --seed
```

### 7. Generate JWT secret

```bash
php artisan jwt:secret
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## API Endpoints

Base URL: `http://127.0.0.1:8000/api/v1`

| Method | Endpoint | Access |
|---|---|---|
| POST | `/auth/register` | Public |
| POST | `/auth/login` | Public |
| GET | `/auth/me` | Protected |
| POST | `/auth/refresh` | Protected |
| POST | `/auth/logout` | Protected |
| GET | `/categories` | Public |
| GET | `/posts` | Public |
| GET | `/posts/{post}` | Public |
| POST | `/posts` | Protected |
| PUT | `/posts/{post}` | Protected |
| DELETE | `/posts/{post}` | Protected |
| POST | `/posts/{post}/comments` | Protected |
| DELETE | `/comments/{comment}` | Protected |

### API Authentication

Protected endpoints require a JWT access token.

In Postman, select:

`Authorization → Bearer Token`

Paste the access token returned by the login endpoint.

### Search and Filtering Examples

Search posts:

```text
GET /api/v1/posts?search=Laravel
```

Filter posts by category:

```text
GET /api/v1/posts?category=technology
```

## API Testing

The project includes a Postman collection containing the API requests.

Import the collection from:

```text
docs/api_collection.json
```

The collection covers authentication, public endpoints, post management, and comment management.

## Database Structure

The application uses four main database tables:

- **users:** Stores registered user information.
- **categories:** Stores blog post categories.
- **posts:** Stores blog posts, their authors, categories, and publication status.
- **comments:** Stores comments associated with posts and users.

Eloquent relationships are used to manage associations between these models.

## Screenshots

Application screenshots and API testing evidence are stored in the `screenshots/` directory.

GitHub: https://github.com/Owodele004