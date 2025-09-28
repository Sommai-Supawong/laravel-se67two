# System Documentation

## Overview

This is a Laravel 12 application for a curriculum information system for the Software Engineering program (PR-SENPRU-LAB). The system serves both public and administrative interfaces to manage and display curriculum information.

## Architecture

The system follows the Model-View-Controller (MVC) pattern with the following layers:

- **Models**: Handle data and business logic (Eloquent ORM)
- **Views**: Handle presentation using Blade templates
- **Controllers**: Handle requests and coordinate between models and views

## Key Features

1. **Public Interface**
   - Homepage displaying program information
   - News section
   - Responsive design using Bootstrap

2. **Admin Interface**
   - Authentication system (login/logout)
   - Program management (single program record)
   - News management (CRUD operations)
   - Slider management (CRUD operations)
   - Footer management (CRUD operations)

3. **Data Models**
   - Program: Core curriculum information
   - News: News articles with images and links
   - Slider: Image sliders for the homepage
   - Footer: Website footer information

## Technical Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Bootstrap 5 for public views, custom CSS for admin views
- **Database**: SQLite (development)
- **Asset Building**: Vite with TailwindCSS
- **Authentication**: Session-based authentication

## Footer Management

The footer management system was recently enhanced with caching to ensure:
- Efficient loading of footer data on public pages
- Immediate visibility of changes after updates
- Proper validation of URL fields
- Error handling for invalid data

## Database Schema

The system uses the following main tables:
- programs: Curriculum information
- news: News articles
- sliders: Homepage slider images
- footers: Website footer information
- Various related tables for activities, faculty, careers, etc.

## Development Workflow

1. Install PHP dependencies: `composer install`
2. Install Node dependencies: `npm install`
3. Copy `.env.example` to `.env`: `cp .env.example .env`
4. Generate application key: `php artisan key:generate`
5. Create SQLite database: `touch database/database.sqlite`
6. Run migrations: `php artisan migrate --force`
7. Seed sample data: 
   - `php artisan db:seed --class=AdminUserSeeder`
   - `php artisan db:seed --class=ProgramSeeder`