# PHP Contact Form (No Framework)

A small PHP application that captures name, email, South African phone number and message, validates and stores them in a SQL database, and lists saved entries.

## Features

- Server-side validation for all fields
- South African phone number validation
- CSRF protection using session tokens
- PDO with prepared statements for secure DB access
- Responsive UI with Bootstrap 5
- List view with pagination and safe output escaping

## Requirements

- PHP 7.4+ (PDO extension enabled)
- MySQL / MariaDB (or any database supported by PDO; adjust DSN in config)
- Web server pointing to the `public/` folder (recommended)

## Installation

1. Clone or copy the project to your server.
2. Create a database and user for the app.
3. Import the database schema:

   ```sql
   -- Run the commands in migrate.sql (or import the file)