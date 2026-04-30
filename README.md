# SalesPro - Advanced Warehouse & Sales Management System

A comprehensive PHP-based warehouse management system with automated Excel import/export capabilities, real-time reporting, and modern UI.

## Features

### Core Management
- **Products Management** - Add, edit, delete products with SKU, categories, and inventory tracking
- **Customer Management** - Complete customer database with contact information
- **Sales Management** - Transaction recording with automatic calculations
- **Store Management** - Multi-store support with location tracking
- **Dashboard** - Real-time analytics and overview

### Automated Excel System
- **Automatic Excel Import** - Drop CSV/Excel files in folder, system processes automatically
- **Automatic Excel Reports** - 5 report types generated automatically
- **Foreign Key Handling** - Creates missing entities automatically
- **No Manual Intervention** - Complete automation with scheduled tasks

### Advanced Features
- **Fixed Sidebar Layout** - Professional UI with no overlay issues
- **Responsive Design** - Works on all devices
- **Security** - CSRF protection, session management, input validation
- **File Management** - Automatic file organization and cleanup
- **Comprehensive Logging** - Full audit trail of all operations

## Quick Start

### Prerequisites
- PHP 8.0+
- MySQL/MariaDB
- XAMPP (or similar web server)

### Installation

1. **Install XAMPP** and start Apache + MySQL

2. **Import Database Schema**
```bash
cd C:\xampp\htdocs\warehouse
mysql -u root -p < migrations/schema.sql
```

3. **Configure Database**
- Edit `config/db.php` if your MySQL username/password differ from `root`/empty password

4. **Fix Database Schema** (Required for automated features)
```bash
php fix_database_schema.php
```

5. **Create Admin User**
```bash
php create_test_admin.php
```

6. **Run the Application**
- Open `http://localhost/warehouse` in your browser
- Login with admin credentials (username: `admin`, password: `admin123`)

## Automated Excel System Setup

### One-Time Setup
```bash
# Run complete system setup
setup_complete_system.bat
```

### How It Works
1. **Drop Excel files** in `uploads/auto_import/` folder
2. **System automatically detects** and processes them
3. **Creates missing entities** (customers, products, stores) automatically
4. **Generates 5 Excel reports** automatically
5. **No manual clicking** required

### Report Types Generated Automatically
- **Products Report** - All products with details
- **Sales Report** - All sales transactions
- **Customers Report** - Complete customer data
- **Inventory Report** - Stock levels and values
- **Summary Report** - Key metrics overview

### Scheduled Automation
```bash
# Windows Task Scheduler
php C:\xampp\htdocs\warehouse\auto_system_scheduler.php

# Cron Job (Linux)
*/5 * * * * php /path/to/warehouse/auto_system_scheduler.php
```

## File Structure

```
warehouse/
|-- config/
|   |-- db.php                 # Database configuration
|-- includes/
|   |-- auth_check.php         # Authentication
|   |-- fixed_layout_template.php # UI template
|-- uploads/
|   |-- auto_import/           # Drop Excel files here
|   |-- processed/             # Processed files
|   |-- errors/                # Problem files
|-- reports/
|   |-- excel/                 # Generated reports
|-- logs/                      # System logs
|-- auto_import.php            # Import engine
|-- auto_excel_reports.php     # Report engine
|-- complete_auto_system.php   # Main dashboard
|-- dashboard.php              # Main dashboard
|-- products.php               # Products management
|-- customers.php              # Customer management
|-- sales.php                  # Sales management
|-- stores.php                 # Store management
```

## Important Files

### Core System Files
- `auto_import.php` - Automatic Excel import engine
- `auto_excel_reports.php` - Automatic report generation
- `auto_system_scheduler.php` - Complete automation scheduler
- `complete_auto_system.php` - Main system dashboard

### Dashboard Access
- **Complete System**: `http://localhost/warehouse/complete_auto_system.php`
- **Auto Import**: `http://localhost/warehouse/auto_import_dashboard.php`
- **Auto Reports**: `http://localhost/warehouse/auto_reports_dashboard.php`

### Database Fix Files
- `fix_database_schema.php` - Fixes missing columns
- `fix_customers_table.php` - Fixes customers table
- `fix_sales_table.php` - Fixes sales table

## Excel File Formats

### Import Format (CSV)
```
Name,Price,Stock,SKU,Category
Laptop Pro,999.99,50,LP-001,Electronics
Wireless Mouse,29.99,100,WM-001,Accessories
```

### Sales Import Format (CSV)
```
sale_date,customer_id,product_id,store_id,quantity,total_amount
2023-01-25,1,9,1,5,486.15
2023-04-15,1,16,6,3,1393.08
```

## Security Features

- **CSRF Protection** - Prevents cross-site request forgery
- **Session Management** - Secure user sessions
- **Input Validation** - Sanitized user inputs
- **SQL Injection Prevention** - PDO prepared statements
- **File Upload Security** - Validated file types and sizes

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Production Deployment

1. **Enable HTTPS** - Use SSL certificates
2. **Environment Variables** - Move sensitive config to .env
3. **Database Security** - Use strong passwords
4. **File Permissions** - Secure upload directories
5. **Regular Backups** - Automated database backups

## Support & Troubleshooting

### Common Issues
- **Foreign Key Errors**: Run `fix_database_schema.php`
- **Import Issues**: Check `logs/auto_import.log`
- **Button Issues**: Ensure JavaScript is enabled
- **Database Connection**: Verify `config/db.php` settings

### Debug Tools
- `test_complete_system.php` - System health check
- `debug_sales_table.php` - Sales table diagnostics
- `logs/` - Comprehensive system logs

## License

MIT License - Free for commercial and personal use

## Contributing

1. Fork the repository
2. Create a feature branch
3. Submit a pull request

---

**Note**: This is a pure PHP project (NOT Laravel). For Laravel version, see `laravel-warehouse/` directory.
