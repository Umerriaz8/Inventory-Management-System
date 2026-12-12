INVENTORY MANAGEMENT SYSTEM (PHP + MYSQL)

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL / MariaDB
- Web browser

INSTALLATION
1. Extract inventory_management_system.zip.
2. Copy the inventory_management_system folder into:
   C:\xampp\htdocs\
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open http://localhost/phpmyadmin
5. Import the database.sql file (or open it in SQL tab and run it).
   It creates database: inventory_db
6. Check config/db.php:
   host = localhost
   database = inventory_db
   username = root
   password = "" (default XAMPP; change if yours differs)
7. Open:
   http://localhost/inventory_management_system/

FEATURES
- Dashboard statistics
- Product CRUD (add, edit, delete)
- Category management
- Supplier management
- Stock in / stock out with quantity validation
- Low stock report
- Inventory valuation report
- Responsive Bootstrap interface

NOTES
- This is a starter academic project. It does not include user authentication,
  roles, CSRF protection, or production deployment hardening.
- Do not deploy publicly without adding authentication and security controls.
- Product quantity can be set directly in the product form; use Stock In/Out
  to keep the movement ledger accurate after initial setup.
