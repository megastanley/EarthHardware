# EarthHardware - Hardware Shop Website

## Project Overview

EarthHardware is a professional, modern hardware shop e-commerce website built for a local hardware business in Gatundu Town, Kiambu, Kenya. The website features a complete online shopping experience with user authentication, product catalog, shopping cart, and order management.

## Features

### 1. **Homepage**
- Hero section with background images
- Featured products showcase
- Product categories grid
- Why choose us section
- Contact information preview
- Google Maps integration

### 2. **Product Management**
- 5 Product categories:
  - Home Tools
  - Farm Tools
  - Construction Tools
  - Plumbing Materials
  - Electrical Supplies
- Each category contains 4+ products
- Product listing with filters
- Search functionality
- Price filtering
- Category-based filtering

### 3. **User Authentication**
- User registration with email validation
- Secure login system
- Password hashing using PHP password_hash()
- Session management
- Logout functionality
- User profile management

### 4. **Shopping Features**
- Add to cart functionality
- View cart with quantity adjustment
- Remove items from cart
- Shopping cart total calculation
- Wishlist feature
- Checkout process
- Order confirmation

### 5. **Additional Pages**
- About Us
- Contact Us (with contact form)
- FAQ
- Order History
- Order Details
- User Profile
- Wishlist

### 6. **Design Features**
- Responsive layout (mobile, tablet, desktop)
- Modern color scheme (Blue, Black, Light Green, Royal Gold)
- Smooth animations and transitions
- Professional cards and components
- Clean footer with social links
- Floating WhatsApp and Call buttons

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache/Nginx with PHP support

## Project Structure

```
EarthHardware/
├── index.php                 # Homepage
├── products.php              # Products listing page
├── database.sql              # Database schema and sample data
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── main.js          # Main JavaScript file
│   └── images/              # Images folder
├── includes/
│   ├── header.php           # Header/Navigation template
│   ├── footer.php           # Footer template
│   ├── db.php               # Database connection
│   ├── auth.php             # Authentication functions
│   ├── products.php         # Product functions
│   └── cart.php             # Cart & order functions
├── pages/
│   ├── register.php         # User registration
│   ├── login.php            # User login
│   ├── logout.php           # User logout
│   ├── cart.php             # Shopping cart
│   ├── checkout.php         # Checkout page
│   ├── order-confirmation.php # Order confirmation
│   ├── order-details.php    # Order details
│   ├── orders.php           # Order history
│   ├── profile.php          # User profile
│   ├── wishlist.php         # Wishlist page
│   ├── about.php            # About us page
│   ├── contact.php          # Contact page
│   └── faq.php              # FAQ page
├── api/
│   ├── cart.php             # Cart API endpoints
│   └── wishlist.php         # Wishlist API endpoints
└── admin/                   # Admin panel (future implementation)
```

## Installation & Setup

### 1. Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or MariaDB
- Apache/Nginx web server

### 2. Database Setup

1. Open phpMyAdmin or MySQL command line
2. Create a new database named `hardware_db`
3. Import the `database.sql` file:
   - Copy the entire content of `database.sql`
   - Paste it in phpMyAdmin SQL tab or run: `mysql -u root hardware_db < database.sql`

### 3. Configuration

Update database credentials in `includes/db.php` if needed:

```php
$db_host = 'localhost';
$db_username = 'root';      // Your MySQL username
$db_password = '';           // Your MySQL password
$db_name = 'hardware_db';
```

### 4. File Upload & Access

1. Extract/copy all files to your web server root (usually `htdocs` for XAMPP or `public_html` for hosting)
2. Navigate to `http://localhost/EarthHardware/` in your browser
3. Or if on hosting: `http://yourdomain.com/EarthHardware/`

## How to Use

### For Customers

1. **Browse Products**
   - Visit homepage to see featured products
   - Use category navigation to filter products
   - Use search bar for specific products
   - Apply price filters as needed

2. **Create Account**
   - Click "Register" in the navbar
   - Fill in your details
   - Create a strong password
   - Submit to create account

3. **Login**
   - Click "Login" button
   - Enter username/email and password
   - Stay logged in with "Remember me" option

