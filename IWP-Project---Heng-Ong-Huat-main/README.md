# ChapterTwo Wedding Planner (PHP + MySQL)

## Requirements
- XAMPP (Apache + MySQL) or WAMP/MAMP
- PHP + MySQL (via XAMPP)

## How to run (XAMPP)
- **Step 1**: Copy the folder `IWP-Project---Heng-Ong-Huat-main` into your XAMPP web root:
  - Typically: `C:\xampp\htdocs\IWP-Project---Heng-Ong-Huat-main`
- **Step 2**: Start **Apache** and **MySQL** in XAMPP Control Panel.
- **Step 3**: Open the site:
  - `http://localhost/IWP-Project---Heng-Ong-Huat-main/index.php`

## Database setup (phpMyAdmin)
### Fresh database (new install)
- Open phpMyAdmin (usually `http://localhost/phpmyadmin`)
- Go to **Import**
- Import: `database.sql`
  - This creates the DB **`wedding_planner`**, tables, and seed packages.

### Existing database (already imported before)
Run `database_migration.sql` statements (phpMyAdmin → `wedding_planner` → **SQL** tab):

```sql
ALTER TABLE categories ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active';
ALTER TABLE login ADD COLUMN phone VARCHAR(50) DEFAULT NULL;
ALTER TABLE packages ADD COLUMN stock INT NOT NULL DEFAULT 10;

UPDATE packages SET image = REPLACE(image, 'Yu Zhen/images/', 'assets/images/packages/');
UPDATE packages SET gallery = REPLACE(gallery, 'Yu Zhen/images/', 'assets/images/packages/');
```

### Quick verify queries
```sql
SELECT id, title, stock, image FROM packages ORDER BY title;
SELECT COUNT(*) AS orders_count FROM orders;
```

## Where to edit things (most common)

### Add content on Product Details page (below gallery)
- **Main page file**: `product_details.php`
  - Look for the section: `extras-section` (below the gallery section)
  - Add/edit more blocks like:
    - Photographer
    - Wedding Venue
    - Catering
    - Decoration
- **Styles for that section**: `assets/css/product-details.css`
  - Look for: `.extras-section`, `.extra-row`, `.extra-media`, `.extra-content`

### Header / navbar (colors + logged-in buttons)
- `includes/header_user.php`
  - Logged-in buttons: **Orders / Profile / Logout**
  - Light header mode on light pages (so header text is visible)

### Catalogue (Services) page
- `catalogue.php` (page)
- `assets/js/catalogue.js` (render/filter JS)
- `assets/css/our_package.css` (package cards styling)

### Cart
- `cart.php` (cart UI)
- `cart_add.php` (add item)
- `cart_update.php` (qty + / -)
- `cart_remove.php` (remove item)

### Checkout / booking placement
- `checkout.php` (billing form UI)
- `checkout_process.php` (creates `orders` + `order_items`, decrements stock atomically)

## Stock rules (inventory)
- `packages.stock` is the shared remaining stock per package.
- Default is **10**.
- Cart is capped to **min(10 per user, available stock)**.
- Checkout does an atomic decrement to prevent overselling when multiple users buy the same package.

## Assets structure
- CSS: `assets/css/`
- JS: `assets/js/`
- Home/team images: `assets/images/home/`
- Package images/gallery: `assets/images/packages/`

## Admin pages (CRUD)
- Admin login: `admin/login.php`
- Dashboard: `admin/dashboard.php`
- Categories: `admin/manage_categories.php`, `admin/edit_category.php`
- Products: `admin/manage_products.php`, `admin/add_product_logic.php`, `admin/delete_product_logic.php`
- Bookings: `admin/manage_bookings.php`
- Users: `admin/manage_users.php`, `admin/user_view.php`, `admin/user_delete.php`

