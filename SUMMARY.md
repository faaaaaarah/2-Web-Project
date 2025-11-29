# Sports Activity Management System - Summary

## Overview
This is a complete PHP 8 web application for managing sports activities with role-based access control for three types of users:
- **Administrators**: Manage users, activities, and registrations
- **Coaches**: Manage their own activities and view registrations
- **Members**: Register for activities and view their schedule

## Key Features Implemented

### 1. MVC Architecture
- **Models**: User, SportActivity, Registration
- **Controllers**: UserController, SportActivityController, RegistrationController
- **Views**: Separate templates for front office and back office

### 2. Database Design
- Three main tables: users, activities, registrations
- Proper relationships with foreign keys
- Sample data for testing

### 3. User Management
- Role-based access control (admin, coach, member)
- User authentication with password hashing
- CRUD operations for user management (admin only)

### 4. Activity Management
- Create, read, update, delete activities
- Assign activities to coaches
- Set capacity limits for activities

### 5. Registration System
- Members can register for activities
- Prevents overbooking based on capacity
- View registration history

### 6. Templates & UI
- Separate templates for front office and back office
- Responsive design using Bootstrap 5
- Custom CSS for styling
- Client-side validation with JavaScript

## Technical Implementation Details

### Security Features
- Password hashing using PHP's password_hash()
- Input sanitization and validation
- Session-based authentication
- Role-based access control
- PDO prepared statements to prevent SQL injection

### Code Quality
- Follows MVC pattern
- Proper separation of concerns
- Reusable base classes (Model, Controller)
- Consistent naming conventions
- Error handling

### File Structure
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

## Routes Overview

### Public Routes
- `/login` - User authentication
- `/logout` - End user session

### Admin Routes
- `/admin/dashboard` - Administrative dashboard
- `/admin/users` - User management
- `/admin/activities` - Activity management

### Coach Routes
- `/coach/dashboard` - Coach dashboard
- `/coach/activities` - Manage assigned activities

### Member Routes
- `/member/dashboard` - Member dashboard
- `/member/activities` - Browse and register for activities
- `/member/registrations` - View personal registrations

## Technologies Used
- PHP 8
- MySQL with PDO
- Bootstrap 5 (Frontend Framework)
- HTML5 & CSS3
- JavaScript (Client-side validation)

## Installation Requirements
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- URL rewriting enabled

This application provides a complete solution for managing sports activities with proper separation of concerns and role-based access control.