4. **Shopping**
   - Click "View" on any product to see details
   - Click "Add to Cart" to add items
   - Use wishlist to save items for later
   - Adjust quantities in cart as needed

5. **Checkout**
   - Go to Shopping Cart
   - Click "Proceed to Checkout"
   - Enter shipping address and contact info
   - Choose payment method
   - Complete order

6. **Track Orders**
   - Go to "My Orders" to see order history
   - Click "View Details" to see order specifics
   - Track delivery status

### Admin Access

Demo Admin Credentials:
- **Username**: admin
- **Email**: admin@earthhardware.com
- **Password**: admin123

**Note**: Admin dashboard implementation is for future development.

## Database Tables

### users
- Stores user account information
- Includes registration date and profile details

### products
- Product catalog
- Includes pricing, stock, and availability info

### categories
- Product categories

### cart
- Active shopping carts
- Linked to users and products

### orders
- Customer orders
- Order status tracking

### order_items
- Items in each order

### wishlist
- User saved items

### contact_messages
- Contact form submissions

## Security Features

1. **Password Security**
   - Passwords hashed using PHP password_hash()
   - Password verification with password_verify()

2. **SQL Injection Prevention**
   - Prepared statements for all database queries
   - Input sanitization

3. **Input Validation**
   - Email format validation
   - Password requirements
   - Data type checking

4. **Session Management**
   - Secure session handling
   - User-specific data isolation

## Color Scheme

- **Primary Blue**: #1e3a8a
- **Primary Black**: #000000
- **Light Green**: #86efac
- **Royal Gold**: #b8860b
- **Light Background**: #f9fafb

## API Endpoints

### Cart API (`/api/cart.php`)
- `?action=add` - Add item to cart
- `?action=remove` - Remove item from cart
- `?action=update` - Update item quantity
- `?action=get` - Get cart items
- `?action=count` - Get cart item count
- `?action=total` - Get cart total

### Wishlist API (`/api/wishlist.php`)
- `?action=add` - Add item to wishlist
- `?action=remove` - Remove item from wishlist
- `?action=get` - Get wishlist items
- `?action=count` - Get wishlist count

## Contact Information

**Business Details:**
- Location: Gatundu Town, Kiambu, Kenya
- Phone: +254 (0) 123 456 789
- Email: info@earthhardware.com
- WhatsApp: Available on website

**Business Hours:**
- Monday - Friday: 8:00 AM - 6:00 PM
- Saturday: 8:00 AM - 5:00 PM
- Sunday: 9:00 AM - 4:00 PM

## Future Enhancements

1. **Admin Dashboard**
   - Add/edit/delete products
   - Manage users and orders
   - View analytics

2. **Payment Integration**
   - M-Pesa integration
   - Stripe/PayPal integration
   - Bank transfers

3. **Email Notifications**
   - Order confirmations
   - Shipping updates
   - Account notifications

4. **Inventory Management**
   - Stock tracking
   - Low stock alerts
   - Automatic reorder

5. **Reviews & Ratings**
   - Customer product reviews
   - Star ratings
   - Review moderation

6. **Multi-language Support**
   - English/Swahili

## Testing Credentials

### Customer Account
```
Email: customer@example.com
Username: customer
Password: password123
```

### Sample Products
- Various products available in all 5 categories
- Sample product images from placeholder service
- Price range: KES 400 - 15,000

## Performance Optimization

- Optimized CSS and JavaScript
- Image optimization recommendations
- Prepared statements for faster queries
- Responsive design for all devices

## Browser Compatibility

- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Database Connection Error
- Check database credentials in `includes/db.php`
- Ensure MySQL server is running
- Verify database name is correct

### Login Issues
- Clear browser cookies
- Check database for user records
- Verify password hashing

### Product Images Not Loading
- Check image URLs are accessible
- Verify placeholder service is working
- Update image paths if needed

## Support & Contact

For support or questions:
- Call: +254 (0) 123 456 789
- Email: support@earthhardware.com
- WhatsApp: +254 (0) 123 456 789

## License

This project is proprietary software for EarthHardware.

## Version

**Version**: 1.0.0
**Last Updated**: 2024

---

**Made with ❤️ for EarthHardware - Gatundu Town, Kiambu, Kenya**
#   E a r t h H a r d w a r e  
 