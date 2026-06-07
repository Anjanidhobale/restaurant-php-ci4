# Restaurant API and Cart — PHP CodeIgniter 4

REST API and Shopping Cart built with CodeIgniter 4 and MySQL.

## Tech Stack
- PHP 8.2 + CodeIgniter 4.7
- MySQL with MySQLi driver
- Composer
- JavaScript for cart UI

## Setup

### 1. Clone the repo
git clone https://github.com/Anjanidhobale/restaurant-php-ci4.git
cd restaurant-php-ci4

### 2. Install dependencies
composer install

### 3. Configure environment
Copy env to .env and update:
CI_ENVIRONMENT = development
database.default.hostname = localhost
database.default.database = restaurant_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306

### 4. Import database
Run database/restaurant_db.sql in MySQL Workbench

### 5. Run server
php spark serve

## Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/v1/orders | All orders with full details |
| GET | /api/v1/orders/{id} | Single order details |
| GET | /cart | Shopping cart UI |

## Cart Features
- 5 menu items with prices
- Click to add to cart
- Qty increase and decrease buttons
- 12.5 percent inclusive tax calculation
- Shows Total Incl Tax, Tax Amount, Total Excl Tax