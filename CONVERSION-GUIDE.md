# Finance Corp - PHP Conversion Guide

## Overview
Your Finance Corp website has been converted from static HTML to PHP with WordPress compatibility features.

## Files Created/Modified

### New PHP Files
- **index.php** - Homepage (converted from index.html)
- **contact.php** - Contact page (converted from contact.html)
- **config.php** - Site configuration and database settings
- **form/quote-request-improved.php** - Enhanced form handler with better validation
- **database-schema.sql** - Database structure for dynamic content

### What Changed
All HTML files with `.html` extension have been converted to `.php` extension:
- `index.html` → `index.php`
- `contact.html` → `contact.php`
- Update links in navigation menus from `.html` to `.php`

## Installation & Setup

### Step 1: Database Setup
1. Open phpMyAdmin or MySQL client
2. Import the database schema:
   ```
   mysql -u root -p < database-schema.sql
   ```
3. Or copy the SQL from `database-schema.sql` and run in phpMyAdmin

### Step 2: Configure Database Connection
Edit `config.php` and update these settings:
```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_USER', 'root');           // Your database user
define('DB_PASS', '');               // Your database password
define('DB_NAME', 'finance_corp');   // Your database name

define('SITE_URL', 'http://yoursite.com/');
define('ADMIN_EMAIL', 'admin@yoursite.com');
define('COMPANY_EMAIL', 'contact@yoursite.com');
```

### Step 3: Update Form Handler
In `contact.php`, update the form action if needed:
```html
<form id="quote-request" class="form-quote" action="form/quote-request-improved.php" method="post">
```

### Step 4: Configure Email Settings
Edit `form/quote-request-improved.php` - email is sent using PHP's `mail()` function.

For SMTP email (recommended), replace the mail section with PHPMailer:
```php
require_once('php-mailer/PHPMailerAutoload.php');
$mail = new PHPMailer();
// Configure SMTP settings...
```

## Files to Update

### Update All HTML Links
Convert all links from `.html` to `.php` in:
- Navigation menus
- Footer links
- Internal page references

### Example Changes
```html
<!-- Before -->
<a href="about-us.html">About Us</a>
<a href="service.html">Services</a>

<!-- After -->
<a href="about-us.php">About Us</a>
<a href="service.php">Services</a>
```

## Remaining HTML Files to Convert

Convert these files from `.html` to `.php` format:
- about-us.html
- about-us-alter.html
- contact-extend.html
- faqs.html
- gallery.html
- index-static.html
- index-v2.html
- index-v3.html
- index-v4.html
- news.html
- news-details.html
- portfolio.html
- portfolio-single.html
- service.html
- service-alter.html
- service-single.html
- service-single-alter.html
- shortcode.html
- shortcode-banner.html
- shortcode-carousel.html
- teams.html
- teams-alter.html
- testimonial.html
- typography.html

## Using Dynamic Content

### Add Quote Requests
Once the database is set up, quote requests will be saved to the `quote_requests` table.

View requests:
```php
<?php
require_once('config.php');
$result = $conn->query("SELECT * FROM quote_requests ORDER BY created_at DESC");
while($row = $result->fetch_assoc()) {
    echo $row['name'] . ' - ' . $row['email'];
}
?>
```

### Display News Posts
```php
<?php
require_once('config.php');
$result = $conn->query("SELECT * FROM news_posts WHERE status='published' ORDER BY published_at DESC LIMIT 3");
while($row = $result->fetch_assoc()) {
    echo "<h3>" . $row['title'] . "</h3>";
    echo "<p>" . $row['excerpt'] . "</p>";
}
?>
```

## WordPress Migration

To migrate to WordPress:

1. **Install WordPress** in your server
2. **Create a custom theme** based on this structure:
   - Copy `css/` and `js/` folders to your theme
   - Create `functions.php` with:
     ```php
     <?php
     require_once('config.php');
     
     add_theme_support('post-thumbnails');
     add_theme_support('menus');
     // Add custom post types, taxonomies, etc.
     ?>
     ```

3. **Convert pages to WordPress pages** using the WP Admin
4. **Use the database tables** you created or import data into WordPress posts

## Security Notes

- All form inputs are sanitized using `htmlspecialchars()` and `trim()`
- Email validation using `filter_var()`
- Honeypot field included for spam prevention
- SQL injection prevention using prepared statements

## Troubleshooting

### Database Connection Error
- Check `config.php` database credentials
- Ensure MySQL server is running
- Verify database exists

### Email Not Sending
- Check PHP `mail()` function is enabled
- Review error logs
- Consider using PHPMailer with SMTP for reliability

### Page Not Found
- Ensure `.php` extension is used in URLs
- Check file permissions (644 for files, 755 for directories)

## Next Steps

1. ✅ Update all remaining HTML files to PHP
2. ✅ Test form submissions
3. ✅ Configure email delivery
4. ✅ Set up database tables
5. ✅ Migrate to WordPress (optional)

## Support

For WordPress integration, consider using:
- ACF (Advanced Custom Fields) for dynamic content
- Custom post types for services, team members
- WooCommerce for e-commerce features

---

**Conversion Date**: December 15, 2025
**Version**: 1.0
