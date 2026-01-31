<?php
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    $redirect = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header('Location: ' . $redirect);
    exit;
}

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_secure' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict'
    ]);
}

if (empty($_SESSION)) {
    session_regenerate_id(true);
}

if (isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin') {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt'] = 0;
}

$err = '';
$fake_hash = '$2y$10$' . str_repeat('0', 53);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $err = 'Invalid security token.';
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt'] = time();
    } else {
        if ($_SESSION['login_attempts'] >= 5) {
            $lockout_duration = 900;
            if (time() - $_SESSION['last_attempt'] < $lockout_duration) {
                $err = 'Too many login attempts. Please try again in 15 minutes.';
            } else {
                $_SESSION['login_attempts'] = 0;
            }
        }
        
        if (empty($err)) {
            $u = trim($_POST['username'] ?? '');
            $p = $_POST['password'] ?? '';
            
            if ($u && $p) {
                $stmt = $conn->prepare("SELECT id, username, password, usertype FROM login WHERE username=? AND usertype='admin' LIMIT 1");
                $stmt->bind_param("s", $u);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                $stmt->close();
                
                $hash = $row['password'] ?? $fake_hash;
                if (password_verify($p, $hash) && isset($row['id'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['usertype'] = 'admin';
                    $_SESSION['login_time'] = time();
                    $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'];
                    $_SESSION['login_attempts'] = 0;
                    
                    session_regenerate_id(true);
                    
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    
                    header('Location: dashboard.php');
                    exit;
                }
            }
            
            $err = 'Invalid username or password';
            $_SESSION['login_attempts']++;
            $_SESSION['last_attempt'] = time();
            
            usleep(1000000 * min($_SESSION['login_attempts'], 3));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ChapterTwo</title>
    <link rel="stylesheet" href="../assets/css/admin-login.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { 
            background-image: url("../assets/images/home/longg.png") !important; 
            background-size: cover; 
            background-attachment: fixed;
            background-color: #f0f0f0;
        }
        .back { 
            position: absolute; 
            top: 20px; 
            left: 20px; 
            color: #fff; 
            text-decoration: none; 
            z-index: 10;
        }
        .err { 
            color: #ff6b6b; 
            text-align: center; 
            margin-bottom: 12px;
            padding: 10px;
            background: rgba(255, 107, 107, 0.1);
            border-radius: 5px;
            border-left: 4px solid #ff6b6b;
        }
        .success { 
            color: #28a745; 
            text-align: center; 
            margin-bottom: 12px;
        }
        .wrapper {
            position: relative;
        }
    </style>

<script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[type="password"]').forEach(function(input) {
                input.setAttribute('autocomplete', 'new-password');
            });
            
            document.querySelector('form').addEventListener('submit', function(e) {
                var submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Logging in...';
                }
            });
        });
    </script>
</head>
<body>
<div class="wrapper">
    <a href="../index.php" class="back"><i class='bx bx-arrow-back'></i> Site Home</a>
    <form method="POST" action="" autocomplete="off">
        <div class="input-box">
            <div class="header"><h1>Admin Login</h1></div>
            
            <?php if ($err): ?>
                <div class="err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            
            <div class="input-box">
                <input type="text" name="username" placeholder="Admin username" required 
                       autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                <i class='bx bx-user'></i>
            </div>
            
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required 
                       autocomplete="new-password">
                <i class='bx bx-lock-alt'></i>
            </div>
            
            <button type="submit" class="btn">Login</button>
            
            <?php if ($_SESSION['login_attempts'] > 0): ?>
                <p style="text-align:center;margin-top:16px;color:#ffc107;font-size:0.9em;">
                    <?php echo 'Attempts remaining: ' . (5 - $_SESSION['login_attempts']); ?>
                </p>
            <?php endif; ?>
            
            <p style="text-align:center;margin-top:16px;">
                <a href="../login.php" style="color:rgba(255,255,255,0.9);">Customer Login</a>
            </p>
        </div>
    </form>
</div>
</body>
</html>