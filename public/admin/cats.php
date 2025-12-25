<?php
/**
 * Admin Cats Management
 * CRUD operations for cats in one file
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
        $stmt = $conn->prepare("DELETE FROM cats WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            set_flash('success', 'Cat deleted successfully.');
            redirect(url('admin/cats.php'));
        } else {
            set_flash('error', 'Error deleting cat.');
        }
        $stmt->close();
    }
}

// Handle form submission (add/update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = sanitize_input($_POST['name'] ?? '');
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $breed = sanitize_input($_POST['breed'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $image = sanitize_input($_POST['image'] ?? '');
    $status = sanitize_input($_POST['status'] ?? 'available');
    
    // Validation
    if (empty($name)) {
        $message = 'Name is required.';
        $message_type = 'error';
    } else {
        if ($action === 'add') {
            // Insert new cat
            $stmt = $conn->prepare("INSERT INTO cats (name, age, breed, description, image, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissss", $name, $age, $breed, $description, $image, $status);
            
            if ($stmt->execute()) {
                set_flash('success', 'Cat added successfully.');
                redirect(url('admin/cats.php'));
            } else {
                $message = 'Error adding cat.';
                $message_type = 'error';
            }
        } elseif ($action === 'update' && isset($_POST['id'])) {
            // Update existing cat
            $id = (int)$_POST['id'];
            $stmt = $conn->prepare("UPDATE cats SET name = ?, age = ?, breed = ?, description = ?, image = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sissssi", $name, $age, $breed, $description, $image, $status, $id);
            
            if ($stmt->execute()) {
                set_flash('success', 'Cat updated successfully.');
                redirect(url('admin/cats.php'));
            } else {
                $message = 'Error updating cat.';
                $message_type = 'error';
            }
        }
        if (isset($stmt)) {
            $stmt->close();
        }
    }
}

// Get all cats
$cats = [];
$query = "SELECT id, name, age, breed, description, image, status FROM cats ORDER BY name ASC";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cats[] = $row;
    }
}

// Get cat to edit
$edit_cat = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT id, name, age, breed, description, image, status FROM cats WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $edit_cat = $result->fetch_assoc();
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
    <title>Manage Cats - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <div class="admin-header">
                <h1>Manage Cats</h1>
                <a href="<?php echo url('admin/index.php'); ?>" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo e($message_type); ?>">
                    <?php echo e($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Add/Edit Form -->
            <div class="admin-form-section">
                <h2><?php echo $edit_cat ? 'Edit Cat' : 'Add New Cat'; ?></h2>
                <form method="POST" action="" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $edit_cat ? 'update' : 'add'; ?>">
                    <?php if ($edit_cat): ?>
                        <input type="hidden" name="id" value="<?php echo e($edit_cat['id']); ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Name *</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo e($edit_cat['name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="age">Age (years)</label>
                            <input type="number" id="age" name="age" min="0" max="30" 
                                   value="<?php echo e($edit_cat['age'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="breed">Breed</label>
                        <input type="text" id="breed" name="breed" 
                               value="<?php echo e($edit_cat['breed'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo e($edit_cat['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="image">Image URL (optional)</label>
                            <input type="text" id="image" name="image" 
                                   value="<?php echo e($edit_cat['image'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="available" <?php echo ($edit_cat['status'] ?? 'available') === 'available' ? 'selected' : ''; ?>>Available</option>
                                <option value="adopted" <?php echo ($edit_cat['status'] ?? '') === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                                <option value="pending" <?php echo ($edit_cat['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_cat ? 'Update' : 'Add'; ?> Cat
                        </button>
                        <?php if ($edit_cat): ?>
                            <a href="<?php echo url('admin/cats.php'); ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- List of Cats -->
            <div class="admin-table-section">
                <h2>All Cats</h2>
                <?php if (empty($cats)): ?>
                    <p>No cats found. Add your first cat above!</p>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Breed</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cats as $cat): ?>
                                <tr>
                                    <td><?php echo e($cat['id']); ?></td>
                                    <td><?php echo e($cat['name']); ?></td>
                                    <td><?php echo $cat['age'] ? e($cat['age']) : 'N/A'; ?></td>
                                    <td><?php echo e($cat['breed'] ?: 'N/A'); ?></td>
                                    <td><?php echo e(ucfirst($cat['status'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="<?php echo url('admin/cats.php', ['edit' => $cat['id']]); ?>" 
                                           class="btn btn-small btn-secondary">Edit</a>
                                        <a href="<?php echo url('admin/cats.php', ['delete' => $cat['id']]); ?>" 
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
            return confirm('Are you sure you want to delete this cat? This action cannot be undone.');
        }
        
        // Handle delete confirmation
        <?php if (isset($_GET['delete']) && !isset($_GET['confirm'])): ?>
            if (confirm('Are you sure you want to delete this cat? This action cannot be undone.')) {
                window.location.href = '<?php echo url('admin/cats.php', ['delete' => (int)$_GET['delete'], 'confirm' => 'yes']); ?>';
            } else {
                window.location.href = '<?php echo url('admin/cats.php'); ?>';
            }
        <?php endif; ?>
    </script>
</body>
</html>

