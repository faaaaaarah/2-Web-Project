# Sports Management System - Complete Documentation

## Table of Contents
1. [Project Overview](#project-overview)
2. [System Architecture](#system-architecture)
3. [Installation Guide](#installation-guide)
4. [Database Schema](#database-schema)
5. [File Structure](#file-structure)
6. [Core Components](#core-components)
7. [Controllers Documentation](#controllers-documentation)
8. [Models Documentation](#models-documentation)
9. [Views Documentation](#views-documentation)
10. [Routing System](#routing-system)
11. [Authentication & Authorization](#authentication--authorization)
12. [Features by User Role](#features-by-user-role)
13. [API Endpoints](#api-endpoints)
14. [Styling & UI](#styling--ui)
15. [AI Integration](#ai-integration)
16. [Troubleshooting](#troubleshooting)

---

## Project Overview

**Sports Management System** is a comprehensive web application built with PHP and MySQL that manages sports activities, user registrations, and provides analytics for administrators, coaches, and members.

### Key Features
- ✅ Multi-role authentication (Admin, Coach, Member)
- ✅ Activity management with scheduling
- ✅ User registration system
- ✅ Real-time statistics dashboard
- ✅ Comprehensive analysis reports with charts
- ✅ AI-powered chatbot assistance
- ✅ Responsive modern UI design
- ✅ Form validation (client & server-side)

### Technology Stack
- **Backend**: PHP 8.2+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **CSS Framework**: Bootstrap 5.1.3
- **Icons**: Font Awesome 6.4.0
- **Charts**: Chart.js 4.4.0
- **Architecture**: MVC (Model-View-Controller)

---

## System Architecture

### MVC Pattern
```
┌─────────────────────────────────────────────┐
│              index.php (Router)              │
│         - Handles all HTTP requests          │
│         - Routes to appropriate controller   │
└─────────────────────────────────────────────┘
                      │
        ┌─────────────┼─────────────┐
        ▼             ▼             ▼
┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ Controllers  │ │    Models    │ │    Views     │
│              │ │              │ │              │
│ - User       │ │ - User       │ │ - Front      │
│ - Activity   │ │ - Activity   │ │ - Back       │
│ - Dashboard  │ │ - Registration│ │ - Partials  │
│ - AI         │ │              │ │              │
└──────────────┘ └──────────────┘ └──────────────┘
        │             │             │
        └─────────────┼─────────────┘
                      ▼
              ┌──────────────┐
              │   Database   │
              │   (MySQL)    │
              └──────────────┘
```

### Request Flow
1. **User Request** → `index.php`
2. **Router** → Matches URL pattern
3. **Controller** → Processes business logic
4. **Model** → Interacts with database
5. **View** → Renders HTML response
6. **Template** → Wraps view with layout
7. **Response** → Sent back to user

---

## Installation Guide

### Prerequisites
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server
- Composer (optional, for dependencies)

### Step-by-Step Installation

#### 1. Clone/Download Project
```bash
git clone <repository-url>
cd farah
```

#### 2. Configure Database
Edit `config/database.php`:
```php
private $host = "localhost";
private $db_name = "farah";  // Your database name
private $username = "root";   // Your MySQL username
private $password = "";       // Your MySQL password
```

#### 3. Create Database
```bash
mysql -u root -p
```
```sql
CREATE DATABASE farah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE farah;
SOURCE sports_management.sql;
```

Or import via phpMyAdmin:
- Open phpMyAdmin
- Create database `farah`
- Import `sports_management.sql`

#### 4. Initialize Database (Optional)
Run the initialization script:
```bash
php init_db.php
```

#### 5. Start Server
**Using PHP Built-in Server:**
```bash
php -S localhost:8000
```

**Using Apache/Nginx:**
- Point document root to project directory
- Ensure `.htaccess` is enabled (Apache)

#### 6. Access Application
Open browser and navigate to:
```
http://localhost:8000
```

### Default Login Credentials

| Role   | Email              | Password   |
|--------|-------------------|------------|
| Admin  | admin@example.com | admin123   |
| Coach  | coach@example.com | coach123   |
| Member | member@example.com| member123  |

---

## Database Schema

### Tables Overview

#### 1. **users**
Stores all user accounts (admins, coaches, members)

| Column      | Type          | Description                    |
|-------------|---------------|--------------------------------|
| id          | INT (PK)      | Auto-increment primary key     |
| name        | VARCHAR(100)  | User's full name               |
| email       | VARCHAR(100)  | Unique email address           |
| password    | VARCHAR(255)  | Hashed password (bcrypt)       |
| role        | ENUM          | 'admin', 'coach', 'member'     |
| created_at  | TIMESTAMP     | Account creation timestamp     |

**Indexes:**
- PRIMARY KEY: `id`
- UNIQUE KEY: `email`

#### 2. **activities**
Stores sports activities/events

| Column      | Type          | Description                    |
|-------------|---------------|--------------------------------|
| id          | INT (PK)      | Auto-increment primary key     |
| name        | VARCHAR(100)  | Activity name                  |
| description | TEXT          | Detailed description           |
| coach_id    | INT (FK)      | References users.id            |
| schedule    | DATETIME      | Activity date and time         |
| capacity    | INT           | Maximum participants           |
| created_at  | TIMESTAMP     | Creation timestamp             |

**Indexes:**
- PRIMARY KEY: `id`
- FOREIGN KEY: `coach_id` → `users(id)` ON DELETE CASCADE

#### 3. **registrations**
Stores user registrations for activities

| Column            | Type          | Description                    |
|-------------------|---------------|--------------------------------|
| id                | INT (PK)      | Auto-increment primary key     |
| activity_id       | INT (FK)      | References activities.id       |
| user_id           | INT (FK)      | References users.id            |
| registration_date | TIMESTAMP     | Registration timestamp         |

**Indexes:**
- PRIMARY KEY: `id`
- FOREIGN KEY: `activity_id` → `activities(id)` ON DELETE CASCADE
- FOREIGN KEY: `user_id` → `users(id)` ON DELETE CASCADE
- UNIQUE KEY: `(activity_id, user_id)` - Prevents duplicate registrations

### Entity Relationship Diagram
```
┌──────────────┐         ┌──────────────────┐         ┌──────────────┐
│    users     │         │   activities     │         │registrations │
├──────────────┤         ├──────────────────┤         ├──────────────┤
│ id (PK)      │◄────────│ coach_id (FK)    │         │ id (PK)      │
│ name         │         │ id (PK)          │◄────────│ activity_id  │
│ email        │         │ name             │         │ user_id (FK) │
│ password     │◄────────┼──────────────────┤         │ reg_date     │
│ role         │         │ description      │         └──────────────┘
│ created_at   │         │ schedule         │
└──────────────┘         │ capacity         │
                         │ created_at       │
                         └──────────────────┘
```

---

## File Structure

```
farah/
│
├── app/                          # Application core
│   ├── controllers/              # Business logic controllers
│   │   ├── Controller.php        # Base controller class
│   │   ├── UserController.php    # User management & auth
│   │   ├── SportActivityController.php  # Activity CRUD
│   │   ├── RegistrationController.php   # Registration handling
│   │   ├── DashboardController.php      # Statistics & reports
│   │   └── AIController.php      # AI chatbot integration
│   │
│   ├── models/                   # Data access layer
│   │   ├── Model.php             # Base model class
│   │   ├── User.php              # User data operations
│   │   ├── SportActivity.php    # Activity data operations
│   │   └── Registration.php     # Registration data operations
│   │
│   └── views/                    # Presentation layer
│       ├── back/                 # Admin views
│       │   ├── template.php      # Admin layout template
│       │   ├── dashboard.php     # Admin dashboard
│       │   ├── analysis_report.php  # Analytics page
│       │   ├── users/            # User management views
│       │   │   ├── list.php
│       │   │   ├── create.php
│       │   │   └── edit.php
│       │   ├── activities/       # Activity management views
│       │   │   ├── list.php
│       │   │   ├── create.php
│       │   │   └── edit.php
│       │   └── registrations/
│       │       └── view.php
│       │
│       ├── front/                # User-facing views
│       │   ├── template.php      # Front layout template
│       │   ├── login.php         # Login page
│       │   ├── landing.php       # Landing page
│       │   ├── coach_dashboard.php
│       │   ├── member_dashboard.php
│       │   ├── activities/       # Activity views
│       │   │   ├── list.php
│       │   │   ├── view.php
│       │   │   ├── detail.php
│       │   │   ├── create.php
│       │   │   └── edit.php
│       │   └── registrations/
│       │       ├── my_registrations.php
│       │       └── view.php
│       │
│       └── partials/             # Reusable components
│           ├── footer.php
│           └── ai_chatbot.php
│
├── config/                       # Configuration files
│   └── database.php              # Database connection config
│
├── public/                       # Public assets
│   ├── css/                      # Stylesheets
│   │   ├── custom.css            # Main application styles
│   │   └── login.css             # Login page styles
│   ├── js/                       # JavaScript files
│   │   └── validation.js         # Form validation
│   └── favicon.ico
│
├── index.php                     # Main router/entry point
├── sports_management.sql         # Database schema
├── init_db.php                   # Database initialization
├── test_db.php                   # Database connection test
├── fix_passwords.php             # Password reset utility
├── .htaccess                     # Apache rewrite rules
│
└── Documentation Files
    ├── README.md                 # This file
    ├── INSTALLATION.md
    ├── DATABASE_SCHEMA.md
    ├── ROUTES.md
    ├── AI_FEATURES.md
    ├── DESIGN_IMPROVEMENTS.md
    ├── INPUT_FIXES.md
    ├── DASHBOARD_ANALYSIS.md
    └── FINAL_STATUS.md
```

---

## Core Components

### 1. Entry Point: `index.php`

**Purpose**: Main router that handles all HTTP requests

**Key Functions**:
- Session management
- Database connection initialization
- Controller instantiation
- URL routing
- View rendering

**Code Flow**:
```php
1. Start session
2. Include database config
3. Include all controllers
4. Get database connection
5. Parse REQUEST_URI
6. Match route pattern
7. Execute controller action
8. Render view with template
```

**Helper Function**:
```php
renderWithTemplate($viewPath, $templateType)
```
- Loads view content
- Wraps in template (front/back)
- Outputs final HTML

---

## Controllers Documentation

### Base Controller: `Controller.php`

**Location**: `app/controllers/Controller.php`

**Purpose**: Parent class for all controllers with common functionality

#### Properties
```php
protected $db;              // Database connection
```

#### Methods

##### `__construct($db)`
- **Purpose**: Initialize controller with database connection
- **Parameters**: `$db` - PDO database connection
- **Returns**: void

##### `render($view, $data = [])`
- **Purpose**: Render a view with data
- **Parameters**:
  - `$view` - View path (e.g., 'back/dashboard')
  - `$data` - Associative array of variables for view
- **Returns**: void
- **Usage**:
  ```php
  $this->render('back/users/list', ['users' => $users]);
  ```

##### `redirect($url)`
- **Purpose**: Redirect to another URL
- **Parameters**: `$url` - Target URL
- **Returns**: void (exits script)

##### `isLoggedIn()`
- **Purpose**: Check if user is authenticated
- **Returns**: boolean
- **Logic**: Checks `$_SESSION['user_id']`

##### `getCurrentUserId()`
- **Purpose**: Get current user's ID
- **Returns**: int|null

##### `getCurrentUserRole()`
- **Purpose**: Get current user's role
- **Returns**: string|null ('admin', 'coach', 'member')

##### `sanitizeInput($data)`
- **Purpose**: Clean user input
- **Parameters**: `$data` - Raw input string
- **Returns**: Sanitized string
- **Process**: `trim()` → `stripslashes()` → `htmlspecialchars()`

---

### UserController

**Location**: `app/controllers/UserController.php`

**Purpose**: Handles user authentication and management

#### Methods

##### `loginForm()`
- **Purpose**: Display login page
- **Access**: Public
- **Redirects**: If already logged in → appropriate dashboard
- **View**: `front/login.php`

##### `login()`
- **Purpose**: Process login form submission
- **Method**: POST
- **Parameters** (from $_POST):
  - `email` - User email
  - `password` - Plain text password
- **Process**:
  1. Validate email and password
  2. Query user by email
  3. Verify password with `password_verify()`
  4. Set session variables
  5. Redirect based on role
- **Session Variables Set**:
  - `user_id`
  - `user_name`
  - `user_email`
  - `user_role`
- **Redirects**:
  - Admin → `/admin/dashboard`
  - Coach → `/coach/dashboard`
  - Member → `/member/dashboard`

##### `logout()`
- **Purpose**: End user session
- **Process**:
  1. Destroy session
  2. Redirect to login
- **Redirect**: `/login`

##### `listUsers()`
- **Purpose**: Display all users (Admin only)
- **Access**: Admin
- **View**: `back/users/list.php`
- **Data**: Array of all users

##### `createUserForm()`
- **Purpose**: Show create user form (Admin only)
- **Access**: Admin
- **View**: `back/users/create.php`

##### `createUser()`
- **Purpose**: Process new user creation
- **Method**: POST
- **Access**: Admin
- **Parameters** (from $_POST):
  - `name` - Full name
  - `email` - Email address
  - `password` - Plain password (will be hashed)
  - `role` - User role
- **Validation**:
  - All fields required
  - Email must be valid format
  - Email must be unique
  - Password minimum 6 characters
- **Process**:
  1. Validate inputs
  2. Hash password with `password_hash()`
  3. Create user in database
  4. Redirect with success message
- **Redirect**: `/admin/users`

##### `editUserForm($id)`
- **Purpose**: Show edit user form
- **Access**: Admin
- **Parameters**: `$id` - User ID
- **View**: `back/users/edit.php`
- **Data**: User details

##### `updateUser($id)`
- **Purpose**: Process user update
- **Method**: POST
- **Access**: Admin
- **Parameters**:
  - `$id` - User ID
  - `$_POST['name']` - Updated name
  - `$_POST['email']` - Updated email
  - `$_POST['password']` - New password (optional)
  - `$_POST['role']` - Updated role
- **Process**:
  1. Validate inputs
  2. Hash password if provided
  3. Update user in database
  4. Redirect with success message
- **Redirect**: `/admin/users`

##### `deleteUser($id)`
- **Purpose**: Delete a user
- **Access**: Admin
- **Parameters**: `$id` - User ID
- **Process**:
  1. Delete user (cascades to registrations)
  2. Redirect with success message
- **Redirect**: `/admin/users`

---

### SportActivityController

**Location**: `app/controllers/SportActivityController.php`

**Purpose**: Manages sports activities

#### Methods

##### `listActivities()`
- **Purpose**: List all activities
- **Access**: Admin, Coach
- **View**:
  - Admin: `back/activities/list.php`
  - Coach: `front/activities/list.php`
- **Data**: All activities with coach names

##### `createActivityForm()`
- **Purpose**: Show create activity form
- **Access**: Admin, Coach
- **View**:
  - Admin: `back/activities/create.php`
  - Coach: `front/activities/create.php`
- **Data**: List of coaches

##### `createActivity()`
- **Purpose**: Process activity creation
- **Method**: POST
- **Access**: Admin, Coach
- **Parameters** (from $_POST):
  - `name` - Activity name
  - `description` - Description
  - `coach_id` - Assigned coach
  - `schedule` - Date/time (DATETIME format)
  - `capacity` - Max participants
- **Validation**:
  - All fields required
  - Capacity must be positive integer
  - Schedule must be valid datetime
- **Process**:
  1. Validate inputs
  2. Create activity
  3. Redirect with success
- **Redirect**:
  - Admin: `/admin/activities`
  - Coach: `/coach/activities`

##### `editActivityForm($id)`
- **Purpose**: Show edit activity form
- **Access**: Admin, Coach (own activities only)
- **Parameters**: `$id` - Activity ID
- **Authorization**: Coaches can only edit their own activities
- **View**:
  - Admin: `back/activities/edit.php`
  - Coach: `front/activities/edit.php`

##### `updateActivity($id)`
- **Purpose**: Process activity update
- **Method**: POST
- **Access**: Admin, Coach (own activities only)
- **Parameters**: Same as `createActivity()`
- **Authorization**: Coaches can only update their own activities

##### `deleteActivity($id)`
- **Purpose**: Delete an activity
- **Access**: Admin, Coach (own activities only)
- **Parameters**: `$id` - Activity ID
- **Authorization**: Coaches can only delete their own activities
- **Cascade**: Deletes all registrations for this activity

##### `viewActivities()`
- **Purpose**: View available activities (Member)
- **Access**: Member
- **View**: `front/activities/view.php`
- **Data**: All activities with registration counts

##### `viewActivityDetail($activity_id)`
- **Purpose**: View single activity details
- **Access**: Member
- **Parameters**: `$activity_id` - Activity ID
- **View**: `front/activities/detail.php`
- **Data**:
  - Activity details
  - Registration count
  - User's registration status

---

### RegistrationController

**Location**: `app/controllers/RegistrationController.php`

**Purpose**: Handles activity registrations

#### Methods

##### `register($activity_id)`
- **Purpose**: Register user for activity
- **Access**: Member
- **Parameters**: `$activity_id` - Activity ID
- **Validation**:
  - Activity exists
  - Activity not full
  - User not already registered
- **Process**:
  1. Check capacity
  2. Create registration
  3. Redirect with success
- **Redirect**: `/member/activities`

##### `cancelRegistration($activity_id)`
- **Purpose**: Cancel user's registration
- **Access**: Member
- **Parameters**: `$activity_id` - Activity ID
- **Process**:
  1. Delete registration
  2. Redirect with success
- **Redirect**: `/member/activities`

##### `viewMyRegistrations()`
- **Purpose**: View user's registrations
- **Access**: Member
- **View**: `front/registrations/my_registrations.php`
- **Data**: User's registered activities

##### `viewActivityRegistrations($activity_id)`
- **Purpose**: View registrations for an activity (Coach)
- **Access**: Coach (own activities only)
- **Parameters**: `$activity_id` - Activity ID
- **View**: `front/registrations/view.php`
- **Data**: List of registered users

##### `viewAllRegistrations($activity_id)`
- **Purpose**: View all registrations (Admin)
- **Access**: Admin
- **Parameters**: `$activity_id` - Activity ID
- **View**: `back/registrations/view.php`
- **Data**: List of all registered users

---

### DashboardController

**Location**: `app/controllers/DashboardController.php`

**Purpose**: Provides statistics and analytics

#### Methods

##### `adminDashboard()`
- **Purpose**: Display admin dashboard
- **Access**: Admin
- **View**: `back/dashboard.php`
- **Data**: Statistics object
- **Process**:
  1. Fetch statistics
  2. Render dashboard
  3. Wrap in admin template

##### `getStatistics()`
- **Purpose**: Fetch all statistics from database
- **Access**: Internal (called by other methods)
- **Returns**: Associative array with:
  ```php
  [
    'totalUsers' => int,
    'totalActivities' => int,
    'totalRegistrations' => int,
    'totalCoaches' => int,
    'totalMembers' => int,
    'recentActivities' => array,      // Last 5
    'recentRegistrations' => array,   // Last 5
    'activityStats' => array          // Registrations per activity
  ]
  ```
- **Queries**:
  1. Count total users
  2. Count total activities
  3. Count total registrations
  4. Count coaches
  5. Count members
  6. Fetch recent activities
  7. Fetch recent registrations with user/activity names
  8. Calculate registrations per activity

##### `getStatisticsAPI()`
- **Purpose**: JSON API endpoint for statistics
- **Access**: Admin (via AJAX)
- **Returns**: JSON response
- **Headers**: `Content-Type: application/json`
- **Usage**: Called by dashboard JavaScript for real-time updates

##### `analysisReport()`
- **Purpose**: Display comprehensive analysis report
- **Access**: Admin
- **View**: `back/analysis_report.php`
- **Data**:
  - All statistics
  - Monthly trends (last 12 months)
  - Popular activities with fill rates
  - Role distribution
- **Features**:
  - Chart.js line chart for monthly trends
  - Chart.js doughnut chart for role distribution
  - Table with progress bars for activity fill rates
  - Recent registrations table

**Additional Analysis Queries**:

1. **Monthly Trends**:
   ```sql
   SELECT DATE_FORMAT(registration_date, '%Y-%m') as month,
          COUNT(*) as count
   FROM registrations
   GROUP BY month
   ORDER BY month DESC
   LIMIT 12
   ```

2. **Popular Activities**:
   ```sql
   SELECT sa.name, sa.capacity,
          COUNT(r.id) as registrations,
          ROUND((COUNT(r.id) / sa.capacity) * 100, 2) as fill_rate
   FROM activities sa
   LEFT JOIN registrations r ON sa.id = r.activity_id
   GROUP BY sa.id, sa.name, sa.capacity
   ORDER BY registrations DESC
   ```

3. **Role Distribution**:
   ```sql
   SELECT role, COUNT(*) as count
   FROM users
   GROUP BY role
   ```

---

### AIController

**Location**: `app/controllers/AIController.php`

**Purpose**: AI chatbot integration

#### Methods

##### `chat()`
- **Purpose**: Process chatbot messages
- **Method**: POST
- **Access**: Authenticated users
- **Parameters** (from $_POST):
  - `message` - User's message
- **Returns**: JSON response
- **Features**:
  - Context-aware responses
  - Activity recommendations
  - FAQ handling
  - User-specific information

##### `generateDescription()`
- **Purpose**: Generate AI activity descriptions
- **Method**: POST
- **Access**: Admin, Coach
- **Parameters** (from $_POST):
  - `activity_name` - Activity name
- **Returns**: JSON with generated description

##### `getRecommendations()`
- **Purpose**: Get personalized activity recommendations
- **Access**: Member
- **Returns**: JSON array of recommended activities
- **Logic**: Based on user's past registrations and preferences

---

## Models Documentation

### Base Model: `Model.php`

**Location**: `app/models/Model.php`

**Purpose**: Parent class for all models

#### Properties
```php
protected $conn;    // PDO database connection
protected $table;   // Table name (set by child classes)
```

#### Methods

##### `__construct($db)`
- **Purpose**: Initialize model with database connection
- **Parameters**: `$db` - PDO connection

##### `getAll()`
- **Purpose**: Fetch all records from table
- **Returns**: PDOStatement
- **Usage**:
  ```php
  $stmt = $model->getAll();
  $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ```

##### `getById($id)`
- **Purpose**: Fetch single record by ID
- **Parameters**: `$id` - Record ID
- **Returns**: Associative array or false
- **SQL**: `SELECT * FROM table WHERE id = ? LIMIT 1`

##### `delete($id)`
- **Purpose**: Delete record by ID
- **Parameters**: `$id` - Record ID
- **Returns**: boolean (success/failure)
- **SQL**: `DELETE FROM table WHERE id = ?`

---

### User Model

**Location**: `app/models/User.php`

**Extends**: `Model`

**Table**: `users`

#### Properties
```php
public $id;
public $name;
public $email;
public $password;
public $role;
public $created_at;
```

#### Methods

##### `create()`
- **Purpose**: Create new user
- **Returns**: boolean
- **SQL**:
  ```sql
  INSERT INTO users
  SET name=:name, email=:email, password=:password, role=:role
  ```
- **Security**: Sanitizes all inputs with `htmlspecialchars()`

##### `update()`
- **Purpose**: Update existing user
- **Returns**: boolean
- **SQL**:
  ```sql
  UPDATE users
  SET name=:name, email=:email, role=:role
  WHERE id=:id
  ```

##### `updatePassword()`
- **Purpose**: Update user password
- **Returns**: boolean
- **SQL**:
  ```sql
  UPDATE users
  SET password=:password
  WHERE id=:id
  ```
- **Security**: Password should be hashed before calling

##### `getUserByEmail($email)`
- **Purpose**: Find user by email
- **Parameters**: `$email` - Email address
- **Returns**: Associative array or false
- **SQL**: `SELECT * FROM users WHERE email = ? LIMIT 1`
- **Usage**: For login authentication

##### `emailExists($email)`
- **Purpose**: Check if email already exists
- **Parameters**: `$email` - Email to check
- **Returns**: boolean
- **SQL**: `SELECT id FROM users WHERE email = ? LIMIT 1`
- **Usage**: For registration validation

##### `getUsersByRole($role)`
- **Purpose**: Get all users with specific role
- **Parameters**: `$role` - 'admin', 'coach', or 'member'
- **Returns**: PDOStatement
- **SQL**: `SELECT * FROM users WHERE role = ?`
- **Usage**: Get list of coaches for activity assignment

---

### SportActivity Model

**Location**: `app/models/SportActivity.php`

**Extends**: `Model`

**Table**: `activities`

#### Properties
```php
public $id;
public $name;
public $description;
public $coach_id;
public $schedule;
public $capacity;
public $created_at;
```

#### Methods

##### `create()`
- **Purpose**: Create new activity
- **Returns**: boolean
- **SQL**:
  ```sql
  INSERT INTO activities
  SET name=:name, description=:description,
      coach_id=:coach_id, schedule=:schedule,
      capacity=:capacity
  ```

##### `update()`
- **Purpose**: Update existing activity
- **Returns**: boolean
- **SQL**:
  ```sql
  UPDATE activities
  SET name=:name, description=:description,
      coach_id=:coach_id, schedule=:schedule,
      capacity=:capacity
  WHERE id=:id
  ```

##### `getAllWithCoach()`
- **Purpose**: Get all activities with coach information
- **Returns**: PDOStatement
- **SQL**:
  ```sql
  SELECT a.id, a.name, a.description, a.schedule,
         a.capacity, u.name as coach_name
  FROM activities a
  JOIN users u ON a.coach_id = u.id
  ORDER BY a.schedule
  ```
- **Usage**: Display activities list with coach names

##### `getByIdWithCoach($id)`
- **Purpose**: Get single activity with coach info
- **Parameters**: `$id` - Activity ID
- **Returns**: Associative array
- **SQL**:
  ```sql
  SELECT a.id, a.name, a.description, a.schedule,
         a.capacity, u.name as coach_name, u.id as coach_id
  FROM activities a
  JOIN users u ON a.coach_id = u.id
  WHERE a.id = ?
  LIMIT 1
  ```

##### `getByCoach($coach_id)`
- **Purpose**: Get all activities for a specific coach
- **Parameters**: `$coach_id` - Coach user ID
- **Returns**: PDOStatement
- **SQL**:
  ```sql
  SELECT * FROM activities
  WHERE coach_id = ?
  ORDER BY schedule
  ```
- **Usage**: Coach dashboard to show their activities

---

### Registration Model

**Location**: `app/models/Registration.php`

**Extends**: `Model`

**Table**: `registrations`

#### Properties
```php
public $id;
public $activity_id;
public $user_id;
public $registration_date;
```

#### Methods

##### `create()`
- **Purpose**: Create new registration
- **Returns**: boolean
- **SQL**:
  ```sql
  INSERT INTO registrations
  SET activity_id=:activity_id, user_id=:user_id
  ```
- **Constraint**: UNIQUE(activity_id, user_id) prevents duplicates

##### `deleteByActivityAndUser($activity_id, $user_id)`
- **Purpose**: Cancel a registration
- **Parameters**:
  - `$activity_id` - Activity ID
  - `$user_id` - User ID
- **Returns**: boolean
- **SQL**:
  ```sql
  DELETE FROM registrations
  WHERE activity_id = ? AND user_id = ?
  ```

##### `getByUser($user_id)`
- **Purpose**: Get all registrations for a user
- **Parameters**: `$user_id` - User ID
- **Returns**: PDOStatement
- **SQL**:
  ```sql
  SELECT r.*, a.name as activity_name, a.schedule,
         u.name as coach_name
  FROM registrations r
  JOIN activities a ON r.activity_id = a.id
  JOIN users u ON a.coach_id = u.id
  WHERE r.user_id = ?
  ORDER BY a.schedule
  ```

##### `getByActivity($activity_id)`
- **Purpose**: Get all registrations for an activity
- **Parameters**: `$activity_id` - Activity ID
- **Returns**: PDOStatement
- **SQL**:
  ```sql
  SELECT r.*, u.name as user_name, u.email
  FROM registrations r
  JOIN users u ON r.user_id = u.id
  WHERE r.activity_id = ?
  ORDER BY r.registration_date
  ```

##### `getCountByActivity($activity_id)`
- **Purpose**: Count registrations for an activity
- **Parameters**: `$activity_id` - Activity ID
- **Returns**: int (count)
- **SQL**:
  ```sql
  SELECT COUNT(*) as count
  FROM registrations
  WHERE activity_id = ?
  ```
- **Usage**: Check if activity is full

##### `isRegistered($activity_id, $user_id)`
- **Purpose**: Check if user is registered for activity
- **Parameters**:
  - `$activity_id` - Activity ID
  - `$user_id` - User ID
- **Returns**: boolean
- **SQL**:
  ```sql
  SELECT id FROM registrations
  WHERE activity_id = ? AND user_id = ?
  LIMIT 1
  ```

---

## Views Documentation

### Template System

#### Admin Template: `app/views/back/template.php`

**Purpose**: Layout wrapper for admin pages

**Structure**:
```html
<!DOCTYPE html>
<html>
<head>
  - Bootstrap CSS
  - Font Awesome
  - Custom CSS
</head>
<body>
  <nav> Admin Navigation </nav>
  <main>
    - Success/Error Alerts
    - Dynamic Content ($content variable)
  </main>
  <footer> Footer </footer>
  - AI Chatbot
  - Bootstrap JS
  - Validation JS
</body>
</html>
```

**Navigation Links**:
- Tableau de bord → `/admin/dashboard`
- Utilisateurs → `/admin/users`
- Activités → `/admin/activities`
- Rapports → `/admin/reports`
- User dropdown with logout

**Features**:
- Auto-dismissing alerts (5 seconds)
- Active link highlighting
- Responsive mobile menu

#### Front Template: `app/views/front/template.php`

**Purpose**: Layout wrapper for user-facing pages

**Similar to admin template but with different navigation**

---

### Key Views

#### Dashboard Views

##### `back/dashboard.php`
- **Purpose**: Admin dashboard
- **Features**:
  - 3 clickable cards (Users, Activities, Reports)
  - 4 statistics cards (Users, Activities, Registrations, Coaches)
  - AJAX statistics loading
- **JavaScript**:
  - Fetches stats from `/admin/api/statistics`
  - Updates DOM with real-time data
  - Error handling with fallback to zeros

##### `back/analysis_report.php`
- **Purpose**: Comprehensive analytics page
- **Features**:
  - Summary statistics cards
  - Monthly trends line chart (Chart.js)
  - Role distribution doughnut chart (Chart.js)
  - Popular activities table with fill rates
  - Recent registrations table
- **Charts**:
  - Responsive and interactive
  - Color-coded by data type
  - Tooltips on hover
- **Progress Bars**:
  - Green: <70% capacity
  - Orange: 70-89% capacity
  - Red: ≥90% capacity

#### User Management Views

##### `back/users/list.php`
- **Purpose**: Display all users
- **Features**:
  - Sortable table
  - Role badges
  - Edit/Delete actions
  - Create new user button

##### `back/users/create.php`
- **Purpose**: Create user form
- **Fields**:
  - Name (text, required)
  - Email (email, required, unique)
  - Password (password, required, min 6 chars)
  - Role (select, required)
- **Validation**: Client-side + Server-side

##### `back/users/edit.php`
- **Purpose**: Edit user form
- **Fields**: Same as create, password optional
- **Pre-filled**: Current user data

#### Activity Management Views

##### `back/activities/list.php`
- **Purpose**: Display all activities
- **Features**:
  - Activity cards/table
  - Coach name display
  - Schedule formatting
  - Capacity indicator
  - Edit/Delete/View Registrations actions

##### `back/activities/create.php`
- **Purpose**: Create activity form
- **Fields**:
  - Name (text, required)
  - Description (textarea, required)
  - Coach (select, required)
  - Schedule (datetime-local, required)
  - Capacity (number, required, min 1)

##### `back/activities/edit.php`
- **Purpose**: Edit activity form
- **Fields**: Same as create
- **Pre-filled**: Current activity data

#### Member Views

##### `front/member_dashboard.php`
- **Purpose**: Member dashboard
- **Features**:
  - Available activities list
  - My registrations summary
  - Quick register buttons
  - Activity recommendations (AI)

##### `front/activities/view.php`
- **Purpose**: Browse available activities
- **Features**:
  - Activity cards with images
  - Registration status
  - Capacity indicators
  - Filter/search options

##### `front/activities/detail.php`
- **Purpose**: Single activity details
- **Features**:
  - Full activity information
  - Coach details
  - Registration count
  - Register/Cancel button
  - Related activities

##### `front/registrations/my_registrations.php`
- **Purpose**: User's registered activities
- **Features**:
  - List of registrations
  - Activity details
  - Cancel registration option
  - Schedule calendar view

---

## Routing System

### Route Definitions

All routes are defined in `index.php` using a switch statement.

#### Public Routes
```php
'/' or '/login'           → UserController->loginForm()
'/login/process'          → UserController->login()
'/logout'                 → UserController->logout()
```

#### Admin Routes
```php
'/admin/dashboard'        → DashboardController->adminDashboard()
'/admin/reports'          → DashboardController->analysisReport()
'/admin/api/statistics'   → DashboardController->getStatisticsAPI()

'/admin/users'            → UserController->listUsers()
'/admin/users/create'     → UserController->createUserForm()
'/admin/users/create/process' → UserController->createUser()
'/admin/users/edit?id=X'  → UserController->editUserForm($id)
'/admin/users/update?id=X'→ UserController->updateUser($id)
'/admin/users/delete?id=X'→ UserController->deleteUser($id)

'/admin/activities'       → SportActivityController->listActivities()
'/admin/activities/create'→ SportActivityController->createActivityForm()
'/admin/activities/create/process' → SportActivityController->createActivity()
'/admin/activities/edit?id=X' → SportActivityController->editActivityForm($id)
'/admin/activities/update?id=X' → SportActivityController->updateActivity($id)
'/admin/activities/delete?id=X' → SportActivityController->deleteActivity($id)

'/admin/registrations/view?activity_id=X' → RegistrationController->viewAllRegistrations($id)
```

#### Coach Routes
```php
'/coach/dashboard'        → Render coach_dashboard.php
'/coach/activities'       → SportActivityController->listActivities()
'/coach/activities/create'→ SportActivityController->createActivityForm()
'/coach/activities/create/process' → SportActivityController->createActivity()
'/coach/activities/edit?id=X' → SportActivityController->editActivityForm($id)
'/coach/activities/update?id=X' → SportActivityController->updateActivity($id)
'/coach/activities/delete?id=X' → SportActivityController->deleteActivity($id)
'/coach/registrations/view?activity_id=X' → RegistrationController->viewActivityRegistrations($id)
```

#### Member Routes
```php
'/member/dashboard'       → Render member_dashboard.php
'/member/activities'      → SportActivityController->viewActivities()
'/member/activities/detail?activity_id=X' → SportActivityController->viewActivityDetail($id)
'/member/activities/register?activity_id=X' → RegistrationController->register($id)
'/member/activities/cancel?activity_id=X' → RegistrationController->cancelRegistration($id)
'/member/registrations'   → RegistrationController->viewMyRegistrations()
```

#### AI Routes
```php
'/ai/chat'                → AIController->chat()
'/ai/generate-description'→ AIController->generateDescription()
'/ai/recommendations'     → AIController->getRecommendations()
```

### URL Parsing Logic

```php
1. Get REQUEST_URI
2. Remove script name from path
3. Remove query string
4. Ensure starts with '/'
5. Match against route patterns
6. Extract parameters from query string
7. Execute controller action
```

---

## Authentication & Authorization

### Session Management

**Session Variables**:
```php
$_SESSION['user_id']      // User ID
$_SESSION['user_name']    // Full name
$_SESSION['user_email']   // Email address
$_SESSION['user_role']    // 'admin', 'coach', 'member'
```

### Authentication Flow

1. **Login**:
   ```
   User submits email + password
   → UserController->login()
   → Verify credentials
   → Set session variables
   → Redirect to role-specific dashboard
   ```

2. **Authorization Check**:
   ```php
   // In each controller method
   if (!$this->isLoggedIn()) {
       $this->redirect('/login');
       return;
   }
   
   if ($this->getCurrentUserRole() !== 'admin') {
       // Unauthorized
   }
   ```

3. **Logout**:
   ```
   User clicks logout
   → UserController->logout()
   → session_destroy()
   → Redirect to /login
   ```

### Password Security

**Hashing**:
```php
// On registration/password change
$hashed = password_hash($password, PASSWORD_DEFAULT);
```

**Verification**:
```php
// On login
if (password_verify($password, $user['password'])) {
    // Valid
}
```

**Algorithm**: bcrypt (PASSWORD_DEFAULT)
**Cost**: Default (10 rounds)

---

## Features by User Role

### Admin Features
✅ Full system access
✅ User management (CRUD)
✅ Activity management (CRUD)
✅ View all registrations
✅ Dashboard with statistics
✅ Comprehensive analytics reports
✅ Charts and visualizations
✅ Export capabilities

**Admin Dashboard**:
- Total users count
- Total activities count
- Total registrations count
- Total coaches count
- Quick access cards
- Real-time statistics

**Admin Reports**:
- Monthly registration trends
- Activity popularity rankings
- Fill rate analysis
- Role distribution
- Recent activity feed

### Coach Features
✅ Manage own activities (CRUD)
✅ View registrations for own activities
✅ Create new activities
✅ Update activity details
✅ Delete own activities
✅ View participant lists
✅ AI description generator

**Coach Dashboard**:
- My activities list
- Upcoming sessions
- Participant counts
- Quick create activity

### Member Features
✅ Browse available activities
✅ View activity details
✅ Register for activities
✅ Cancel registrations
✅ View my registrations
✅ Activity recommendations (AI)
✅ Search and filter activities

**Member Dashboard**:
- Available activities
- My registrations
- Recommended activities
- Quick register

---

## API Endpoints

### Statistics API

**Endpoint**: `GET /admin/api/statistics`

**Access**: Admin only

**Response**:
```json
{
  "totalUsers": 15,
  "totalActivities": 8,
  "totalRegistrations": 42,
  "totalCoaches": 3,
  "totalMembers": 11,
  "recentActivities": [
    {
      "id": 5,
      "name": "Yoga Class",
      "schedule": "2025-12-01 10:00:00",
      "capacity": 20
    }
  ],
  "recentRegistrations": [
    {
      "id": 15,
      "user_name": "John Doe",
      "activity_name": "Yoga Class",
      "registration_date": "2025-11-30 14:30:00"
    }
  ],
  "activityStats": [
    {
      "name": "Yoga Class",
      "registration_count": 15
    }
  ]
}
```

### AI Chat API

**Endpoint**: `POST /ai/chat`

**Access**: Authenticated users

**Request**:
```json
{
  "message": "What activities are available?"
}
```

**Response**:
```json
{
  "response": "We have 8 activities available...",
  "suggestions": ["View activities", "My registrations"]
}
```

---

## Styling & UI

### CSS Architecture

#### Custom Styles: `public/css/custom.css`

**CSS Variables**:
```css
:root {
  --primary-color: #2563eb;
  --primary-dark: #1e40af;
  --success-color: #10b981;
  --danger-color: #ef4444;
  --warning-color: #f59e0b;
  --bg-color: #f8fafc;
  --text-primary: #1e293b;
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  --transition-base: 0.3s ease-in-out;
}
```

**Key Components**:
- Cards with hover effects
- Gradient buttons
- Form inputs with focus states
- Tables with row hover
- Alerts with animations
- Dashboard cards with gradients
- Stats cards with borders
- Progress bars
- Badges

**Animations**:
```css
@keyframes fadeIn { ... }
@keyframes slideDown { ... }
@keyframes float { ... }
```

#### Login Styles: `public/css/login.css`

**Features**:
- Animated gradient background
- Floating blobs animation
- Glassmorphism effects
- Split-screen layout
- Responsive design

### JavaScript

#### Validation: `public/js/validation.js`

**Features**:
- Real-time form validation
- Email format validation
- Password strength checking
- Field highlighting (is-valid/is-invalid)
- Error message display
- Submit button loading states
- Auto-dismiss alerts

**Validation Rules**:
```javascript
- Name: Required
- Email: Required, valid format
- Password: Required, min 6 characters
- Role: Required
- Capacity: Required, positive integer
```

---

## AI Integration

### AI Chatbot

**Location**: `app/views/partials/ai_chatbot.php`

**Features**:
- Context-aware responses
- Activity information
- Registration assistance
- FAQ handling
- Personalized recommendations

**Trigger**: Floating chat button (bottom-right)

**Capabilities**:
1. Answer questions about activities
2. Help with registration process
3. Provide activity recommendations
4. Explain system features
5. Troubleshooting assistance

### AI Description Generator

**Purpose**: Generate activity descriptions

**Usage**: In activity create/edit forms

**Process**:
1. User enters activity name
2. Clicks "Generate Description" button
3. AI generates contextual description
4. Description inserted into textarea

---

## Troubleshooting

### Common Issues

#### 1. Database Connection Error

**Error**: "Connection error: ..."

**Solutions**:
- Check MySQL is running
- Verify database credentials in `config/database.php`
- Ensure database exists
- Check user permissions

#### 2. Table Not Found

**Error**: "Table 'farah.activities' doesn't exist"

**Solutions**:
- Import `sports_management.sql`
- Run `init_db.php`
- Check database name in config

#### 3. Login Not Working

**Error**: "Invalid credentials"

**Solutions**:
- Verify user exists in database
- Check password hash
- Run `fix_passwords.php` to reset passwords
- Clear browser cache/cookies

#### 4. Permission Denied

**Error**: "You are not authorized..."

**Solutions**:
- Check user role in database
- Verify session is active
- Clear session and re-login
- Check authorization logic in controller

#### 5. Blank Page

**Solutions**:
- Enable PHP error reporting
- Check PHP error logs
- Verify all files are uploaded
- Check file permissions

#### 6. CSS/JS Not Loading

**Solutions**:
- Check file paths in templates
- Verify public folder is accessible
- Clear browser cache
- Check .htaccess configuration

### Debug Mode

Enable error display:
```php
// Add to top of index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

### Database Debugging

Test connection:
```bash
php test_db.php
```

Check tables:
```bash
php test_tables.php
```

---

## Development Guidelines

### Adding New Features

1. **Create Model** (if new table):
   - Extend `Model` class
   - Define properties
   - Implement CRUD methods

2. **Create Controller**:
   - Extend `Controller` class
   - Implement action methods
   - Add authorization checks

3. **Create Views**:
   - Create view file in appropriate folder
   - Use template system
   - Add form validation

4. **Add Routes**:
   - Add route in `index.php`
   - Map to controller action

5. **Update Navigation**:
   - Add links in template
   - Update active state logic

### Code Standards

**PHP**:
- PSR-12 coding style
- Type hints where possible
- DocBlocks for methods
- Prepared statements for SQL

**SQL**:
- Use prepared statements
- Parameterized queries
- Proper indexing
- Foreign key constraints

**JavaScript**:
- ES6+ syntax
- Event delegation
- Error handling
- Comments for complex logic

**CSS**:
- BEM naming convention
- CSS variables for theming
- Mobile-first approach
- Consistent spacing

---

## Security Considerations

### Implemented Security Measures

1. **SQL Injection Prevention**:
   - Prepared statements
   - Parameter binding
   - Input sanitization

2. **XSS Prevention**:
   - `htmlspecialchars()` on output
   - Content Security Policy headers
   - Input sanitization

3. **CSRF Protection**:
   - Session-based authentication
   - Same-origin policy

4. **Password Security**:
   - bcrypt hashing
   - Minimum length requirement
   - No plain text storage

5. **Session Security**:
   - Secure session handling
   - Session timeout
   - Logout functionality

6. **Authorization**:
   - Role-based access control
   - Permission checks
   - Resource ownership validation

### Recommendations

- [ ] Add CSRF tokens to forms
- [ ] Implement rate limiting
- [ ] Add HTTPS enforcement
- [ ] Enable HTTP security headers
- [ ] Implement password reset
- [ ] Add two-factor authentication
- [ ] Log security events
- [ ] Regular security audits

---

## Performance Optimization

### Current Optimizations

1. **Database**:
   - Indexed columns (id, email)
   - Foreign key constraints
   - Efficient queries with JOINs

2. **Frontend**:
   - CDN for libraries
   - Minified CSS/JS (production)
   - Image optimization

3. **Caching**:
   - Browser caching headers
   - Static asset caching

### Future Improvements

- [ ] Implement query caching
- [ ] Add Redis for session storage
- [ ] Lazy loading for images
- [ ] Database query optimization
- [ ] Implement pagination
- [ ] Add search indexing
- [ ] Compress responses (gzip)

---

## Testing

### Manual Testing Checklist

**Authentication**:
- [ ] Login with valid credentials
- [ ] Login with invalid credentials
- [ ] Logout functionality
- [ ] Session persistence
- [ ] Role-based redirects

**User Management** (Admin):
- [ ] Create user
- [ ] Edit user
- [ ] Delete user
- [ ] Email uniqueness validation
- [ ] Password update

**Activity Management**:
- [ ] Create activity
- [ ] Edit activity
- [ ] Delete activity
- [ ] View activities
- [ ] Coach authorization

**Registration**:
- [ ] Register for activity
- [ ] Cancel registration
- [ ] Capacity validation
- [ ] Duplicate prevention
- [ ] View registrations

**Dashboard**:
- [ ] Statistics display
- [ ] Real-time updates
- [ ] Charts rendering
- [ ] Report generation

---

## Deployment

### Production Checklist

1. **Configuration**:
   - [ ] Update database credentials
   - [ ] Disable error display
   - [ ] Enable error logging
   - [ ] Set production environment

2. **Security**:
   - [ ] Change default passwords
   - [ ] Enable HTTPS
   - [ ] Set secure session cookies
   - [ ] Add security headers

3. **Performance**:
   - [ ] Enable caching
   - [ ] Minify assets
   - [ ] Optimize images
   - [ ] Configure CDN

4. **Database**:
   - [ ] Backup strategy
   - [ ] Optimize queries
   - [ ] Set up replication
   - [ ] Monitor performance

5. **Monitoring**:
   - [ ] Error logging
   - [ ] Performance monitoring
   - [ ] Uptime monitoring
   - [ ] Security scanning

---

## Maintenance

### Regular Tasks

**Daily**:
- Monitor error logs
- Check system uptime
- Review security alerts

**Weekly**:
- Database backup
- Performance review
- User feedback review

**Monthly**:
- Security updates
- Dependency updates
- Database optimization
- Analytics review

**Quarterly**:
- Security audit
- Performance optimization
- Feature planning
- User training

---

## Support & Contact

### Getting Help

1. **Documentation**: Read this README
2. **Code Comments**: Check inline comments
3. **Error Logs**: Review PHP error logs
4. **Database**: Check MySQL logs

### Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request

---

## License

This project is proprietary software. All rights reserved.

---

## Changelog

### Version 1.0.0 (Current)
- ✅ Initial release
- ✅ User authentication system
- ✅ Activity management
- ✅ Registration system
- ✅ Admin dashboard
- ✅ Analytics reports
- ✅ AI chatbot integration
- ✅ Responsive UI design

### Planned Features (v1.1.0)
- [ ] Email notifications
- [ ] Calendar integration
- [ ] Payment processing
- [ ] Mobile app
- [ ] Advanced reporting
- [ ] Multi-language support

---

## Acknowledgments

- **Bootstrap**: UI framework
- **Font Awesome**: Icon library
- **Chart.js**: Data visualization
- **PHP**: Server-side language
- **MySQL**: Database system

---

**Last Updated**: November 30, 2025
**Version**: 1.0.0
**Author**: Development Team