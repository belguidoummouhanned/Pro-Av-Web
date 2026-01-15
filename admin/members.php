<?php
include '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';
$messageType = '';

// Handle member deletion
if (isset($_GET['delete'])) {
    $memberId = intval($_GET['delete']);
    $conn = getConnection();
    
    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->bind_param("i", $memberId);
    
    if ($stmt->execute()) {
        $message = 'Member deleted successfully';
        $messageType = 'success';
    } else {
        $message = 'Failed to delete member';
        $messageType = 'error';
    }
    
    $stmt->close();
    $conn->close();
}

// Fetch all members
$conn = getConnection();
$result = $conn->query("SELECT * FROM members ORDER BY created_at DESC");
$members = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members - Robotech Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <div class="container">
                <h1>Robotech Admin</h1>
                <div class="admin-nav">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a href="logout.php" class="btn btn-small">Logout</a>
                </div>
            </div>
        </header>

        <main class="admin-content">
            <div class="container">
                <h2>Registered Members</h2>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="members-stats">
                    <p>Total Members: <strong><?php echo count($members); ?></strong></p>
                </div>

                <?php if (empty($members)): ?>
                    <p class="no-members">No members registered yet.</p>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table class="members-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Speciality</th>
                                    <th>Joined Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($member['id']); ?></td>
                                        <td><?php echo htmlspecialchars($member['name']); ?></td>
                                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                                        <td><?php echo htmlspecialchars($member['speciality']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($member['created_at'])); ?></td>
                                        <td>
                                            <a href="?delete=<?php echo $member['id']; ?>" 
                                               class="btn-delete"
                                               onclick="return confirm('Are you sure you want to delete this member?')">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>
