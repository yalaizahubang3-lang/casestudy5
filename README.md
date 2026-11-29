# Travel Package Information System

Basic HTML, PHP, MySQL, and PDO CRUD application.

## Setup
1. Copy `travel-package-system` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. Use the Import tab to import `database.sql`. It creates `travel_package_db`, the `packages` table, and three fictional sample records.
5. Set the MySQL username and password in `config.php` to the credentials supplied by your instructor. Defaults are `root` and a blank password.
6. Open `http://localhost/travel-package-system/index.php`.

## Validation
Price must be non-negative with at most two decimal places. Available seats must be a whole number >= 0. Prices should display with two decimal places.

All changes use POST and prepared statements. Saved values are escaped before display.
