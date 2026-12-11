# Travel Package Information System

## Requirements
- XAMPP (Apache and MySQL)
- PHP with PDO MySQL enabled
- Web browser

## Setup
1. Copy the `travel-package-system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database.sql`, and click **Import** or **Go**.
5. Open `config.php`. Set `$dbHost`, `$dbName`, `$dbUser`, and `$dbPass` to the credentials supplied by your instructor. The default local XAMPP settings are `localhost`, `travel_package_db`, `root`, and a blank password.
6. Open the system at:

   http://localhost/travel-package-system/index.php

## Features
- Create, list, and view travel packages
- Edit package details, prices, and available seats
- Delete a package after confirmation
- Validate required fields, non-negative prices with at most two decimal places, and whole-number seat counts
- Display all prices with two decimal places

## Project files
The CSS is included inside `config.php`, so the project keeps the required eight-file structure.
