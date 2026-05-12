# SrsBsns Symfony Contact Assessment

A modern Symfony 8 contact management application built as part of the SrsBsns technical assessment.

This project demonstrates:

- Layered Symfony architecture
- Domain-driven structure
- Contact form handling
- Database persistence
- Transactional email notifications
- Admin dashboard workflows
- API development
- reCAPTCHA protection
- Authentication
- Service-based business logic

---

# Features

## Public Contact Form

Users can:

- Submit contact requests
- Receive confirmation emails
- Pass Google reCAPTCHA v3 protection
- Persist submissions into MySQL

---

## Admin Dashboard

Protected admin functionality includes:

- View all submissions
- View full contact details
- Update contact statuses
- Track submission sources
- Review API-created records

Admin routes are protected using Symfony Security.

---

## Transactional Emails

The system sends:

- User confirmation emails
- Internal admin notification emails

Mail delivery is configured using Symfony Mailer and Mailpit for local development.

---

## API Endpoint

The application exposes a JSON API endpoint:

```http
POST /api/contacts
```

Example payload:

```json
{
    "name": "API Test User",
    "email": "api@example.com",
    "phone": "+27844558874",
    "message": "Created through API"
}
```

---

# Tech Stack

- PHP 8.5
- Symfony 8
- Doctrine ORM
- MySQL 8
- Twig
- Bootstrap 5
- Symfony Mailer
- Symfony Messenger
- Mailpit
- reCAPTCHA v3

---

# Project Structure

```text
src/
├── Application/
├── Domain/
├── Infrastructure/
└── Presentation/
```

Architecture responsibilities:

| Layer          | Responsibility                   |
| -------------- | -------------------------------- |
| Domain         | Entities, enums, business rules  |
| Application    | DTOs and use-case services       |
| Infrastructure | Mailer implementations           |
| Presentation   | Controllers, forms and templates |

---

# Local Setup

## Requirements

- PHP 8.5+
- Composer
- Docker Desktop
- MySQL
- Symfony CLI

---

# Installation

Clone the repository:

```bash
git clone <your-repository-url>
cd srsbsns-contact-assessment
```

Install dependencies:

```bash
composer install
```

Configure environment variables:

```bash
cp .env .env.local
```

Update database credentials inside `.env.local`.

---

# Database Setup

Run migrations:

```bash
php bin/console doctrine:migrations:migrate
```

---

# Run Application

Start Symfony server:

```bash
symfony server:start
```

Application:

```text
http://127.0.0.1:8001
```

Admin dashboard:

```text
http://127.0.0.1:8001/admin/contacts
```

---

# Authentication

Admin dashboard credentials:

```text
Username: admin
Password: admin123
```

---

# Mailpit Setup

Start Mailpit:

```bash
docker compose up -d
```

Mailpit UI:

```text
http://127.0.0.1:65285
```

---

# Running Tests

```bash
php vendor/bin/phpunit
```

---

# reCAPTCHA

Google reCAPTCHA v3 is enabled for production/dev environments and disabled in automated test environments.

---

# Assessment Highlights

Additional functionality implemented beyond minimum requirements:

- Admin dashboard
- Contact detail pages
- Contact status workflow
- Protected admin routes
- Transactional email system
- API endpoint
- Source tracking (Website/API)
- Layered architecture design
- Clean commit history

---

# Author

Sivuyile Parkies
hello@sivuyileparkies.co.za
https://sivuyileparkies.co.za/
