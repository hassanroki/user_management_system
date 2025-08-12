<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

User Management System (Laravel)

How to Use This Project
=======================

Requirements
------------
- PHP >= 8.x
- Composer
- MySQL or any other supported database
- Node.js & npm (optional, for frontend assets)
- Git

Step 1: Clone the Repository
----------------------------
git clone https://github.com/hassanroki/user_management_system.git
cd user_management_system

Step 2: Install Dependencies
----------------------------
composer install
npm install

Step 3: Setup Environment File
------------------------------
cp .env.example .env

Open the `.env` file and update the following values:

APP_NAME=UserManagementSystem
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# SMTP / Mail settings
MAIL_MAILER=smtp
MAIL_HOST=your_mail_host
MAIL_PORT=465
MAIL_USERNAME=your_mail_username
MAIL_PASSWORD=your_mail_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=your_email@example.com
MAIL_FROM_NAME="User Management System"

Step 4: Generate Application Key
--------------------------------
php artisan key:generate

Step 5: Setup Database
----------------------
Create a database matching your `.env` DB_DATABASE.

Run migrations and seeders:
php artisan migrate
php artisan db:seed

Step 6: Compile Frontend Assets (Optional)
------------------------------------------
npm run dev

Step 7: Run the Development Server
----------------------------------
php artisan serve

Open your browser and visit http://127.0.0.1:8000

About Laravel
-------------
Laravel is a web application framework with expressive, elegant syntax. It simplifies common web development tasks such as routing, dependency injection, database ORM, migrations, and more.

For full documentation, visit: https://laravel.com/docs

Learning Resources
------------------
- Laravel Bootcamp: https://bootcamp.laravel.com
- Laracasts Video Tutorials: https://laracasts.com

Contributing
------------
Thank you for considering contributing! See https://laravel.com/docs/contributions for more information.

Code of Conduct
---------------
Please follow the Laravel Code of Conduct: https://laravel.com/docs/contributions#code-of-conduct

Security Vulnerabilities
------------------------
Report security issues via email to Taylor Otwell: taylor@laravel.com

License
-------
This project is open-source licensed under the MIT license: https://opensource.org/licenses/MIT
