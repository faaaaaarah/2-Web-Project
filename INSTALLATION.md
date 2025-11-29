# Installation Guide

## Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Composer (optional, for dependency management)

## Installation Steps

1. **Clone or Download the Project**
   ```
   git clone <repository-url>
   ```
   Or download the ZIP file and extract it to your web server directory.

2. **Database Setup**
   - Create a MySQL database named `sports_management`
   - Update the database credentials in `config/database.php` if needed
   - Run the `init_db.php` script to create tables and sample data:
     ```
     php init_db.php
     ```
   - Alternatively, you can manually execute the SQL commands in `sports_management.sql`

3. **Web Server Configuration**
   - Configure your web server to point to the project root directory
   - Ensure URL rewriting is enabled
   - For Apache, the provided `.htaccess` file should work
   - For Nginx, you'll need to configure URL rewriting manually

4. **File Permissions**
   - Ensure the web server has read access to all files
   - Ensure the web server has write access to any directories that need to store files (if applicable)

5. **Testing the Installation**
   - Access the application through your web browser
   - Use the default credentials to log in:
     - Admin: admin@example.com / admin123
     - Coach: coach@example.com / coach123
     - Member: member@example.com / member123

## Troubleshooting

- **Database Connection Error**: Check the database credentials in `config/database.php`
- **404 Errors**: Ensure URL rewriting is properly configured
- **Permission Denied**: Check file and directory permissions