# Real Estate Sales and Rental System

A Laravel-based real estate web application for selling and renting properties.

## Choose Language

- [English README](README_EN.md)
- [Türkçe README](README_TR.md)
- [الملف العربي](README_AR.md)

## Project Overview

This project is a real estate sales and rental system developed using Laravel, MySQL, and Bootstrap.

The system allows users to browse properties, view property details, register/login, contact property owners, and manage available real estate listings.

Admin users can add, edit, delete, and manage properties, upload multiple images, delete individual images, view messages, and manage property status.

## Main Features

- User Register / Login
- Admin Dashboard
- Add, Edit, Delete Properties
- Multiple Images for Each Property
- Delete Individual Property Images
- Search and Filter Properties
- Contact Owner System
- Property Status: Available, Sold, Rented
- Different Colors for Sale, Rent, Sold, and Rented
- Admin Messages Management

## Technologies Used

- Laravel
- PHP
- MySQL
- Bootstrap 5
- HTML
- CSS
- Blade
- XAMPP
- Git / GitHub

## How to Run

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve

Then open:

http://127.0.0.1:8000
