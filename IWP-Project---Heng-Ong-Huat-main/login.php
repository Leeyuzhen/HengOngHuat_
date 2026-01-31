<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/paths.php';
require_once __DIR__ . '/config.php';

if (isset($_SESSION['username']) && isset($_SESSION['usertype'])) {
    if ($_SESSION['usertype'] === 'admin') { header('Location: ' . base_url('admin/dashboard.php')); exit; }
    header('Location: ' . base_url('user_dashboard.php')); exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $p = $_POST['password'] ?? '';
    if ($u && $p) {
        $res = mysqli_query($conn, "SELECT id, username, password, usertype FROM login WHERE username='$u' LIMIT 1");
        $row = $res ? mysqli_fetch_assoc($res) : null;
        if ($row && password_verify($p, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['usertype'] = $row['usertype'];
            if ($row['usertype'] === 'admin') { header('Location: ' . base_url('admin/dashboard.php')); exit; }
            header('Location: ' . base_url('user_dashboard.php')); exit;
        }
    }
    $err = 'Username or password incorrect.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/admin-login.css'); ?>">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-image: url("<?php echo base_url('assets/images/home/longg.png'); ?>") !important; background-size: cover; background-attachment: fixed; }
        .wrapper { position: relative; }
        .back-link { position: absolute; top: 20px; left: 20px; color: #fff; text-decoration: none; font-size: 14px; z-index: 10; }
        .back-link:hover { text-decoration: underline; }
        .err { color: #ff6b6b; text-align: center; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="wrapper">
    <a href="index.php" class="back-link"><i class='bx bx-arrow-back'></i> Back to Home</a>
    <form method="POST" action="">
        <div class="input-box">
            <div class="header"><h1>Welcome Back</h1></div>
            <?php if ($err): ?><div class="err"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                <i class='bx bx-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class='bx bx-lock-alt'></i>
            </div>
            <button type="submit" class="btn">Login</button>
            <div class="forgot" style="text-align:center;margin-top:20px;">
                <label>Don't have an account? <a href="register.php" style="color:#ead1cd;">Sign up</a></label>
            </div>
            <div style="text-align:center;margin-top:10px;">
                <a href="admin/login.php" style="color:rgba(255,255,255,0.8);font-size:13px;">Admin Login</a>
            </div>
        </div>
    </form>
</div>
</body>
</html>
