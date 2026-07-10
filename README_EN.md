# Real Estate Sales and Rental System

## Project Description

Real Estate Sales and Rental System is a web-based application developed using Laravel and MySQL.

The system allows users to browse real estate properties such as apartments, villas, lands, and shops for sale or rent. Users can view property details, images, price, location, area, rooms, bathrooms, and contact the property owner if the property is available.

Admin users can manage properties, upload multiple images, edit property information, delete individual images, manage messages, and control property status such as available, sold, or rented.

## Features

- User registration and login
- Admin dashboard
- Add, edit, and delete properties
- Upload multiple images for each property
- Delete individual property images
- Search and filter properties by city, property type, and listing type
- Property status management: Available, Sold, Rented
- Different badge colors for Sale, Rent, Sold, and Rented
- Contact owner form for logged-in users
- Users cannot contact the owner if the property is sold or rented
- Admin can view received messages
- Admin can manage all property listings

## Technologies Used

- Laravel
- PHP
- MySQL
- Bootstrap 5
- HTML
- CSS
- Blade Template Engine
- XAMPP
- Git / GitHub

## How to Run the Project

1. Clone the project:

```bash
git clone https://github.com/your-username/real-estate-system.git
```

2. Go to the project folder:

```bash
cd real-estate-system
```

3. Install dependencies:

```bash
composer install
```

4. Copy the environment file:

```bash
copy .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Create a database in phpMyAdmin:

```text
real_estate_db
```

7. Update database settings in `.env`:

```env
DB_DATABASE=real_estate_db
DB_USERNAME=root
DB_PASSWORD=
```

8. Run migrations:

```bash
php artisan migrate
```

9. Create storage link:

```bash
php artisan storage:link
```

10. Start the server:

```bash
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

## Admin Access

To make a user an admin, register a normal user first. Then open the `users` table in phpMyAdmin and change the `role` value to:

```text
admin
```

Normal users should have:

```text
user
```

Admin users are redirected automatically to the dashboard after login.

## Project Status

The main features of the project have been completed successfully.

## Developer

Developed by: Abdulkerim Bustani  
Project Type: Real Estate Web Application  
Framework: Laravel
