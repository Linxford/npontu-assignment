@echo off
REM Activity Tracker Setup Script for Windows
REM This script creates the complete directory structure for the Laravel project

echo ==================================================
echo Activity Tracker - Project Setup Script (Windows)
echo ==================================================
echo.

REM Check if we're in a Laravel project
if not exist "artisan" (
    echo Error: This doesn't appear to be a Laravel project directory.
    echo Please run this script from your Laravel project root.
    echo.
    echo To create a new Laravel project, run:
    echo composer create-project laravel/laravel activity-tracker
    echo cd activity-tracker
    echo Then run this script again.
    pause
    exit /b 1
)

echo [OK] Laravel project detected
echo.

REM Create directory structure
echo Creating directory structure...

REM Migrations directory
if not exist "database\migrations" mkdir "database\migrations"

REM Models directory
if not exist "app\Models" mkdir "app\Models"

REM Controllers directory
if not exist "app\Http\Controllers" mkdir "app\Http\Controllers"
if not exist "app\Http\Controllers\Auth" mkdir "app\Http\Controllers\Auth"

REM Requests directory
if not exist "app\Http\Requests" mkdir "app\Http\Requests"

REM Services directory
if not exist "app\Services" mkdir "app\Services"

REM Views directories
if not exist "resources\views\layouts" mkdir "resources\views\layouts"
if not exist "resources\views\activities" mkdir "resources\views\activities"
if not exist "resources\views\activity-types" mkdir "resources\views\activity-types"
if not exist "resources\views\auth" mkdir "resources\views\auth"

REM Seeders directory
if not exist "database\seeders" mkdir "database\seeders"

REM Factories directory
if not exist "database\factories" mkdir "database\factories"

REM Tests directory
if not exist "tests\Feature" mkdir "tests\Feature"

echo [OK] Directory structure created
echo.

REM Create empty files with comments for easy identification
echo Creating placeholder files...

REM Migrations
echo ^<?php > "database\migrations\2024_01_01_000000_add_fields_to_users_table.php"
echo // TODO: Paste migration code here for adding phone and department to users table >> "database\migrations\2024_01_01_000000_add_fields_to_users_table.php"

echo ^<?php > "database\migrations\2024_01_01_000001_create_activity_types_table.php"
echo // TODO: Paste activity_types migration code here >> "database\migrations\2024_01_01_000001_create_activity_types_table.php"

echo ^<?php > "database\migrations\2024_01_01_000002_create_activities_table.php"
echo // TODO: Paste activities migration code here >> "database\migrations\2024_01_01_000002_create_activities_table.php"

echo ^<?php > "database\migrations\2024_01_01_000003_create_activity_logs_table.php"
echo // TODO: Paste activity_logs migration code here >> "database\migrations\2024_01_01_000003_create_activity_logs_table.php"

REM Models
echo ^<?php > "app\Models\ActivityType.php"
echo // TODO: Paste ActivityType model code here >> "app\Models\ActivityType.php"

echo ^<?php > "app\Models\Activity.php"
echo // TODO: Paste Activity model code here >> "app\Models\Activity.php"

echo ^<?php > "app\Models\ActivityLog.php"
echo // TODO: Paste ActivityLog model code here >> "app\Models\ActivityLog.php"

REM Controllers
echo ^<?php > "app\Http\Controllers\ActivityController.php"
echo // TODO: Paste ActivityController code here >> "app\Http\Controllers\ActivityController.php"

echo ^<?php > "app\Http\Controllers\ActivityTypeController.php"
echo // TODO: Paste ActivityTypeController code here >> "app\Http\Controllers\ActivityTypeController.php"

echo ^<?php > "app\Http\Controllers\Auth\RegisterController.php"
echo // TODO: Paste RegisterController code here >> "app\Http\Controllers\Auth\RegisterController.php"

REM Requests
echo ^<?php > "app\Http\Requests\StoreActivityRequest.php"
echo // TODO: Paste StoreActivityRequest code here >> "app\Http\Requests\StoreActivityRequest.php"

