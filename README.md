# PantryPal

Keep a pantry inventory and see which recipes match it. PantryPal is a small PHP app that stores ingredients and recipes together in a JSON file.

## Run locally

Use PHP 8.1 or newer. [Download the ZIP](https://github.com/joshua12312617/pantry-pal/archive/refs/heads/main.zip) and extract it, or clone the repository. Open a terminal in the folder that contains `public` and this README.

### Windows with XAMPP

In PowerShell, run the PHP executable bundled with XAMPP. Adjust the installation path if yours differs.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t public
```

This starts PHP's built-in server. You can leave Apache and MySQL stopped. Keep the project outside `htdocs` so that the pantry data stays outside Apache's document root.

### PHP on your PATH

```sh
php -S 127.0.0.1:8000 -t public
```

### Open the app

Keep the terminal open and visit <http://127.0.0.1:8000/>. The first request creates `data/pantry.json` with six ingredients and four recipes. PHP needs permission to create and write to `data/`.

## Test a recipe match

1. Start with the sample pantry. All four recipes are ready.
2. Remove **Egg** with the × button. Garden Omelette and Simple Egg Fried Rice now show **Missing: Egg**. Two recipes remain ready.
3. Add `egg` with quantity `6` and unit `pcs`. All four recipes are ready again. Refresh the page to check that the change was saved.

![PantryPal after removing Egg, with five ingredients and two recipes ready](docs/recipe-match.png)

*The sample pantry after step 2. The two affected recipes show which ingredient is missing.*

Recipe cards check **ingredient names**. Even one egg satisfies an `egg` entry. The app records quantities and units for inventory, but it does not calculate portions or convert units. Adding the same name and unit increases its quantity. A different unit creates a separate entry.

## Save or reset the sample pantry

Stop the server with `Ctrl+C`. To keep a backup, move `data/pantry.json` to a safe location before restarting the server. If that file is absent, the next visit creates a fresh pantry from [the sample data](public/index.php).

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| PHP cannot find `public` | Open the extracted folder containing [public/index.php](public/index.php) before running the command. |
| Port 8000 is in use | Use `127.0.0.1:8001` in the command and visit the same address in the browser. |
| Styles are missing or saving sends you to a different page | Serve `public` at the site root. The app uses `/style.css` and redirects to `/` after changes, so a nested URL like `localhost/pantry-pal/public/` breaks those paths. |

## Deployment limits

This demo has one shared pantry. Everyone who can reach it can change the inventory. Keep it on localhost for personal use. A public deployment would need authentication, CSRF protection and transactional storage for concurrent edits.
