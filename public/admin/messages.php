<?php
/**
 * Admin Messages Management
 * View contact form messages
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
        $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            set_flash('success', 'Message deleted successfully.');
            redirect(url('admin/messages.php'));
        } else {
            set_flash('error', 'Error deleting message.');
        }
        $stmt->close();
    }
}

// Get all messages
$messages = [];
$query = "SELECT id, full_name, email, subject, message, created_at FROM messages ORDER BY created_at DESC";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

// Get message to view
$view_message = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    $stmt = $conn->prepare("SELECT id, full_name, email, subject, message, created_at FROM messages WHERE id = ?");
    $stmt->bind_param("i", $view_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $view_message = $result->fetch_assoc();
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
    <title>Messages - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <div class="admin-header">
                <h1>Contact Messages</h1>
                <a href="<?php echo url('admin/index.php'); ?>" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo e($message_type); ?>">
                    <?php echo e($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($view_message): ?>
                <!-- View Single Message -->
                <div class="message-detail">
                    <div class="message-header">
                        <h2><?php echo e($view_message['subject']); ?></h2>
                        <a href="<?php echo url('admin/messages.php'); ?>" class="btn btn-secondary">← Back to List</a>
                    </div>
                    
                    <div class="message-info">
                        <p><strong>From:</strong> <?php echo e($view_message['full_name']); ?></p>
                        <p><strong>Email:</strong> <a href="mailto:<?php echo e($view_message['email']); ?>"><?php echo e($view_message['email']); ?></a></p>
                        <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($view_message['created_at'])); ?></p>
                    </div>
                    
                    <div class="message-content">
                        <h3>Message:</h3>
                        <p><?php echo nl2br(e($view_message['message'])); ?></p>
                    </div>
                    
                    <div class="message-actions">
                        <a href="mailto:<?php echo e($view_message['email']); ?>?subject=Re: <?php echo urlencode($view_message['subject']); ?>" 
                           class="btn btn-primary">Reply</a>
                        <a href="<?php echo url('admin/messages.php', ['delete' => $view_message['id']]); ?>" 
                           class="btn btn-danger" 
                           onclick="return confirmDelete()">Delete</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- List of Messages -->
                <div class="admin-table-section">
                    <h2>All Messages (<?php echo count($messages); ?>)</h2>
                    <?php if (empty($messages)): ?>
                        <p>No messages yet.</p>
                    <?php else: ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><?php echo e($msg['id']); ?></td>
                                        <td><?php echo e($msg['full_name']); ?></td>
                                        <td><?php echo e($msg['email']); ?></td>
                                        <td><?php echo e($msg['subject']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                                        <td class="action-buttons">
                                            <a href="<?php echo url('admin/messages.php', ['view' => $msg['id']]); ?>" 
                                               class="btn btn-small btn-primary">View</a>
                                            <a href="<?php echo url('admin/messages.php', ['delete' => $msg['id']]); ?>" 
                                               class="btn btn-small btn-danger" 
                                               onclick="return confirmDelete()">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this message? This action cannot be undone.');
        }
        
        // Handle delete confirmation
        <?php if (isset($_GET['delete']) && !isset($_GET['confirm'])): ?>
            if (confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
                window.location.href = '<?php echo url('admin/messages.php', ['delete' => (int)$_GET['delete'], 'confirm' => 'yes']); ?>';
            } else {
                window.location.href = '<?php echo url('admin/messages.php'); ?>';
            }
        <?php endif; ?>
    </script>
</body>
</html>

