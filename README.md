# Sports Activity Management System

A PHP 8 web application for managing sports activities with role-based access control for administrators, coaches, and members.

## Features

### Administrator
- Manage users (admins, coaches, members)
- Supervise activities and schedules
- View all registrations

### Coach
- Manage sports activities
- View registrations for their activities

### Member
- Register for activities
- View personal schedule and history

## Installation

Please refer to [INSTALLATION.md](INSTALLATION.md) for detailed installation instructions.

## Default Users

- **Admin**: admin@example.com / admin123
- **Coach**: coach@example.com / coach123
- **Member**: member@example.com / member123

## Technology Stack

- PHP 8
- MySQL (PDO)
- Bootstrap 5
- MVC Architecture

## Documentation

- [Installation Guide](INSTALLATION.md)
- [Project Structure](PROJECT_STRUCTURE.md)
- [Database Schema](DATABASE_SCHEMA.md)
- [Routes](ROUTES.md)

## Project Structure

```
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│       ├── front/
│       └── back/
├── config/
└── public/
    ├── css/
    └── js/
```

## Routes

Please refer to [ROUTES.md](ROUTES.md) for a complete list of application routes.