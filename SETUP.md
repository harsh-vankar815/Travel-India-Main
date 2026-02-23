# Quick Setup Guide

## Step-by-Step Installation

### 1. Database Setup

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click on "New" to create a database
3. Name it: `travel_india`
4. Click "Import" tab
5. Choose file: `database/schema.sql`
6. Click "Go"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE travel_india;
USE travel_india;
SOURCE database/schema.sql;
```

### 2. Configure Database Connection

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');      // Usually 'localhost'
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'travel_india');   // Database name
```

### 3. Start Your Web Server

**XAMPP:**
- Start Apache and MySQL from XAMPP Control Panel
- Place project in `C:\xampp\htdocs\Travel-India-main\`
- Access: `http://localhost/Travel-India-main/`

**WAMP:**
- Start Apache and MySQL from WAMP Control Panel
- Place project in `C:\wamp\www\Travel-India-main\`
- Access: `http://localhost/Travel-India-main/`

**PHP Built-in Server:**
```bash
cd Travel-India-main
php -S localhost:8000
```
Access: `http://localhost:8000/`

### 4. Default Login Credentials

**Admin:**
- Email: `admin@travelindia.com`
- Password: `admin123`

**Note:** Change admin password immediately after first login!

### 5. Test the Website

1. Open `http://localhost/Travel-India-main/index.php`
2. Register a new user account
3. Login with admin credentials
4. Access admin panel at `http://localhost/Travel-India-main/admin/dashboard.php`

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `config/database.php`
- Ensure database `travel_india` exists

### Page Not Found (404)
- Check if `.htaccess` file exists
- Verify Apache mod_rewrite is enabled
- Check file paths are correct

### Images Not Showing
- Ensure `images/` folder exists with all image files
- Check image paths in database match actual file locations
- Verify file permissions

### Session Issues
- Check if `session_start()` is called
- Verify PHP sessions are enabled
- Clear browser cookies and try again

## File Permissions

On Linux/Mac, ensure proper permissions:
```bash
chmod 755 config/
chmod 644 config/database.php
chmod 755 admin/
chmod 644 admin/*.php
```

## Production Deployment

Before deploying to production:

1. **Update Database Credentials**
   - Use strong passwords
   - Use environment variables for sensitive data

2. **Disable Error Display**
   - Edit `config/database.php`
   - Remove or comment error display code

3. **Enable HTTPS**
   - Install SSL certificate
   - Force HTTPS redirects

4. **Update Admin Password**
   - Change default admin password
   - Use strong, unique password

5. **Backup Database**
   - Regular database backups
   - Store backups securely

## Support

For issues or questions:
- Email: Travelindia@agency.com
- Check README.md for more details