echo ^<?php > "app\Http\Requests\UpdateActivityRequest.php"
echo // TODO: Paste UpdateActivityRequest code here >> "app\Http\Requests\UpdateActivityRequest.php"

REM Services
echo ^<?php > "app\Services\ActivityService.php"
echo // TODO: Paste ActivityService code here >> "app\Services\ActivityService.php"

REM Views - Layouts
echo {{-- TODO: Paste app.blade.php layout code here --}} > "resources\views\layouts\app.blade.php"

REM Views - Activities
echo {{-- TODO: Paste activities index view code here --}} > "resources\views\activities\index.blade.php"
echo {{-- TODO: Paste daily-view code here --}} > "resources\views\activities\daily-view.blade.php"
echo {{-- TODO: Paste reports view code here --}} > "resources\views\activities\reports.blade.php"

REM Views - Activity Types
echo {{-- TODO: Paste activity-types index view code here --}} > "resources\views\activity-types\index.blade.php"

REM Views - Auth
echo {{-- TODO: Paste login view code here --}} > "resources\views\auth\login.blade.php"
echo {{-- TODO: Paste register view code here --}} > "resources\views\auth\register.blade.php"

REM Seeders
echo ^<?php > "database\seeders\DatabaseSeeder.php"
echo // TODO: Paste DatabaseSeeder code here >> "database\seeders\DatabaseSeeder.php"

REM Factories
echo ^<?php > "database\factories\ActivityFactory.php"
echo // TODO: Paste ActivityFactory code here >> "database\factories\ActivityFactory.php"

echo ^<?php > "database\factories\ActivityTypeFactory.php"
echo // TODO: Paste ActivityTypeFactory code here >> "database\factories\ActivityTypeFactory.php"

REM Tests
echo ^<?php > "tests\Feature\ActivityTest.php"
echo // TODO: Paste ActivityTest code here >> "tests\Feature\ActivityTest.php"

REM Routes placeholder
echo ^<?php > "routes\web_new.php"
echo // TODO: Paste routes code here >> "routes\web_new.php"
echo // After pasting, backup your current routes/web.php and replace it with this file >> "routes\web_new.php"

echo [OK] Placeholder files created
echo.

