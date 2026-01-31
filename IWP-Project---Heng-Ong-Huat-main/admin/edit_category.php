<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../includes/db.php';

$id = isset($_GET['id']) ? preg_replace('/[^a-z0-9_]/', '', $_GET['id']) : 'new';
$isNew = ($id === 'new');
$cat = $isNew ? null : get_category($id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isNew ? 'Add' : 'Edit'; ?> Category | Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/our_package.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>
<header class="admin-header"><h1><?php echo $isNew ? 'New Category' : 'Edit ' . htmlspecialchars($cat['name'] ?? $id); ?></h1><a href="manage_categories.php" class="btn-view">← Back</a></header>

<div class="form-box">
    <form action="save_category_logic.php" method="POST">
        <div class="form-group">
            <label>Culture / Name</label>
            <input type="text" name="culture_name" value="<?php echo $isNew ? '' : htmlspecialchars($cat['name'] ?? $id); ?>" required <?php echo $isNew ? '' : 'readonly'; ?>>
            <?php if (!$isNew): ?><input type="hidden" name="culture_key" value="<?php echo htmlspecialchars($id); ?>"><?php endif; ?>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"><?php echo $isNew ? '' : htmlspecialchars($cat['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>Theme Color</label>
            <input type="color" name="theme_color" value="<?php echo htmlspecialchars($cat['theme_color'] ?? '#8E2E3E'); ?>" style="height:40px;">
        </div>
        <div class="form-group">
            <label>Priority</label>
            <select name="priority">
                <option value="1" <?php echo (!$isNew && ($cat['priority']??2)==1)?'selected':''; ?>>High</option>
                <option value="2" <?php echo ($isNew || ($cat['priority']??2)==2)?'selected':''; ?>>Medium</option>
                <option value="3" <?php echo (!$isNew && ($cat['priority']??2)==3)?'selected':''; ?>>Low</option>
            </select>
        </div>
        <?php if (!$isNew): ?>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?php echo (($cat['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo (($cat['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <?php endif; ?>
        <div class="btn-row">
            <button type="submit" class="button-details" style="padding:12px 24px;border:none;cursor:pointer;border-radius:8px;">Save</button>
            <a href="manage_categories.php" class="btn-cancel-modal" style="padding:12px 24px;background:#eee;color:#333;text-decoration:none;border-radius:8px;display:inline-block;">Cancel</a>
        </div>
    </form>
</div>

</main></div>
</body>
</html>
