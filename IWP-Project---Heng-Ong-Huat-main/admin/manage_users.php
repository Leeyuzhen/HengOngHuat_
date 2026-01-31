<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$where = "usertype='user'";
if ($search) $where .= " AND (username LIKE '%$search%' OR email LIKE '%$search%')";
$res = mysqli_query($conn, "SELECT id, username, email, created_at FROM login WHERE $where ORDER BY created_at DESC");
$users = [];
while ($row = mysqli_fetch_assoc($res)) $users[] = $row;

$total = count($users);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | ChapterTwo Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>

<header class="admin-header">
    <div>
        <h1>Manage Customers</h1>
        <p>Registered users</p>
    </div>
    <form method="GET" class="admin-search-form">
        <input type="text" name="q" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn-view">Search</button>
    </form>
</header>

<section class="stats-grid" style="margin-bottom:30px;">
    <div class="stat-card"><i class="fas fa-users"></i><div class="stat-info"><h3><?php echo $total; ?></h3><p>Total Customers</p></div></div>
</section>

<section class="table-container table-section">
    <h2 class="section-title">Customer List</h2>
    <table>
        <thead><tr><th>Username</th><th>Email</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
            <?php if (empty($users)): ?>
            <tr><td colspan="4" class="empty-cell">No customers found.</td></tr>
            <?php else: ?>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($u['created_at'])); ?></td>
                <td>
                    <a href="user_view.php?id=<?php echo (int)$u['id']; ?>" class="view">View</a>
                    <a href="user_delete.php?id=<?php echo (int)$u['id']; ?>" class="delete" onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

</main></div>
</body>
</html>
