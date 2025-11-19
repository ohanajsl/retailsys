# ZamCorp Retail Inventory and Sales System

A modern, glassmorphic web-based retail management system built with PHP and MySQL. This system provides comprehensive inventory tracking, sales management, and staff authorization features with an elegant, responsive UI.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)

## 🌟 Features

### Admin Dashboard
- **Staff Management**: Authorize and de-authorize staff members
- **Supplier Management**: Add and manage supplier information
- **Product Management**: Full CRUD operations for products
  - Add new products with pricing and reorder levels
  - Update product details
  - Delete products (with cascading deletion of related records)
- **Inventory Tracking**: Real-time inventory levels and automatic updates
- **Overview Dashboard**: Comprehensive view of all system data

### Staff Dashboard
- **Sales Recording**: Quick and intuitive sale entry with automatic calculations
- **Product Selection**: Dynamic dropdown with real-time pricing
- **Sales Management**: Delete erroneous sales entries
- **Sales Reports**: Generate detailed sales reports with revenue tracking
- **Best Selling Products**: Analytics on top-performing products

### Security Features
- Session-based authentication
- Role-based access control (Admin/Staff)
- Prepared statements to prevent SQL injection
- Automatic session timeout (30 minutes)
- Input validation and sanitization

## 🎨 Design Highlights

- **Glassmorphic UI**: Modern frosted-glass effect with backdrop blur
- **Gradient Background**: Elegant purple gradient (667eea → 764ba2)
- **Responsive Design**: Fully mobile-friendly layout
- **Smooth Animations**: Hover effects and transitions throughout
- **Clean Typography**: Segoe UI font family for maximum readability

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser with modern CSS support

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/zamcorp-retail-system.git
   cd zamcorp-retail-system
   ```

2. **Import the database**
   ```bash
   mysql -u root -p < retail_db.sql
   ```
   Or import `retail_db.sql` through phpMyAdmin

3. **Configure database connection**
   
   Update database credentials in the following files if needed:
   - `adminDash.php`
   - `adminLogin.php`
   - `staffPage.php`
   - `staffLogin.php`
   
   Default credentials:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db = "retail_inventory_sales";
   ```

4. **Set up web server**
   
   Place files in your web server document root (e.g., `htdocs`, `www`, `public_html`)

5. **Access the application**
   
   Navigate to `http://localhost/loginPage.html`

## 🗄️ Database Structure

### Tables
- **STAFF**: Staff member records with authentication
- **CUSTOMER**: Customer information
- **SUPPLIER**: Supplier contact details
- **PRODUCT**: Product catalog with pricing
- **INVENTORY**: Stock levels with automatic triggers
- **SALES**: Sales transactions
- **SALE_ITEMS**: Individual items per sale

### Key Triggers
- Automatic inventory adjustment on sale
- Inventory restoration on sale deletion
- Automatic total price calculation
- Prevent negative inventory levels

## 🔐 Default Login

### Admin Login
- **Username**: `root`
- **Password**: (empty/your MySQL root password)

### Staff Login
Create staff members through the admin dashboard first, then use the assigned **Staff ID** to login.

## 📱 Usage

### For Administrators

1. **Login** at `adminPageLogin.html`
2. **Authorize Staff**: Create staff accounts with unique IDs
3. **Manage Products**: Add products with supplier information
4. **Monitor Inventory**: View real-time stock levels
5. **View Overview**: Access comprehensive system statistics

### For Staff Members

1. **Login** at `staffPageLogin.html` with your Staff ID
2. **Record Sales**: 
   - Enter sale details
   - Select products from dropdown
   - Quantities and totals calculate automatically
3. **Generate Reports**: View sales performance and analytics
4. **Track Performance**: Monitor best-selling products

## 🛠️ File Structure

```
├── loginPage.html              # Main login portal
├── adminPageLogin.html         # Admin login page
├── adminDashView.php           # Admin dashboard
├── adminDash.php               # Admin operations handler
├── adminOverview.php           # System overview data
├── staffPageLogin.html         # Staff login page
├── staffPageView.php           # Staff dashboard
├── staffPage.php               # Staff operations handler
├── salesReport.php             # Sales analytics
├── bestSellingProducts.php     # Product performance
├── getProducts.php             # Product API endpoint
├── auth.php                    # Authentication system
├── logout.php                  # Session termination
├── admin.css                   # Admin styling
├── staff.css                   # Staff styling
├── design.css                  # Landing page styling
└── retail_db.sql               # Database schema
```

## 🔧 Configuration

### Session Timeout
Modify the timeout duration in `auth.php`:
```php
$duration = 1800; // 30 minutes in seconds
```

### Styling
Customize colors by editing CSS variables:
- Admin gradient: `admin.css` (line 21)
- Staff gradient: `staff.css` (line 19)
- Landing page: `design.css` (line 13)

## 🐛 Known Issues

- Character encoding may display incorrectly for some error messages
- Manual database configuration required for deployment
- Debug logging enabled by default (remove in production)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👥 Authors

**j mbewe**
- Developer: Mbewe Jasiel
- Contact: om118855@students.cavendish.co.zm

## 🙏 Acknowledgments

- Font Awesome for icons
- Glassmorphism design inspiration from modern UI trends
- MariaDB/MySQL for robust database management

## 📞 Support

For support, email om118855@students.cavendish.co.zm or open an issue in the GitHub repository.

---

**Note**: This system is designed for educational and small business use. For production deployment, implement additional security measures including HTTPS, password hashing for staff credentials, and environment-based configuration.

© 2025 Ohana Quantum Technologies. All rights reserved.