# stockify

DIT Project — a PHP and MySQL wholesale shopping application for browsing products, managing a cart and placing orders, with an administration dashboard for products and order statuses.

## Implemented workflows

- Customer registration and login using PHP sessions and password hashing.
- Product browsing and a browser-side shopping cart.
- Checkout and order persistence with inventory updates.
- Administrator product creation, editing and deletion.
- Order status management and customer order retrieval.

## Technology

PHP, MySQL, PDO, HTML, CSS and vanilla JavaScript. The database helper also exposes a MySQLi connection. There is no Composer or npm manifest in the repository.

## Local setup and repository gaps

This checkout is a source snapshot and needs setup work before the complete application can run.

1. Clone the repository into a local PHP development environment.
2. Enable PHP's PDO MySQL extension; enable MySQLi if using the helper that requires it.
3. Create a MySQL database and configure your local connection in `includes/db_connect.php`. The checked-in configuration uses the database name `stockify`.
4. Supply a database schema compatible with the queries in the PHP files. The source references `users`, `products` and `orders`; no SQL schema, migration or seed data is included.
5. Reconcile the expected directory layout before trying end-to-end workflows. Pages reference `assets/css/`, `assets/js/`, `assets/uploads/` and `backend/`, while the supplied CSS, JavaScript and endpoint files are stored at the repository root. Several endpoint files also use parent-relative include paths.
6. Supply missing referenced resources, including `my_account.php` and product images, as needed.

Once the database and paths are prepared, serve the project root with a PHP-capable web server. For a local development preview:

```sh
php -S localhost:8000
```

Visit `http://localhost:8000/index.php`. Opening PHP files directly or hosting them on GitHub Pages will not execute the backend.

## Source layout

| Location | Purpose |
| --- | --- |
| `index.php`, `shop.php` | Landing page and catalogue |
| `login.php`, `register.php` | Authentication screens |
| `cart.php`, `checkout.php` | Cart and checkout screens |
| `admin*.php` | Administration screens and endpoints |
| `fetch_*.php`, `save_order.php` | Data retrieval and order processing |
| `includes/` | Database, sessions and shared page fragments |
| Root CSS and JavaScript files | Frontend styles and interactions |

## Verification

No automated test suite is included. After preparing the local environment, check registration, login, product loading, cart quantities, checkout, stock changes and administrator authorization. Verify that each request reaches its intended endpoint and that assets load without missing-file errors.

The checkout JavaScript includes simulated payment behavior; a real payment-provider integration is not established by this repository. Use test data when evaluating the application.

## License

MIT — see [LICENSE](LICENSE).