REM Create checklist file
(
echo # Activity Tracker - Setup Checklist for Windows/XAMPP
echo.
echo ## Step 1: Copy and Paste Code Files
echo.
echo Copy code from the artifacts to the following files:
echo.
echo ### Migrations ^(database/migrations/^)
echo - [ ] 2024_01_01_000000_add_fields_to_users_table.php
echo - [ ] 2024_01_01_000001_create_activity_types_table.php
echo - [ ] 2024_01_01_000002_create_activities_table.php
echo - [ ] 2024_01_01_000003_create_activity_logs_table.php
echo.
echo ### Models ^(app/Models/^)
echo - [ ] ActivityType.php
echo - [ ] Activity.php
echo - [ ] ActivityLog.php
echo - [ ] User.php ^(update existing file with relationships^)
echo.
echo ### Controllers ^(app/Http/Controllers/^)
echo - [ ] ActivityController.php
echo - [ ] ActivityTypeController.php
echo - [ ] Auth/RegisterController.php
echo.
echo ### Requests ^(app/Http/Requests/^)
echo - [ ] StoreActivityRequest.php
echo - [ ] UpdateActivityRequest.php
echo.
echo ### Services ^(app/Services/^)
echo - [ ] ActivityService.php ^(optional but recommended^)
echo.
echo ### Views
echo #### Layouts ^(resources/views/layouts/^)
echo - [ ] app.blade.php
echo.
echo #### Activities ^(resources/views/activities/^)
echo - [ ] index.blade.php
echo - [ ] daily-view.blade.php
echo - [ ] reports.blade.php
echo.
echo #### Activity Types ^(resources/views/activity-types/^)
echo - [ ] index.blade.php
echo.
echo #### Auth ^(resources/views/auth/^)
echo - [ ] login.blade.php
echo - [ ] register.blade.php
echo.
echo ### Seeders ^(database/seeders/^)
echo - [ ] DatabaseSeeder.php
echo.
echo ### Factories ^(database/factories/^)
echo - [ ] ActivityFactory.php
echo - [ ] ActivityTypeFactory.php
echo.
echo ### Tests ^(tests/Feature/^)
echo - [ ] ActivityTest.php
echo.
echo ### Routes
echo - [ ] routes/web_new.php ^(then replace routes/web.php^)
echo.
echo ## Step 2: Configure Environment for XAMPP
echo.
echo - [ ] Copy .env.example to .env
echo - [ ] Open phpMyAdmin: http://localhost/phpmyadmin
echo - [ ] Create database: activity_tracker
echo - [ ] Update .env file with these settings:
echo.
echo ```
echo DB_CONNECTION=mysql
echo DB_HOST=127.0.0.1
echo DB_PORT=3306
echo DB_DATABASE=activity_tracker
echo DB_USERNAME=root
echo DB_PASSWORD=
echo ```
echo.
echo - [ ] Generate app key: `php artisan key:generate`
echo.
echo ## Step 3: Install Dependencies
echo.
echo ```bash
echo composer require laravel/ui
echo php artisan ui bootstrap --auth
echo ```
echo.
echo ## Step 4: Run Migrations and Seeders
echo.
echo ```bash
echo php artisan migrate
echo php artisan db:seed
echo ```
echo.
echo ## Step 5: Start Development Server
echo.
echo ```bash
echo php artisan serve
echo ```
echo.
echo ## Step 6: Test Login
echo.
echo Visit http://localhost:8000 and login with:
echo - Email: admin@npontu.com
echo - Password: password
echo.
echo ## XAMPP Specific Notes
echo.
echo - Make sure Apache and MySQL are running in XAMPP Control Panel
echo - PHP should be in your PATH. If not, use: C:\xampp\php\php.exe artisan
echo - Access phpMyAdmin at: http://localhost/phpmyadmin
echo - Default MySQL username: root, password: ^(empty^)
) > SETUP_CHECKLIST.md

REM Create file mapping
(
echo # File Mapping Reference
echo.
echo This document shows which artifact contains which file's code.
echo.
echo ## Artifact 1: "Activity Tracking System - Migration Files"
echo - database/migrations/2024_01_01_000001_create_activity_types_table.php
echo - database/migrations/2024_01_01_000002_create_activities_table.php
echo - database/migrations/2024_01_01_000003_create_activity_logs_table.php
echo.
echo ## Artifact 2: "Activity Tracking System - Models"
echo - app/Models/ActivityType.php
echo - app/Models/Activity.php
echo - app/Models/ActivityLog.php
echo - app/Models/User.php ^(relationships section^)
echo.
echo ## Artifact 3: "Activity Tracking System - Controllers"
echo - app/Http/Controllers/ActivityController.php
echo - app/Http/Controllers/ActivityTypeController.php
echo.
echo ## Artifact 4: "Activity Tracking System - Views"
echo - resources/views/layouts/app.blade.php
echo - resources/views/activities/index.blade.php
echo.
echo ## Artifact 5: "Activity Tracking System - Daily View ^& Reports"
echo - resources/views/activities/daily-view.blade.php
echo - resources/views/activities/reports.blade.php
echo.
echo ## Artifact 6: "Activity Types ^& Authentication Views"
echo - resources/views/activity-types/index.blade.php
echo - resources/views/auth/login.blade.php
echo - resources/views/auth/register.blade.php
echo.
echo ## Artifact 7: "Routes, Middleware ^& Configuration"
echo - routes/web.php
echo - app/Http/Middleware/Authenticate.php
echo - database/seeders/DatabaseSeeder.php
echo - .env.example
echo.
echo ## Artifact 8: "Additional Features ^& Enhancements"
echo - app/Http/Controllers/Auth/RegisterController.php
echo - app/Http/Requests/StoreActivityRequest.php
echo - app/Http/Requests/UpdateActivityRequest.php
echo - app/Services/ActivityService.php
echo - database/migrations/2024_01_01_000000_add_fields_to_users_table.php
echo - tests/Feature/ActivityTest.php
echo - database/factories/ActivityFactory.php
echo - database/factories/ActivityTypeFactory.php
) > FILE_MAPPING.md

