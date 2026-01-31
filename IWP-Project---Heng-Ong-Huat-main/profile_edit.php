<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header('Location: ' . base_url('login.php')); exit;
}
require_once __DIR__ . '/includes/db.php';
$user_id = (int)($_SESSION['user_id'] ?? 0);
$user = get_user_by_id($user_id);
if (!$user) {
    header('Location: ' . base_url('user_dashboard.php')); exit;
}
$msg = '';
if (isset($_GET['saved'])) $msg = 'Profile updated successfully.';
elseif (isset($_GET['err'])) $msg = strlen($_GET['err']) > 2 ? htmlspecialchars($_GET['err']) : 'Update failed. Please try again.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/profile-edit.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/includes/header_user.php'; ?>

<main class="profile-edit-main">
    <h1 class="profile-edit-heading">Edit Profile</h1>
    <p class="profile-edit-sub">Update your account details</p>

    <?php if ($msg): ?>
    <div class="profile-edit-msg <?php echo isset($_GET['saved']) ? 'msg-success' : 'msg-error'; ?>">
        <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    <div class="profile-edit-card">
        <form action="<?php echo base_url('profile_edit_logic.php'); ?>" method="POST" id="profileForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required readonly class="readonly">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="e.g. 012-3456789">
            </div>
            <div class="form-group">
                <label for="password">New password (leave blank to keep current)</label>
                <input type="password" id="password" name="password" placeholder="Min 8 characters" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm new password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat new password" autocomplete="new-password">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Save changes</button>
                <a href="<?php echo base_url('user_dashboard.php'); ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="<?php echo base_url('assets/js/profile-edit.js'); ?>"></script>
</body>
</html>
