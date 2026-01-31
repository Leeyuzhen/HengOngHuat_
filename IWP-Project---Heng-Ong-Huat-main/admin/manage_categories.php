<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../includes/db.php';

$categoriesData = get_categories();
$packageData = get_packages();
$packageGroups = [];
foreach ($packageData as $p) { $packageGroups[$p['culture']][] = $p; }
$categories = [];
foreach ($categoriesData as $k => $v) {
    $categories[$k] = ['info' => $v, 'packages' => $packageGroups[$k] ?? []];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | ChapterTwo Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/our_package.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { background: #fdfaf9; }</style>
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>

<header class="admin-header">
    <h1>Collections (Categories)</h1>
</header>

<?php if (isset($_GET['status'])): ?>
<div class="admin-status-msg status-<?php echo htmlspecialchars($_GET['status']); ?>">
    <?php
    if ($_GET['status'] === 'saved') echo 'Category saved.';
    elseif ($_GET['status'] === 'deleted') echo 'Category set to inactive (soft deleted).';
    else echo 'An error occurred. Please try again.';
    ?>
</div>
<?php endif; ?>

<div class="header-flex">
    <div>
        <h2 style="margin:0;">Categories</h2>
        <p style="margin:6px 0 0;color:#777;font-size:13px;">Manage your cultural collections and what packages appear on the user site.</p>
    </div>
    <a href="edit_category.php?id=new" class="btn-add"><i class="fa-solid fa-plus"></i> Add Category</a>
</div>

<div class="cat-grid">
    <?php foreach ($categories as $k => $d): 
        $info = $d['info']; $packs = $d['packages'];
    ?>
    <div class="cat-card">
        <h2><?php echo htmlspecialchars($info['name'] ?? $k); ?></h2>
        <?php if (!empty($info['description'])): ?><p class="cat-desc"><?php echo htmlspecialchars($info['description']); ?></p><?php endif; ?>
        <p class="cat-packages"><strong><?php echo count($packs); ?></strong> packages</p>
        <div class="action-links">
            <a href="manage_products.php?filter=<?php echo urlencode($k); ?>">View Packages</a>
            <a href="edit_category.php?id=<?php echo urlencode($k); ?>">Edit</a>
            <a href="delete_category_logic.php?id=<?php echo urlencode($k); ?>" onclick="return confirm('Delete category &quot;<?php echo addslashes($info['name']??$k); ?>&quot;?');">Delete</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

</main></div>
</body>
</html>
