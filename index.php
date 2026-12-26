<?php
require __DIR__ . '/auth.php';

$page = $_GET['page'] ?? 'home';
$pages = ['home', 'login', 'signup', 'dashboard', 'map', 'report'];
if (!in_array($page, $pages, true)) $page = 'home';

if (in_array($page, ['dashboard', 'map', 'report'], true)) require_user();
if (signed_in() && in_array($page, ['login', 'signup'], true)) go('dashboard');

$count = null;
if ($page === 'dashboard') {
    try {
        require __DIR__ . '/db.php';
        $stmt = $pdo->prepare('SELECT count(*) FROM spatial_reports WHERE user_id = ?');
        $stmt->execute([$_SESSION['uid']]);
        $count = $stmt->fetchColumn();
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM Perak Spatial Portal</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>
<header>
    <h1>UiTM Perak Spatial Portal</h1>
    <p>GST353 | Field Reporting Portal by Najiy (2025852678)</p>
    <button id="menuBtn" type="button" aria-expanded="true">Toggle menu</button>
</header>

<div class="layout">
    <aside id="sidebar">
        <nav aria-label="Main navigation">
            <a href="index.php?page=home">Home</a>
            <?php if (!signed_in()): ?>
                <a href="index.php?page=login">Login</a>
                <a href="index.php?page=signup">Sign Up</a>
            <?php else: ?>
                <p>Hello, <?= h($_SESSION['username']) ?></p>
                <a href="index.php?page=dashboard">Dashboard</a>
                <a href="index.php?page=map">Map</a>
                <a href="index.php?page=report">Spatial Reporting</a>
                <form method="post" action="account.php">
                    <?php csrf_field(); ?>
                    <button name="action" value="logout">Logout</button>
                </form>
            <?php endif; ?>
        </nav>
    </aside>

    <main>
        <?php if (isset($_SESSION['flash'])): ?>
            <p class="notice" role="status"><?= h($_SESSION['flash']) ?></p>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        <?php require __DIR__ . '/pages.php'; ?>
    </main>
</div>

<footer>GST353 | UiTM Perak Spatial Portal</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="ui.js"></script>
<?php if ($page === 'map'): ?>
    <script src="script.js"></script>
<?php elseif ($page === 'report'): ?>
    <script src="report.js"></script>
<?php endif; ?>
</body>
</html>