# Online Club Membership Registration System

A complete web application for managing university club memberships built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

- **User Registration & Login**: Secure user authentication with password hashing
- **Club Management**: View available clubs and join them
- **Membership Control**: Users can only join one club at a time
- **Responsive Design**: Modern, mobile-friendly interface
- **Form Validation**: Both client-side (JavaScript) and server-side (PHP) validation
- **Session Management**: Secure session handling for logged-in users

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or XAMPP/Laragon
- Modern web browser

## Installation

### 1. Setup Database

1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)
2. Create a new database named `ulab_club`
3. Import the `database_setup.sql` file or run the SQL commands manually

### 2. Configure Database Connection

Edit `includes/db.php` and update the database credentials if needed:

```php
$host = 'localhost';
$dbname = 'ulab_club';
$username = 'root';  // Your MySQL username
$password = '';      // Your MySQL password
```

### 3. Deploy to Web Server

1. Copy the entire `club-reg` folder to your web server's document root
   - For XAMPP: `C:\xampp\htdocs\club-reg\`
   - For Laragon: `C:\laragon\www\club-reg\`

2. Access the application:
   - `http://localhost/club-reg/`

## File Structure

```
club-reg/
├── index.php              # Homepage
├── register.php           # User registration
├── login.php              # User login
├── dashboard.php          # User dashboard
├── join.php               # Club joining handler
├── logout.php             # Logout handler
├── database_setup.sql     # Database schema
├── README.md              # This file
├── includes/
│   ├── db.php            # Database connection
│   ├── auth.php          # Authentication helpers
│   ├── header.php        # Header template
│   └── footer.php        # Footer template
└── public/
    ├── style.css         # Main stylesheet
    └── validate.js       # Form validation
```

## Database Schema

### Tables

1. **students**
   - `id` (Primary Key)
   - `name` (VARCHAR)
   - `email` (VARCHAR, Unique)
   - `password_hash` (VARCHAR)
   - `created_at` (TIMESTAMP)

2. **clubs**
   - `id` (Primary Key)
   - `club_name` (VARCHAR)
   - `description` (TEXT)
   - `created_at` (TIMESTAMP)

3. **membership**
   - `id` (Primary Key)
   - `student_id` (Foreign Key → students.id)
   - `club_id` (Foreign Key → clubs.id)
   - `join_date` (TIMESTAMP)
   - Unique constraint on `student_id` (one club per student)

## Usage Flow

1. **Homepage** (`index.php`): View available clubs
2. **Register** (`register.php`): Create new account
3. **Login** (`login.php`): Access dashboard
4. **Dashboard** (`dashboard.php`): View clubs and join them
5. **Join Club**: Click "Join Club" button to become a member
6. **Logout**: End session and return to homepage

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` and `password_verify()`
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Prevention**: `htmlspecialchars()` for output escaping
- **Session Security**: Proper session management
- **Input Validation**: Both client and server-side validation

## Customization

### Adding New Clubs

Insert new clubs into the `clubs` table:

```sql
INSERT INTO clubs (club_name, description) VALUES 
('New Club Name', 'Club description here');
```

### Styling

Modify `public/style.css` to customize the appearance.

### Validation Rules

Update `public/validate.js` to modify client-side validation rules.

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `includes/db.php`
   - Ensure MySQL service is running
   - Verify database `ulab_club` exists

2. **Page Not Found**
   - Ensure files are in the correct web server directory
   - Check file permissions
   - Verify URL path is correct

3. **Registration/Login Issues**
   - Check if database tables are created properly
   - Verify PHP sessions are enabled
   - Check browser console for JavaScript errors

### Error Logs

Check your web server's error logs for detailed error messages:
- XAMPP: `C:\xampp\apache\logs\error.log`
- Laragon: Check Laragon's log files

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please check the troubleshooting section above or create an issue in the project repository.
