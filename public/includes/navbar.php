<?php
/**
 * Navigation Bar
 * Shared navbar component
 */

// Get current page for active link highlighting
$current_page = $_GET['page'] ?? 'home';
?>
<nav class="navbar">
    <div class="container">
        <div class="navbar-brand">
            <a href="<?php echo url('index.php'); ?>"><?php echo e(APP_NAME); ?></a>
        </div>
        <ul class="navbar-nav">
            <li><a href="<?php echo url('index.php', ['page' => 'home']); ?>" 
                   class="<?php echo $current_page === 'home' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo url('index.php', ['page' => 'menu']); ?>" 
                   class="<?php echo $current_page === 'menu' ? 'active' : ''; ?>">Menu</a></li>
            <li><a href="<?php echo url('index.php', ['page' => 'cats']); ?>" 
                   class="<?php echo $current_page === 'cats' ? 'active' : ''; ?>">Cats</a></li>
            <li><a href="<?php echo url('index.php', ['page' => 'contact']); ?>" 
                   class="<?php echo $current_page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="<?php echo url('admin/index.php'); ?>">Admin</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

