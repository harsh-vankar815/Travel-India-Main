# TravelIndia - Tours & Travels Website

A complete Tours and Travels website with separate pages, user authentication, admin panel, and PHP backend.

## Features

- **Frontend Pages:**
  - Home page with featured packages
  - Packages listing page
  - Gallery page
  - About Us page
  - Contact Us page
  - Login & Register pages
  - User Profile & My Bookings pages

- **Admin Panel:**
  - Dashboard with statistics
  - Manage Packages (Add, Edit, Delete)
  - Manage Bookings (View and update status)
  - Manage Users
  - Manage Reviews (Approve/Reject)
  - Contact Messages management
  - Gallery management

- **Backend Features:**
  - PHP-based backend
  - MySQL database
  - User authentication (Login/Register)
  - Session management
  - CRUD operations for all modules
  - Secure password hashing

## Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Fonts:** Montserrat (body), Playfair Display (headings)
- **Icons:** Font Awesome 5
- **Slider:** Swiper.js

## Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- phpMyAdmin (optional, for database management)

### Step 1: Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database schema:
   ```sql
   -- Run the SQL file: database/schema.sql
   ```
   Or manually create database:
   ```sql
   CREATE DATABASE travel_india;
   ```
   Then import the schema.sql file.

### Step 2: Database Configuration

1. Open `config/database.php`
2. Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');        // Your MySQL username
   define('DB_PASS', '');            // Your MySQL password
   define('DB_NAME', 'travel_india');
   ```

### Step 3: File Structure

Ensure your project structure looks like this:
```
Travel-India-main/
├── admin/
│   ├── auth-check.php
│   ├── dashboard.php
│   ├── packages.php
│   ├── bookings.php
│   ├── users.php
│   ├── reviews.php
│   ├── messages.php
│   └── gallery.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── images/
│   └── (all your images)
├── index.php
├── packages.php
├── gallery.php
├── about.php
├── contact.php
├── login.php
├── register.php
├── logout.php
├── book.php
├── package-details.php
├── my-bookings.php
└── profile.php
```

### Step 4: Web Server Setup

#### Using XAMPP/WAMP:
1. Copy the project folder to `htdocs` (XAMPP) or `www` (WAMP)
2. Start Apache and MySQL from control panel
3. Access: `http://localhost/Travel-India-main/index.php`

#### Using PHP Built-in Server:
```bash
cd Travel-India-main
php -S localhost:8000
```
Access: `http://localhost:8000/index.php`

### Step 5: Default Admin Login

After importing the database, you can login as admin:
- **Email:** admin@travelindia.com
- **Password:** admin123

**Important:** Change the admin password after first login!

## File Structure Details

### Frontend Pages
- `index.php` - Home page with featured content
- `packages.php` - All packages listing
- `gallery.php` - Photo gallery
- `about.php` - About us page
- `contact.php` - Contact form
- `register.php` - User registration
- `login.php` - Login handler
- `package-details.php` - Individual package details
- `my-bookings.php` - User's booking history
- `profile.php` - User profile page

### Admin Panel
- `admin/dashboard.php` - Admin dashboard with statistics
- `admin/packages.php` - Manage travel packages
- `admin/bookings.php` - Manage bookings
- `admin/users.php` - View all users
- `admin/reviews.php` - Manage customer reviews
- `admin/messages.php` - Contact messages
- `admin/gallery.php` - Manage gallery images

### Configuration
- `config/database.php` - Database connection settings
- `includes/header.php` - Common header
- `includes/footer.php` - Common footer
- `assets/css/style.css` - Main stylesheet
- `assets/js/script.js` - JavaScript functions

## Database Schema

The database includes the following tables:
- `users` - User accounts (customers and admin)
- `packages` - Travel packages
- `bookings` - Customer bookings
- `reviews` - Customer reviews
- `contact_messages` - Contact form submissions
- `gallery` - Gallery images

## Customization

### Changing Fonts
Fonts are defined in `assets/css/style.css`:
```css
--primary-font: 'Montserrat', sans-serif;
--heading-font: 'Playfair Display', serif;
```

### Changing Colors
Primary color is defined in CSS variables:
```css
--anycolor: #0062ff;
```

## Security Notes

1. **Password Security:** Passwords are hashed using PHP's `password_hash()` function
2. **SQL Injection:** All queries use prepared statements
3. **XSS Protection:** Output is escaped using `htmlspecialchars()`
4. **Session Security:** Sessions are used for authentication

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## Contributing

Feel free to fork this project and submit pull requests for any improvements.

## License

This project is open-sourced under the MIT license.

## Support

For issues or questions, please contact: Travelindia@agency.com

---

**Note:** Make sure to update database credentials in `config/database.php` before running the application.
