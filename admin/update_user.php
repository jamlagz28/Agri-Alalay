<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle user update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
    $stmt->execute([$name, $phone, $address, $user_id]);
    $success = "User updated successfully!";
}

// Handle user delete
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=? AND role != 'admin'");
    $stmt->execute([$user_id]);
    $success = "User deleted successfully!";
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Users - Agri-Alalay Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .user-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        .user-table th, .user-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .user-table th {
            background: var(--primary-green);
            color: white;
        }
        .edit-form {
            display: none;
            background: #f9f9f9;
            padding: 20px;
            margin-top: 10px;
            border-radius: 5px;
        }
        .edit-form.active {
            display: block;
        }
        .btn-small {
            padding: 5px 10px;
            font-size: 12px;
            margin: 2px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="register_user.php">➕ Register User</a>
        <a href="update_user.php" style="background: var(--secondary-green);">✏️ Update Users</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>✏️ Manage System Users</h1>
        
        <?php if(isset($success)): ?>
            <div class="message success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $users->fetch()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo ucfirst($user['role']); ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['phone']; ?></td>
                        <td>
                            <button onclick="toggleEdit(<?php echo $user['id']; ?>)" class="btn-primary btn-small">✏️ Edit</button>
                            <?php if($user['role'] != 'admin'): ?>
                            <a href="?delete=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')" class="btn-small" style="background: red; color: white; padding: 5px 10px; text-decoration: none;">🗑️ Delete</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr id="edit-<?php echo $user['id']; ?>" class="edit-form">
                        <td colspan="6">
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" rows="2"><?php echo $user['address']; ?></textarea>
                                </div>
                                <button type="submit" name="update_user" class="btn-primary">Save Changes</button>
                                <button type="button" onclick="toggleEdit(<?php echo $user['id']; ?>)" class="btn-secondary">Cancel</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function toggleEdit(userId) {
            const editForm = document.getElementById('edit-' + userId);
            editForm.classList.toggle('active');
        }
    </script>
</body>
</html>