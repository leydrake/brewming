<?php
/**
 * Menu Page
 * Displays menu items from database
 */

// Connect to database
$conn = get_db_connection();

// Get all menu items
$query = "SELECT id, name, description, price, image, is_available FROM menu_items ORDER BY name ASC";
$result = $conn->query($query);

$menu_items = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="page-title">Our Menu</h1>
            
            <?php
            $flash = get_flash();
            if ($flash):
            ?>
                <div class="alert alert-<?php echo e($flash['type']); ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($menu_items)): ?>
                <p>No menu items available at the moment. Check back soon!</p>
            <?php else: ?>
                <div class="menu-grid">
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-card">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" class="menu-image">
                            <?php else: ?>
                                <div class="menu-image-placeholder">
                                    <span>🍵</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="menu-card-content">
                                <div class="menu-header">
                                    <h3><?php echo e($item['name']); ?></h3>
                                    <?php if (!$item['is_available']): ?>
                                        <span class="badge badge-unavailable">Unavailable</span>
                                    <?php endif; ?>
                                </div>
                                <p class="menu-description"><?php echo e($item['description']); ?></p>
                                <p class="menu-price">$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

