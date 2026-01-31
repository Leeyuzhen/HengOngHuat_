<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';
$id = (int)($_GET['id'] ?? 0);
$u = null;
if ($id) {
    $r = mysqli_query($conn, "SELECT id, username, email, created_at FROM login WHERE id=$id AND usertype='user'");
    if ($r && $row = mysqli_fetch_assoc($r)) $u = $row;
}
if (!$u) { header('Location: manage_users.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User | Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>
<header class="admin-header"><h1>Customer: <?php echo htmlspecialchars($u['username']); ?></h1><a href="manage_users.php" class="btn-view">← Back</a></header>
<section class="table-container">
    <p><strong>Username:</strong> <?php echo htmlspecialchars($u['username']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($u['email']); ?></p>
    <p><strong>Joined:</strong> <?php echo date('Y-m-d H:i', strtotime($u['created_at'])); ?></p>
</section>
</main></div>
</body>
</html>
