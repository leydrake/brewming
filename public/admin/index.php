<?php
/**
 * Admin Dashboard
 * Shows overview statistics
 */

require_once __DIR__ . '/../../app/config/config.php';
require_auth(); // Protect this page

// Connect to database
$conn = get_db_connection();

// Get counts
$menu_count = 0;
$cats_count = 0;
$messages_count = 0;

$result = $conn->query("SELECT COUNT(*) as count FROM menu_items");
if ($result) {
    $menu_count = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM cats");
if ($result) {
    $cats_count = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM messages");
if ($result) {
    $messages_count = $result->fetch_assoc()['count'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <?php echo e($_SESSION['user_name'] ?? 'Admin'); ?>!</p>
                <a href="<?php echo url('logout.php'); ?>" class="btn btn-secondary">Logout</a>
            </div>
            
            <?php
            $flash = get_flash();
            if ($flash):
            ?>
                <div class="alert alert-<?php echo e($flash['type']); ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h2><?php echo $menu_count; ?></h2>
                    <p>Menu Items</p>
                    <a href="<?php echo url('admin/menu.php'); ?>" class="btn btn-primary btn-small">Manage</a>
                </div>
                
                <div class="stat-card">
                    <h2><?php echo $cats_count; ?></h2>
                    <p>Cats</p>
                    <a href="<?php echo url('admin/cats.php'); ?>" class="btn btn-primary btn-small">Manage</a>
                </div>
                
                <div class="stat-card">
                    <h2><?php echo $messages_count; ?></h2>
                    <p>Messages</p>
                    <a href="<?php echo url('admin/messages.php'); ?>" class="btn btn-primary btn-small">View</a>
                </div>
            </div>
            
            <div class="admin-links">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="<?php echo url('admin/menu.php'); ?>">Manage Menu Items</a></li>
                    <li><a href="<?php echo url('admin/cats.php'); ?>">Manage Cats</a></li>
                    <li><a href="<?php echo url('admin/messages.php'); ?>">View Messages</a></li>
                    <li><a href="<?php echo url('index.php'); ?>">View Website</a></li>
                </ul>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

