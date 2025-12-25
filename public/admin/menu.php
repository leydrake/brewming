<?php
/**
 * Admin Menu Management
 * CRUD operations for menu items in one file
 */

require_once __DIR__ . '/../../app/config/config.php';
require_auth(); // Protect this page

$conn = get_db_connection();
$message = '';
$message_type = '';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
        $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            set_flash('success', 'Menu item deleted successfully.');
            redirect(url('admin/menu.php'));
        } else {
            set_flash('error', 'Error deleting menu item.');
        }
        $stmt->close();
    }
}

// Handle form submission (add/update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = sanitize_input($_POST['name'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $price = sanitize_input($_POST['price'] ?? '0');
    $image = sanitize_input($_POST['image'] ?? '');
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // Validation
    if (empty($name) || empty($price)) {
        $message = 'Name and price are required.';
        $message_type = 'error';
    } elseif (!is_numeric($price) || $price < 0) {
        $message = 'Price must be a valid positive number.';
        $message_type = 'error';
    } else {
        if ($action === 'add') {
            // Insert new menu item
            $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, image, is_available) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsi", $name, $description, $price, $image, $is_available);
            
            if ($stmt->execute()) {
                set_flash('success', 'Menu item added successfully.');
                redirect(url('admin/menu.php'));
            } else {
                $message = 'Error adding menu item.';
                $message_type = 'error';
            }
        } elseif ($action === 'update' && isset($_POST['id'])) {
            // Update existing menu item
            $id = (int)$_POST['id'];
            $stmt = $conn->prepare("UPDATE menu_items SET name = ?, description = ?, price = ?, image = ?, is_available = ? WHERE id = ?");
            $stmt->bind_param("ssdsii", $name, $description, $price, $image, $is_available, $id);
            
            if ($stmt->execute()) {
                set_flash('success', 'Menu item updated successfully.');
                redirect(url('admin/menu.php'));
            } else {
                $message = 'Error updating menu item.';
                $message_type = 'error';
            }
        }
        if (isset($stmt)) {
            $stmt->close();
        }
    }
}

// Get all menu items
$menu_items = [];
$query = "SELECT id, name, description, price, image, is_available FROM menu_items ORDER BY name ASC";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = $row;
    }
}

// Get item to edit
$edit_item = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT id, name, description, price, image, is_available FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $edit_item = $result->fetch_assoc();
    }
    $stmt->close();
}

$flash = get_flash();
if ($flash) {
    $message = $flash['message'];
    $message_type = $flash['type'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <div class="admin-header">
                <h1>Manage Menu Items</h1>
                <a href="<?php echo url('admin/index.php'); ?>" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo e($message_type); ?>">
                    <?php echo e($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Add/Edit Form -->
            <div class="admin-form-section">
                <h2><?php echo $edit_item ? 'Edit Menu Item' : 'Add New Menu Item'; ?></h2>
                <form method="POST" action="" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $edit_item ? 'update' : 'add'; ?>">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo e($edit_item['id']); ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo e($edit_item['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"><?php echo e($edit_item['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required 
                                   value="<?php echo e($edit_item['price'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Image URL (optional)</label>
                            <input type="text" id="image" name="image" 
                                   value="<?php echo e($edit_item['image'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_available" value="1" 
                                   <?php echo ($edit_item['is_available'] ?? 1) ? 'checked' : ''; ?>>
                            Available
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_item ? 'Update' : 'Add'; ?> Menu Item
                        </button>
                        <?php if ($edit_item): ?>
                            <a href="<?php echo url('admin/menu.php'); ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- List of Menu Items -->
            <div class="admin-table-section">
                <h2>All Menu Items</h2>
                <?php if (empty($menu_items)): ?>
                    <p>No menu items found. Add your first item above!</p>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menu_items as $item): ?>
                                <tr>
                                    <td><?php echo e($item['id']); ?></td>
                                    <td><?php echo e($item['name']); ?></td>
                                    <td><?php echo e(substr($item['description'], 0, 50)) . (strlen($item['description']) > 50 ? '...' : ''); ?></td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['is_available'] ? 'Yes' : 'No'; ?></td>
                                    <td class="action-buttons">
                                        <a href="<?php echo url('admin/menu.php', ['edit' => $item['id']]); ?>" 
                                           class="btn btn-small btn-secondary">Edit</a>
                                        <a href="<?php echo url('admin/menu.php', ['delete' => $item['id']]); ?>" 
                                           class="btn btn-small btn-danger" 
                                           onclick="return confirmDelete()">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this menu item? This action cannot be undone.');
        }
        
        // Handle delete confirmation
        <?php if (isset($_GET['delete']) && !isset($_GET['confirm'])): ?>
            if (confirm('Are you sure you want to delete this menu item? This action cannot be undone.')) {
                window.location.href = '<?php echo url('admin/menu.php', ['delete' => (int)$_GET['delete'], 'confirm' => 'yes']); ?>';
            } else {
                window.location.href = '<?php echo url('admin/menu.php'); ?>';
            }
        <?php endif; ?>
    </script>
</body>
</html>

