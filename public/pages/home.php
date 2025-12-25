<?php
/**
 * Home Page
 * Hero section with navigation buttons
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to <?php echo e(APP_NAME); ?>!</h1>
                <p class="hero-subtitle">Where coffee meets purrs and paws</p>
                <p class="hero-description">
                    Enjoy delicious beverages while spending quality time with our friendly feline friends. 
                    A purr-fect blend of relaxation and companionship.
                </p>
                <div class="hero-buttons">
                    <a href="<?php echo url('index.php', ['page' => 'menu']); ?>" class="btn btn-primary btn-large">View Menu</a>
                    <a href="<?php echo url('index.php', ['page' => 'cats']); ?>" class="btn btn-secondary btn-large">Meet Our Cats</a>
                </div>
            </div>
        </section>
        
        <section class="features">
            <div class="container">
                <div class="features-grid">
                    <div class="feature-card">
                        <h3>🐱 Adoptable Cats</h3>
                        <p>Meet our friendly cats who are looking for forever homes.</p>
                    </div>
                    <div class="feature-card">
                        <h3>☕ Great Coffee</h3>
                        <p>Enjoy premium coffee and treats while you visit.</p>
                    </div>
                    <div class="feature-card">
                        <h3>❤️ Support Animals</h3>
                        <p>Your visits help care for our cats and support local rescue.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