REM Create Windows-specific README
(
echo # Activity Tracker - Quick Setup Guide for Windows/XAMPP
echo.
echo ## You're Almost There! 🚀
echo.
echo The directory structure has been created. Now follow these simple steps:
echo.
echo ### Prerequisites
echo - XAMPP installed with Apache and MySQL running
echo - Composer installed ^(https://getcomposer.org/^)
echo - PHP in your system PATH
echo.
echo ### 1. Start XAMPP Services
echo 1. Open XAMPP Control Panel
echo 2. Start Apache
echo 3. Start MySQL
echo.
echo ### 2. Create Database
echo 1. Open phpMyAdmin: http://localhost/phpmyadmin
echo 2. Click "New" to create a database
echo 3. Name it: `activity_tracker`
echo 4. Set Collation to: `utf8mb4_unicode_ci`
echo 5. Click "Create"
echo.
echo ### 3. Copy Code Files
echo Open `SETUP_CHECKLIST.md` and copy code from the artifacts into each file.
echo All files are marked with TODO comments.
echo.
echo ### 4. Configure Environment
echo ```bash
echo # Copy environment file
echo copy .env.example .env
echo.
echo # Edit .env file and set:
echo DB_CONNECTION=mysql
echo DB_HOST=127.0.0.1
echo DB_PORT=3306
echo DB_DATABASE=activity_tracker
echo DB_USERNAME=root
echo DB_PASSWORD=
echo.
echo # Generate application key
echo php artisan key:generate
echo ```
echo.
echo ### 5. Install Laravel UI
echo ```bash
echo composer require laravel/ui
echo php artisan ui bootstrap --auth
echo ```
echo.
echo ### 6. Run Migrations
echo ```bash
echo php artisan migrate
echo php artisan db:seed
echo ```
echo.
echo ### 7. Start Server
echo ```bash
echo php artisan serve
echo ```
echo.
echo ### 8. Login
echo Visit: http://localhost:8000
echo - Email: admin@npontu.com
echo - Password: password
echo.
echo ## Troubleshooting for XAMPP
echo.
echo ### PHP not found
echo If you get "php is not recognized", use full path:
echo ```
echo C:\xampp\php\php.exe artisan serve
echo ```
echo.
echo Or add PHP to PATH:
echo 1. Search "Environment Variables" in Windows
echo 2. Edit System Environment Variables
echo 3. Add: C:\xampp\php
echo.
echo ### Port 8000 already in use
echo ```bash
echo php artisan serve --port=8080
echo ```
echo.
echo ### MySQL Connection Error
echo - Check MySQL is running in XAMPP
echo - Verify database name in .env
echo - Default XAMPP MySQL has no password for root
echo.
echo ### Permission Issues
echo Right-click Command Prompt and "Run as Administrator"
echo.
echo ## Need Help?
echo.
echo - Check `SETUP_CHECKLIST.md` for detailed checklist
echo - Check `FILE_MAPPING.md` to find which artifact has which code
echo - All files have TODO comments showing where to paste code
echo.
echo Good luck with your interview! 🎯
) > README_SETUP.md

echo.
echo ==================================================
echo [OK] Setup Complete!
echo ==================================================
echo.
echo Created directories and placeholder files.
echo.
echo NEXT STEPS:
echo.
echo 1. Read FILE_MAPPING.md to see which artifact has which code
echo 2. Follow SETUP_CHECKLIST.md to copy code into each file
echo 3. Read README_SETUP.md for the complete setup process
echo.
echo All files are marked with TODO comments.
echo.
echo Quick command to see your checklist:
echo   type SETUP_CHECKLIST.md
echo.
echo XAMPP Setup Reminder:
echo   1. Start Apache and MySQL in XAMPP Control Panel
echo   2. Create database in phpMyAdmin
echo   3. Copy code files
echo   4. Run: php artisan migrate
echo.
echo ==================================================
echo.
pause
