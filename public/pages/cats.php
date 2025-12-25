<?php
/**
 * Cats Page
 * Displays cats from database
 */

// Connect to database
$conn = get_db_connection();

// Get all cats
$query = "SELECT id, name, age, breed, description, image, status FROM cats ORDER BY name ASC";
$result = $conn->query($query);

$cats = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cats[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Cats - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="page-title">Meet Our Cats</h1>
            
            <?php if (empty($cats)): ?>
                <p>No cats available at the moment. Check back soon!</p>
            <?php else: ?>
                <div class="cats-grid">
                    <?php foreach ($cats as $cat): ?>
                        <div class="cat-card">
                            <?php if (!empty($cat['image'])): ?>
                                <img src="<?php echo e($cat['image']); ?>" alt="<?php echo e($cat['name']); ?>" class="cat-image">
                            <?php else: ?>
                                <div class="cat-image-placeholder">
                                    <span>🐱</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="cat-card-content">
                                <h3><?php echo e($cat['name']); ?></h3>
                                
                                <div class="cat-info">
                                    <?php if ($cat['age']): ?>
                                        <p><strong>Age:</strong> <?php echo e($cat['age']); ?> years</p>
                                    <?php endif; ?>
                                    
                                    <?php if ($cat['breed']): ?>
                                        <p><strong>Breed:</strong> <?php echo e($cat['breed']); ?></p>
                                    <?php endif; ?>
                                </div>
                                
                                <p class="cat-description"><?php echo e($cat['description']); ?></p>
                                
                                <span class="badge badge-<?php echo e(strtolower($cat['status'])); ?>">
                                    <?php echo e(ucfirst($cat['status'])); ?>
                                </span>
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

