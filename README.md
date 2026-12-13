# Inventory Management System

## Project Overview
A web-based Inventory Management System developed using Laravel, MySQL, Blade, and Bootstrap. This application helps manage products, purchases, sales, stock levels, and stock transaction history.

## Technologies Used
- Laravel
- PHP
- MySQL
- Blade
- Bootstrap
- HTML
- CSS

## Project Modules

### 1. Product Management
- Create, view, edit, and delete products.
- Maintain Product Name, Unique SKU, Category, Purchase Price, Selling Price, Current Stock, and Minimum Stock.
- Validate duplicate SKUs.
- Prevent negative stock.
- Prevent deletion of products with existing stock history.

### 2. Purchase Management
- Create purchases with multiple products.
- Automatically calculate item totals and grand total.
- Increase product stock after a successful purchase.
- Record stock IN transactions.
- Edit purchases by reversing old quantities before applying updated quantities.

### 3. Sales Management
- Create sales invoices with multiple products.
- Automatically calculate item totals and grand total.
- Validate available stock before saving a sale.
- Reduce product stock after successful sales.
- Record stock OUT transactions.
- Prevent sales exceeding available stock.

### 4. Stock Management
- View current stock levels.
- Track product stock availability.

### 5. Stock History Management
- Display all stock transactions.
- View Product Name, Transaction Type, Quantity, Previous Stock, New Stock, and Transaction Date.
- Maintain product-wise stock history.
- Support product and date filters.

### 6. Advanced Business Logic
- Use database transactions for stock updates.
- Use `lockForUpdate()` to prevent stock mismatches during simultaneous operations.
- Automatically roll back failed operations.
- Ensure stock and stock history remain consistent.

## Testing and Validation
- Product creation and validation.
- Duplicate SKU validation.
- Purchase creation and editing.
- Purchase stock reversal.
- Sales invoice creation.
- Insufficient stock validation.
- Stock history verification.
- Transaction rollback testing.

## Installation Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/SriNanthini05/inventory-management.git
   ```

2. Open the project folder:

   ```bash
   cd inventory-management
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create the environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your MySQL database in the `.env` file.

7. Run migrations:

   ```bash
   php artisan migrate
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open `http://127.0.0.1:8000` in your browser.

## Developer
Sri Nanthini


