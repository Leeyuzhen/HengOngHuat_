<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../includes/db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_portfolio'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    
 if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/home/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        $db_path = "assets/images/home/" . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $query = "UPDATE portfolio SET title='$title', link='$link', image_path='$db_path' WHERE id=$id";
        }
    } else {
        $query = "UPDATE portfolio SET title='$title', link='$link' WHERE id=$id";
    }
    
    mysqli_query($conn, $query);
    header("Location: edit_portfolio.php?status=success");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM portfolio ORDER BY id ASC");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portfolio | ChapterTwo Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .portfolio-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); 
            gap: 25px; 
            padding-top: 20px;
        }
        .portfolio-card { 
            background: var(--white); 
            border-radius: 15px; 
            padding: 20px; 
            box-shadow: var(--shadow); 
            border: 1px solid var(--border-color); 
        }
        .preview-img { 
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
            border-radius: 10px; 
            margin-bottom: 15px; 
            border: 1px solid var(--border-color); 
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { 
            display: block; 
            font-size: 0.9rem; 
            font-weight: 500;
            color: var(--text-dark); 
            margin-bottom: 8px; 
        }
        .form-control { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            font-size: 0.9rem;
        }
        .btn-update { 
            background: #8E2E3E; 
            color: white; 
            border: none; 
            padding: 12px; 
            border-radius: 8px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-update:hover { background: #6b222d; transform: translateY(-2px); }

    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header_admin.php'; ?>

    <header class="admin-header">
        <h1>Homepage Portfolio</h1>
        <p>Manage the 5 featured category images on your landing page.</p>
    </header>

    <?php if (isset($_GET['status'])): ?>
    <div class="admin-status-msg status-saved">
        Portfolio updated successfully.
    </div>
    <?php endif; ?>

    <section class="portfolio-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="portfolio-card">
            <img src="../<?php echo $row['image_path']; ?>" class="preview-img" alt="Current Image">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">                
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <div class="form-group">
                    <label>Display Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Target URL</label>
                    <input type="text" name="link" class="form-control" value="<?php echo htmlspecialchars($row['link']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Replace Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <button type="submit" name="update_portfolio" class="btn-update">Update</button>
            </form>
        </div>
        <?php endwhile; ?>
    </section>

    </main>
    </div>
</body>
</html>