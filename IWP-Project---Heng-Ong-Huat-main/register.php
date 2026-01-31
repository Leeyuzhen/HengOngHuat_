<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/paths.php';
require_once __DIR__ . '/config.php';

$err = ''; $field = '';
$ph = ['username'=>'Username','email'=>'Email','password'=>'Password','confirm'=>'Confirm Password'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? ''); $e = trim($_POST['email'] ?? ''); $p = $_POST['password'] ?? ''; $c = $_POST['password_confirmation'] ?? '';
    if (!$u) { $field = 'username'; $ph['username'] = 'Username is required'; }
    elseif (!filter_var($e, FILTER_VALIDATE_EMAIL)) { $field = 'email'; $ph['email'] = 'Valid email required'; }
    elseif (strlen($p) < 8) { $field = 'password'; $ph['password'] = 'Min 8 characters'; }
    elseif ($p !== $c) { $field = 'confirm'; $ph['confirm'] = 'Passwords do not match'; }

    if (!$field) {
        $chk = mysqli_query($conn, "SELECT 1 FROM login WHERE username='".mysqli_real_escape_string($conn,$u)."' OR email='".mysqli_real_escape_string($conn,$e)."' LIMIT 1");
        if (mysqli_num_rows($chk)) {
            $field = 'username'; $ph['username'] = 'Username or email already used';
        } else {
            $hash = password_hash($p, PASSWORD_DEFAULT);
            $sql = "INSERT INTO login (username,email,password,usertype) VALUES ('".mysqli_real_escape_string($conn,$u)."','".mysqli_real_escape_string($conn,$e)."','$hash','user')";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['username'] = $u;
                $_SESSION['usertype'] = 'user';
                header('Location: ' . base_url('user_dashboard.php')); exit;
            }
            $err = 'Registration failed. Try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/admin-login.css'); ?>">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-image: url("<?php echo base_url('assets/images/home/longg.png'); ?>") !important; background-size: cover; background-attachment: fixed; }
        .back-link { position: absolute; top: 20px; left: 20px; color: #fff; text-decoration: none; z-index: 10; }
        .err { color: #ff6b6b; text-align: center; margin-bottom: 10px; }
        .error-input { border-color: #ff4d4d !important; }
    </style>
</head>
<body>
<div class="wrapper">
    <a href="index.php" class="back-link"><i class='bx bx-arrow-back'></i> Home</a>
    <form method="POST" action="">
        <div class="input-box">
            <div class="header"><h1>Create Account</h1></div>
            <?php if ($err): ?><div class="err"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
            <div class="input-box">
                <input type="text" name="username" placeholder="<?php echo htmlspecialchars($ph['username']); ?>" required class="<?php echo $field==='username'?'error-input':''; ?>" value="<?php echo htmlspecialchars($_POST['username']??''); ?>">
                <i class='bx bx-user'></i>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="<?php echo htmlspecialchars($ph['email']); ?>" required class="<?php echo $field==='email'?'error-input':''; ?>" value="<?php echo htmlspecialchars($_POST['email']??''); ?>">
                <i class='bx bx-envelope'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="<?php echo htmlspecialchars($ph['password']); ?>" required class="<?php echo $field==='password'?'error-input':''; ?>">
                <i class='bx bx-lock-alt'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password_confirmation" placeholder="<?php echo htmlspecialchars($ph['confirm']); ?>" required class="<?php echo $field==='confirm'?'error-input':''; ?>">
                <i class='bx bx-check-shield'></i>
            </div>
            <button type="submit" class="btn">Sign Up</button>
            <div class="forgot" style="text-align:center;margin-top:20px;">
                <label>Already have an account? <a href="login.php" style="color:#ead1cd;">Login</a></label>
            </div>
        </div>
    </form>
</div>
</body>
</html>
