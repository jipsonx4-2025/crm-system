<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# CRM System - Contact Management Service

## Assumptions Made
1. Email is the unique identifier for contacts (prevents duplicates)
2. Only leads with email addresses create contacts
3. B2B leads use company_name and contact_person for contact details
4. B2C leads use firstname and lastname for contact details
5. Phone numbers are optional
6. Authentication is not required for this test
7. API responses are in JSON format
8. Database uses MySQL with InnoDB engine

## Requirements
- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Laravel 13.x

## Installation

```bash
# Clone repository
git clone https://github.com/jipsonx4-2025/crm-system
cd crm-system

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_system
DB_USERNAME=root
DB_PASSWORD=yourpassword

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Run all tests
php artisan test

# Run specific test
php artisan test --filter=ContactServiceTest
php artisan test --filter=AccountContactTest
php artisan test --filter=LeadContactTest


# Example Requests

Create an Account (Auto-creates Contact)
bash
curl -X POST http://localhost:8000/api/accounts \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Acme Corp",
    "contact_first_name": "John",
    "contact_last_name": "Doe",
    "email": "john@acme.com",
    "phone": "1234567890"
  }'

Create a B2C Lead
bash
curl -X POST http://localhost:8000/api/leads \
  -H "Content-Type: application/json" \
  -d '{
    "account_id": 1,
    "firstname": "Jane",
    "lastname": "Smith",
    "email": "jane@example.com",
    "status": "new"
  }'

Create a B2B Lead
bash
curl -X POST http://localhost:8000/api/leads \
  -H "Content-Type: application/json" \
  -d '{
    "account_id": 1,
    "email": "info@business.com",
    "business": "1",
    "company_name": "Tech Solutions BV",
    "contact_person": "Peter van der Meer"
  }'


#Minimum Tests Required:

#Unit Test - ContactServiceTest.php
Test creating contact from account source
Test creating contact from lead source
Test updating existing contact by email
Test handling of invalid data

#Feature Test - AccountContactTest.php
Test account creation auto-creates contact
Test validation errors

#Feature Test - LeadContactTest.php
Test lead creation auto-creates contact
Test B2B lead creates contact with company info
Test lead without email doesnt create contact
Test filtering leads by status

# API Endpoints
# Accounts
Method	Endpoint	                Description
GET	    /api/accounts	            List all accounts
POST	/api/accounts	            Create account (auto-creates contact)
GET	    /api/accounts/{id}	        Get specific account

#Leads
GET	    /api/leads	                List all leads (with filters)
POST	/api/leads	                Create lead (auto-creates contact if email provided)
GET	    /api/leads/{lead}	        Get specific lead
PUT	    /api/leads/{lead}	        Update lead
DELETE	/api/leads/{lead}	        Delete lead
POST	/api/leads/{lead}/complete	Mark lead as completed

#Contacts
Method	Endpoint	                Description
GET	    /api/contacts	            List all contacts
GET	    /api/contacts/{email}	    Get contact by email

