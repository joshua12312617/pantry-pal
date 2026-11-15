<?php
declare(strict_types=1);

$dataDir = dirname(__DIR__) . '/data';
$file = $dataDir . '/pantry.json';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0775, true);
}

function initialData(): array
{
    return [
        'inventory' => [
            ['name' => 'tomato', 'quantity' => 4, 'unit' => 'pcs'],
            ['name' => 'pasta', 'quantity' => 300, 'unit' => 'g'],
            ['name' => 'garlic', 'quantity' => 1, 'unit' => 'bulb'],
            ['name' => 'olive oil', 'quantity' => 1, 'unit' => 'bottle'],
            ['name' => 'egg', 'quantity' => 6, 'unit' => 'pcs'],
            ['name' => 'rice', 'quantity' => 500, 'unit' => 'g'],
        ],
        'recipes' => [
            ['name' => 'Tomato Garlic Pasta', 'category' => 'Quick lunch', 'time' => 20, 'ingredients' => ['tomato', 'pasta', 'garlic', 'olive oil']],
            ['name' => 'Garden Omelette', 'category' => 'Breakfast', 'time' => 15, 'ingredients' => ['egg', 'tomato', 'olive oil']],
            ['name' => 'Simple Egg Fried Rice', 'category' => 'Dinner', 'time' => 25, 'ingredients' => ['egg', 'rice', 'garlic', 'olive oil']],
            ['name' => 'Creamy Tomato Rice', 'category' => 'Comfort food', 'time' => 30, 'ingredients' => ['tomato', 'rice', 'garlic']],
        ],
    ];
}

function loadData(string $file): array
{
    if (!is_file($file)) {
        $data = initialData();
        saveData($file, $data);
        return $data;
    }
    $decoded = json_decode((string) file_get_contents($file), true);
    return is_array($decoded) && isset($decoded['inventory'], $decoded['recipes']) ? $decoded : initialData();
}

