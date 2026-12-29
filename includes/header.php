<?php
$configPath = __DIR__ . '/../config.php';
require_once file_exists($configPath) ? $configPath : __DIR__ . '/../config.example.php';

$pageTitle = $pageTitle ?? 'Lost & Found';
$current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$navItems = [
    'index.php' => 'Home',
    'report.php' => 'Report Item',
    'my_reports.php' => 'My Reports',
    'admin.php' => 'Admin',
    'login.php' => 'Login',
    'register.php' => 'Register',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> &middot; College Lost &amp; Found</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <nav class="navbar container" aria-label="Main navigation">
        <a class="brand" href="index.php">Lost<span>&amp;</span>Found</a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">Menu</button>
        <ul class="nav-links" id="primary-nav">
            <?php foreach ($navItems as $href => $label): ?>
                <li>
                    <a href="<?php echo $href; ?>" class="<?php echo $current === $href ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
<main class="container page">
