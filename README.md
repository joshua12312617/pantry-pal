# PantryPal

A lightweight pantry and meal-planning app built with PHP. Track ingredients you have, find recipes you can make, and see what is missing.

## Features

- Responsive ingredient inventory with quantity and unit
- Recipe cards with ingredients and clear missing-item lists
- Add/remove inventory items with validation and safe output escaping
- JSON-backed persistence with file locking
- Seeded sample recipes; no database or external libraries required

## Requirements and run

PHP 8.1 or newer with the JSON extension (bundled with most PHP installations).

```sh
php -S 127.0.0.1:8000 -t public
```

Open <http://127.0.0.1:8000>. The app creates `data/pantry.json` on first use. To reset demo data, stop the server and remove that generated data file.

## Note

This is a portfolio demo, not a production multi-user service. For deployment, add authentication, CSRF protection, database-backed transactions, and a dedicated writable data directory outside the public web root.