function saveData(string $file, array $data): void
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false || file_put_contents($file, $json . PHP_EOL, LOCK_EX) === false) {
        throw new RuntimeException('Could not save pantry data. Check directory permissions.');
    }
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$data = loadData($file);
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'add') {
        $name = strtolower(trim((string) ($_POST['name'] ?? '')));
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $unit = trim((string) ($_POST['unit'] ?? ''));
        if ($name === '' || strlen($name) > 40 || !preg_match('/^[\p{L}][\p{L}\p{N} -]*$/u', $name)) {
            $message = 'Enter an ingredient name using letters, numbers, spaces, or hyphens (up to 40 characters).';
        } elseif ($quantity === false || $quantity < 1 || $quantity > 9999 || $unit === '' || strlen($unit) > 12) {
            $message = 'Quantity must be 1–9999 and unit must be 1–12 characters.';
        } else {
            $found = false;
            foreach ($data['inventory'] as &$item) {
                if (strtolower($item['name']) === $name && $item['unit'] === $unit) {
                    $item['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }
            unset($item);
            if (!$found) {
                $data['inventory'][] = ['name' => $name, 'quantity' => $quantity, 'unit' => $unit];
            }
            saveData($file, $data);
            header('Location: /?saved=1');
            exit;
        }
    } elseif ($action === 'remove') {
        $index = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);
        if ($index !== false && isset($data['inventory'][$index])) {
            array_splice($data['inventory'], $index, 1);
            saveData($file, $data);
            header('Location: /?removed=1');
            exit;
        }
    }
}
if (isset($_GET['saved'])) $message = 'Ingredient added to your pantry.';
if (isset($_GET['removed'])) $message = 'Ingredient removed.';

$available = array_fill_keys(array_map(static fn($item) => strtolower($item['name']), $data['inventory']), true);
$readyCount = 0;
foreach ($data['recipes'] as $recipe) {
    if (count(array_diff($recipe['ingredients'], array_keys($available))) === 0) $readyCount++;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fbf7ef">
  <title>PantryPal — cook what you have</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/" aria-label="PantryPal home"><span class="brand-mark">P</span> pantry<span>pal</span></a><span class="top-note">A little less waste, a lot more flavor.</span></header>
<main class="shell">
  <section class="hero"><div><p class="eyebrow">YOUR KITCHEN, IN GOOD SHAPE</p><h1>Cook something<br><em>good today.</em></h1><p class="hero-copy">See what you have, find a recipe that fits, and make the most of every ingredient.</p></div><div class="hero-art" aria-hidden="true"><div class="sun"></div><div class="produce">🍅</div><div class="leaf leaf-one">✦</div><div class="leaf leaf-two">✦</div></div></section>
  <?php if ($message !== ''): ?><div class="notice" role="status"><?= escape($message) ?></div><?php endif; ?>
  <section class="summary"><div><span class="summary-icon">▦</span><span><strong><?= count($data['inventory']) ?> ingredients</strong><small>in your pantry</small></span></div><div><span class="summary-icon">✳</span><span><strong><?= $readyCount ?> recipes</strong><small>ready to make</small></span></div><p>Good meals start with what you already have.</p></section>
  <div class="content-grid">
    <section class="panel inventory-panel"><div class="section-heading"><div><p class="eyebrow">WHAT YOU HAVE</p><h2>Your pantry</h2></div><span class="count-badge"><?= count($data['inventory']) ?></span></div>
      <form class="add-form" method="post"><input type="hidden" name="action" value="add"><label class="sr-only" for="ingredient">Ingredient</label><input id="ingredient" name="name" maxlength="40" placeholder="e.g. spinach" required><label class="sr-only" for="quantity">Quantity</label><input id="quantity" name="quantity" type="number" min="1" max="9999" value="1" required><label class="sr-only" for="unit">Unit</label><input id="unit" name="unit" maxlength="12" value="pcs" required><button type="submit" aria-label="Add ingredient">+</button></form>
      <ul class="inventory-list">
      <?php if (!$data['inventory']): ?><li class="empty-state">Your pantry is ready for its first ingredient.</li><?php endif; ?>
      <?php foreach ($data['inventory'] as $index => $item): ?><li><span class="ingredient-dot" aria-hidden="true"></span><span class="ingredient-name"><?= escape(ucwords($item['name'])) ?></span><span class="quantity"><?= (int) $item['quantity'] ?> <?= escape($item['unit']) ?></span><form method="post" class="remove-form"><input type="hidden" name="action" value="remove"><input type="hidden" name="index" value="<?= $index ?>"><button type="submit" aria-label="Remove <?= escape($item['name']) ?>">×</button></form></li><?php endforeach; ?>
      </ul>
      <p class="tip"><span>✦</span> Tip: add ingredients as you shop, then let your pantry inspire dinner.</p>
    </section>
    <section class="recipes-section"><div class="section-heading"><div><p class="eyebrow">A LITTLE INSPIRATION</p><h2>Recipes for you</h2></div><span class="recipe-caption">Sorted for your pantry</span></div>
      <div class="recipe-grid">
      <?php foreach ($data['recipes'] as $recipe): $missing = array_values(array_diff($recipe['ingredients'], array_keys($available))); $ready = count($missing) === 0; ?>
        <article class="recipe-card <?= $ready ? 'recipe-ready' : '' ?>"><div class="recipe-top"><span class="recipe-symbol" aria-hidden="true"><?= $ready ? '✓' : '♡' ?></span><span class="recipe-time">◷ <?= (int) $recipe['time'] ?> min</span></div><p class="recipe-category"><?= escape($recipe['category']) ?></p><h3><?= escape($recipe['name']) ?></h3><p class="recipe-ingredients"><?= escape(implode(' · ', array_map('ucwords', $recipe['ingredients']))) ?></p><?php if ($ready): ?><span class="status ready">You have everything</span><?php else: ?><span class="status missing">Missing: <?= escape(implode(', ', array_map('ucwords', $missing))) ?></span><?php endif; ?></article>
      <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<footer>Made with care for curious home cooks <span>·</span> PantryPal demo project</footer>
</body>
</html>
