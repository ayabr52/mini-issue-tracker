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

📘 Mini Issue Tracker – Laravel API
A lightweight issue tracking system built with Laravel 11, designed to manage tasks and problems across multiple projects. This project showcases advanced backend architecture concepts including model relationships, custom casts, scoped queries, and transactional integrity.

 Core Entities 🧱 
Entity	Description
Project	Represents a container for related issues
User	Team members (reporter, assignee, commenter)
Issue	A task or problem with status, priority, and labels
Comment	A user-generated note attached to an issue
Label	A tag used to classify issues (e.g., priority, type)


 ## Setup Instructions
1. Clone the repository:

git clone https://github.com/your-username/mini-issue-tracker.git
cd mini-issue-tracker


2. Configure environment:

cp .env.example .env
composer install
php artisan migrate

3. Run the server:

php artisan serve


## Postman Collection
A fully documented Postman collection is included in the postman/ directory.

How to use:
Import postman/issue-tracker-collection.json into Postman

Review endpoint descriptions and sample payloads

Use the appropriate environment (localhost or production)

## API Endpoints Overview
GET /api/projects
Returns all registered projects.

POST /api/issues
Creates a new issue with status, priority, labels, and due window.

GET /api/reports/issues-with-comments
Returns all issues with their associated comment count.

GET /api/reports/completed-issues-per-user
Returns the number of closed issues reported by each user.

All endpoints are documented inside the Postman collection with examples and descriptions.

## Engineering Highlights
Accessors & Mutators for consistent formatting

Custom Casts for complex fields like due_window

Local Scopes for reusable query filters (open(), urgent())

Advanced Eloquent Queries using whereRelation, withCount

Transactions to ensure atomic operations during issue creation

## Educational Value 🎯
This project is designed to demonstrate:

Clean, maintainable Laravel architecture

Real-world use of Eloquent features

Structured API design with clear documentation

Scenarios that simulate team collaboration and reporting


