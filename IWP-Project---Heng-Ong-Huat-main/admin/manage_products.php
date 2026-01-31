<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../includes/db.php';

$filter = isset($_GET['filter']) ? preg_replace('/[^a-z0-9_]/', '', $_GET['filter']) : null;
$packageData = get_packages($filter);
$categoriesData = get_categories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | ChapterTwo Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/our_package.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>

<header class="admin-header">
    <h1>Products</h1>
    <button type="button" onclick="openModal()" class="btn-add">+ New</button>
</header>

<?php if (isset($_GET['status'])): ?>
<div class="admin-status-msg status-<?php echo $_GET['status']==='success'?'saved':($_GET['status']==='deleted'?'deleted':'error'); ?>">
    <?php echo $_GET['status']==='success' ? 'Package saved.' : ($_GET['status']==='deleted' ? 'Package deleted.' : 'Error.'); ?>
</div>
<?php endif; ?>

<section class="table-container">
    <table class="admin-table">
        <thead><tr><th>Image</th><th>Package</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
            <?php if (empty($packageData)): ?>
            <tr><td colspan="4" class="empty-cell">No packages. Click + New.</td></tr>
            <?php else: ?>
            <?php foreach ($packageData as $p): ?>
            <tr>
                <td><img src="../<?php echo htmlspecialchars($p['image']); ?>" class="product-thumb" alt=""></td>
                <td><strong><?php echo htmlspecialchars($p['title']); ?></strong><br><span class="product-culture"><?php echo strtoupper($p['culture']); ?></span></td>
                <td>RM <?php echo number_format($p['price']); ?></td>
                <td>
                    <button type="button" onclick='editPkg(<?php echo json_encode($p); ?>)' class="btn-edit">Edit</button>
                    <a href="delete_product_logic.php?id=<?php echo urlencode($p['id']); ?>" onclick="return confirm('Delete this package?');" class="btn-delete-link">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<div id="productModal">
    <div class="modal-content">
        <h2 id="modalTitle" class="modal-title">New Package</h2>
        <form action="add_product_logic.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="fId" value="">
            <div class="form-grid">
                <div class="full-width"><label>Title</label><input type="text" name="title" id="fTitle" required></div>
                <div><label>Price (RM)</label><input type="number" name="price" id="fPrice" required></div>
                <div><label>Culture</label>
                    <select name="culture" id="fCulture" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($categoriesData as $ck => $cv): ?><option value="<?php echo htmlspecialchars($ck); ?>"><?php echo htmlspecialchars($cv['name'] ?? $ck); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div><label>Venue</label><select name="venue" id="fVenue"><option value="indoor">Indoor</option><option value="outdoor">Outdoor</option></select></div>
                <div><label>Guest Size</label><select name="guestSize" id="fGuestSize"><option value="small">Small</option><option value="medium">Medium</option><option value="large">Large</option></select></div>
                <div class="full-width"><label>Features (one per line)</label><textarea name="features" id="fFeatures" rows="4" required></textarea></div>
                <div class="full-width"><label>Cover Image</label><input type="file" name="image" id="fImage" accept="image/*"></div>
                <div class="full-width"><label>Gallery (optional)</label><input type="file" name="gallery[]" multiple accept="image/*"></div>
            </div>
            <div class="form-actions">
                <button type="submit" class="button-details" style="padding:12px 24px;border:none;cursor:pointer;border-radius:8px;">Save</button>
                <button type="button" onclick="closeModal()" class="btn-cancel-modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/js/admin-products.js">
    
</script>

</main></div>
</body>
</html>
