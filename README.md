# Borrow My Charger

![Borrow My Charger home page](docs/screenshots/home.png)

## Overview
Borrow My Charger is a web application that connects electric vehicle (EV) owners with homeowners who have EV charging points. The platform enables homeowners to list their charging points for rental, while EV owners can search for and book available charging points in their area.

## Features

### User Management
- Multi-role system (Admin, Homeowner, EV Owner)
- User registration and login
- User status management (pending, approved, suspended)
- Secure password storage using bcrypt hashing

### Charge Point Management
- Homeowners can add, edit, and manage their charging points
- Image upload functionality for charging points
- Location-based search with Google Maps integration
- Pricing and availability settings

### Booking System
- EV owners can book available charging points
- Booking approval workflow
- Calendar-based availability
- Messaging system between users

### Admin Dashboard
- User management and approval
- Charge point oversight
- Booking statistics and monitoring
- System-wide messaging

## Technical Stack
- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Backend**: PHP
- **Database**: MySQL
- **Maps**: Google Maps API

## Run it

You need PHP with the PDO MySQL extension, and MySQL.

```bash
git clone https://github.com/mmahmood233/Borrow-My-Charger.git
cd Borrow-My-Charger
mysql -u root -p -e "CREATE DATABASE borrow_my_charger"
mysql -u root -p borrow_my_charger < borrow_my_charger.sql
```

Set the connection details and a Google Maps key, then start PHP's built-in server:

```bash
export DB_HOST=127.0.0.1 DB_NAME=borrow_my_charger DB_USER=root DB_PASSWORD=your-password
export GOOGLE_MAPS_API_KEY=your-key
php -S localhost:8000
```

Open http://localhost:8000. Without a Maps key the site still runs, but the maps stay empty.

## Default Users

These accounts come with the sample data and are for local use only.

- **Admin**: admin@admin.com (Password: 123456)
- **Homeowner**: lee@lee.com (Password: 123456)
- **EV Owner**: user@user.com (Password: 123456)

## Sample Data

The database includes sample data with:
- 30 charging points across various locations
- 30 bookings with different statuses (approved, pending, declined)
- 30 messages between users

## Group Members

- Mohammed Taha
- Ali Juma
- Hussain Abdulnabi
- Ali almuabad
