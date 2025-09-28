# Project Context: PR-SENPRU-LAB

## Project Overview

This is a Laravel 12 application for a "PR-SENPRU-LAB" project, which serves as a curriculum information system for the Software Engineering program. The application has both public and administrative interfaces.

### Main Technologies
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Bootstrap 5 for public views, custom CSS for admin views
- **Database**: SQLite (development)
- **Asset Building**: Vite with TailwindCSS
- **Authentication**: Session-based authentication

### Project Purpose
The system is designed to:
1. Display curriculum information for the Software Engineering program in a structured way
2. Allow administrators to manage program information through a dedicated admin interface
3. Support news management and slider functionality for the public site

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── PublicController.php (Handles public views)
│   │   ├── AuthController.php (Handles authentication)
│   │   ├── ProgramController.php (Handles program management)
│   │   ├── NewsController.php (Handles news management)
│   │   └── Admin/SliderController.php (Handles slider management)
│   ├── Models/
│   │   ├── Program.php (Program curriculum model)
│   │   ├── News.php (News model)
│   │   └── Slider.php (Slider model)
│   └── ...
├── database/
│   ├── migrations/ (Database schema definitions)
│   └── seeders/ (Sample data)
├── resources/
│   ├── views/ (Blade templates)
│   │   ├── index.blade.php (Public homepage)
│   │   ├── layouts/app.blade.php (Base layout)
│   │   ├── auth/login.blade.php (Login form)
│   │   ├── programs/edit.blade.php (Program edit form)
│   │   └── admin/ (Admin views for news)
│   ├── css/
│   └── js/
├── routes/
│   └── web.php (Route definitions)
├── tests/ (Test files)
└── ...
```

## Key Features

### 1. Public Interface
- Homepage displaying program information
- News section
- Responsive design using Bootstrap

### 2. Admin Interface
- Authentication system (login/logout)
- Program management (single program record)
- News management (CRUD operations)
- Slider management (CRUD operations)

### 3. Data Models
- **Program**: Core curriculum information (name, degree, credits, etc.)
- **News**: News articles with images and links
- **Slider**: Image sliders for the homepage

## Development Workflow

### Initial Setup
1. Install PHP dependencies: `composer install`
2. Install Node dependencies: `npm install`
3. Copy `.env.example` to `.env`: `cp .env.example .env`
4. Generate application key: `php artisan key:generate`
5. Create SQLite database: `touch database/database.sqlite`
6. Run migrations: `php artisan migrate --force`
7. Seed sample data: 
   - `php artisan db:seed --class=AdminUserSeeder`
   - `php artisan db:seed --class=ProgramSeeder`

### Running the Application
1. Start the development server: `php artisan serve`
2. Start Vite for asset compilation: `npm run dev` (in a separate terminal)

### Admin Access
- URL: `/login`
- Default credentials: 
  - Email: `admin@example.com`
  - Password: `secret`

### Available Commands
- Run tests: `composer test` or `php artisan test`
- Clear cache: `php artisan cache:clear`
- Regenerate autoloader: `composer dump-autoload`

## Building and Deployment

### Building Assets
- Development: `npm run dev`
- Production: `npm run build`

### Deployment Considerations
- Ensure PHP 8.2+ is available
- Configure appropriate database connection in `.env`
- Set proper file permissions for storage directories
- Run migrations during deployment: `php artisan migrate --force`

## Development Conventions

### Code Style
- Follow Laravel conventions for file structure and naming
- Use PSR-12 coding standards for PHP
- Use Blade templates for views
- Use Eloquent ORM for database interactions

### Git Workflow
- Feature branches for new functionality
- Pull requests for code review
- Meaningful commit messages

### Testing
- PHPUnit for unit and feature tests
- Test files located in `tests/` directory

## Common Tasks

### Adding New Features
1. Create new migrations if database schema changes are needed
2. Create new models if required
3. Add routes in `routes/web.php`
4. Create controllers in `app/Http/Controllers/`
5. Create views in `resources/views/`
6. Add tests in `tests/`

### Modifying Existing Features
1. Locate relevant files using the project structure above
2. Make changes following existing patterns
3. Update tests if functionality changes
4. Run tests to ensure nothing is broken

### Troubleshooting
- Check logs in `storage/logs/laravel.log`
- Clear cache if configuration changes aren't reflected
- Ensure database is properly migrated
- Verify environment variables in `.env`

## Future Improvements
- Add role-based access control beyond simple authentication
- Implement audit trails for content changes
- Add more comprehensive test coverage
- Implement slider views in the admin interface (currently missing)
- Add validation for all form inputs