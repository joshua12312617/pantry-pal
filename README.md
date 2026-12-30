# PantryPal

Keep a pantry inventory and see which recipes match it. PantryPal is a small PHP app that stores ingredients and recipes together in a JSON file.

## Run locally

Use PHP 8.1 or newer with the command-line server. From the repository root, run the following command and open <http://127.0.0.1:8000/>.

```sh
php -S 127.0.0.1:8000 -t public
```

The first request creates `data/pantry.json` with six ingredients and four recipes. Only [public/](public/) is served. PHP needs permission to create and write to the sibling `data/` directory.

## Test a recipe match

1. Start with the sample pantry. All four recipes are ready.
2. Remove **Egg** with the × button. Garden Omelette and Simple Egg Fried Rice now show **Missing: Egg**. Two recipes remain ready.
3. Add `egg` with quantity `6` and unit `pcs`. All four recipes are ready again. Refresh the page to check that the change was saved.

Recipe cards check **ingredient names**. Even one egg satisfies an `egg` entry. The app records quantities and units for inventory, but it does not calculate portions or convert units. Adding the same name and unit increases its quantity. A different unit creates a separate entry.

## Save or reset the sample pantry

Stop the server with `Ctrl+C`. To keep a backup, move `data/pantry.json` to a safe location before restarting the server. If that file is absent, the next visit creates a fresh pantry from [the sample data](public/index.php).

## Deployment limits

This demo has one shared pantry. Everyone who can reach it can change the inventory. Keep it on localhost for personal use. A public deployment would need authentication, CSRF protection and transactional storage for concurrent edits.
