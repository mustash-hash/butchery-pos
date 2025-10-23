# 🥩 Butchery Point of Sale (POS) System

A comprehensive web-based Point of Sale system specifically designed for butchery businesses, built with PHP, MySQL, and Bootstrap CSS.

## 📸 Features

### 🎯 Core Modules

1. **Dashboard**
   - Today's sales, purchases, and expenses summary (KES)
   - Profit/Loss calculations
   - Receivables and Payables tracking
   - Recent sales overview
   - Low stock alerts

2. **Stock Management**
   - Stock Categories organization
   - Stock Items with image upload support
   - Stock Performance analytics
   - Stock Quantity Reports
   - Automatic reorder level alerts

3. **Purchases**
   - Create purchase orders
   - Purchase reports with date filtering
   - Automatic stock updates
   - Supplier balance tracking

4. **Sales**
   - Comprehensive sales reports
   - Multiple payment methods (Cash, M-Pesa, Card, Credit)
   - Sales analytics with filters

5. **Invoices & Expenses**
   - Create and manage invoices
   - Track business expenses by category
   - Payment method tracking

6. **Clients & Suppliers**
   - Client management with balance tracking
   - Supplier management
   - Contact information storage

7. **POS Terminal**
   - User-friendly cashier interface
   - Visual product cards with images
   - Real-time shopping cart
   - Product search functionality
   - Multiple payment methods
   - Change calculation
   - Receipt generation

8. **Administrator**
   - User management with role-based access
   - Employee management
   - Outlet preferences configuration
   - System settings

## 🛠️ Technology Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **JavaScript:** Vanilla JS + jQuery
- **Data Tables:** DataTables.js

## 💻 Requirements

- **XAMPP** (Apache + MySQL + PHP)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser (Chrome, Firefox, Edge, Safari)
- 2GB RAM minimum
- 500MB free disk space

## 🚀 Installation

### Step 1: Download and Setup XAMPP

1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install XAMPP with default settings
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Clone Repository

```bash
cd C:\xampp\htdocs
git clone https://github.com/YOUR_USERNAME/butchery-pos.git "butchery pos"
```

### Step 3: Database Setup

#### Option A: Automated Installation
1. Open browser and navigate to: `http://localhost/butchery%20pos/install.php`
2. Follow the on-screen instructions
3. Database and tables will be created automatically

#### Option B: Manual Installation
```bash
cd C:\xampp\mysql\bin
mysql -u root < "C:\xampp\htdocs\butchery pos\database.sql"
```

#### Option C: Using Batch Script
```bash
cd "C:\xampp\htdocs\butchery pos"
install_database.bat
```

### Step 4: Configuration

1. Copy configuration template:
   ```bash
   copy config\database.template.php config\database.php
   copy config\config.template.php config\config.php
   ```

2. Edit `config/database.php` with your database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'butchery_pos');
   ```

### Step 5: Access the System

1. Open your browser
2. Navigate to: `http://localhost/butchery%20pos/login.php`
3. Login with default credentials:
   - **Username:** `admin`
   - **Password:** `admin123`

**⚠️ Important:** Change the default password immediately after first login!

## 📁 Project Structure

```
butchery pos/
├── config/
│   ├── database.php          # Database configuration
│   ├── config.php            # General configuration
│   └── helpers.php           # Helper functions
├── includes/
│   ├── header.php            # Common header with navigation
│   └── footer.php            # Common footer
├── modules/
│   ├── stock/               # Stock management modules
│   ├── purchases/           # Purchase modules
│   ├── sales/               # Sales modules
│   ├── invoices/            # Invoice & expense modules
│   ├── contacts/            # Clients & suppliers
│   ├── pos/                 # POS terminal
│   └── admin/               # Administration modules
├── uploads/
│   └── items/               # Product images
├── index.php                # Dashboard
├── login.php                # Login page
├── logout.php               # Logout handler
└── install.php              # Database installer
```

## 👥 User Roles

1. **Administrator** - Full system access
2. **Manager** - Access to all modules except user management
3. **Cashier** - Limited access (primarily POS Terminal)

## 🎨 Key Features

### ✨ Product Image Upload
- Upload product images during item creation
- Display images in POS terminal
- Professional fallback icons for items without images
- Supported formats: JPG, PNG, GIF

### 📊 Dynamic URL System
- Smart path generation works from any location
- Prevents 404 errors
- Seamless navigation across modules

### 💰 Multi-Currency Support
- Default: Kenyan Shillings (KES)
- Easy to customize for other currencies

### 🔐 Security Features
- Password hashing with PHP password_hash()
- SQL injection protection via prepared statements
- Session-based authentication
- Role-based access control
- Input validation and sanitization

## 📖 Documentation

- [Installation Guide](GITHUB_SETUP_GUIDE.md)
- [Image Upload Guide](IMAGE_UPLOAD_GUIDE.md)
- [POS Layout Update](POS_LAYOUT_UPDATE.md)
- [Dashboard Fix Summary](DASHBOARD_FIX_SUMMARY.md)

## 🐛 Troubleshooting

### Common Issues

**Issue: Can't login**
- Run: `http://localhost/butchery%20pos/test_login.php`
- Or: `http://localhost/butchery%20pos/fix_admin_login.php`

**Issue: Dashboard shows 404**
- Clear browser cache
- Check Apache is running in XAMPP
- Verify URL is correct

**Issue: Images not uploading**
- Check `uploads/items/` folder exists
- Verify folder has write permissions
- Check file size (max 2MB recommended)

## 🔄 Updating

### Pull latest changes:
```bash
cd "C:\xampp\htdocs\butchery pos"
git pull
```

### After updating:
- Clear browser cache
- Reload the application
- Check for database migrations (if any)

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is provided as-is for business use.

## 👨‍💻 Developer

Developed with ❤️ for butchery businesses

## 📞 Support

For issues, questions, or feature requests:
- Open an issue on GitHub
- Check documentation files
- Run diagnostic tools included in the project

## 🎯 Roadmap

- [ ] Receipt printing functionality
- [ ] SMS notifications via M-Pesa
- [ ] Barcode scanning support
- [ ] Advanced reporting and analytics
- [ ] Multi-outlet support
- [ ] Mobile app integration
- [ ] Backup and restore features

## ⭐ Features Highlights

- ✅ Modern, responsive UI with Bootstrap 5
- ✅ Role-based access control
- ✅ Real-time inventory tracking
- ✅ Comprehensive reporting
- ✅ User-friendly POS interface
- ✅ Product image support
- ✅ Multiple payment methods
- ✅ Client and supplier management
- ✅ Purchase order management
- ✅ Expense tracking
- ✅ Low stock alerts
- ✅ Profit/Loss calculations

## 🙏 Acknowledgments

- Bootstrap for the amazing CSS framework
- Bootstrap Icons for beautiful icons
- DataTables for enhanced table functionality
- jQuery for DOM manipulation

---

**Built for efficiency, designed for butchery businesses** 🥩✨
