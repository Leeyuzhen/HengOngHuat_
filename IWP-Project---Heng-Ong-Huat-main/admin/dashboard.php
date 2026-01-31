<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

$total_orders = 0;
$pending = 0;
$recent = [];
$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
if ($r) { $row = mysqli_fetch_assoc($r); $total_orders = (int)$row['c']; }
$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='Pending'");
if ($r) { $pending = (int)mysqli_fetch_assoc($r)['c']; }
$r = mysqli_query($conn, "SELECT o.id, o.full_name, o.email, o.status, o.created_at FROM orders o ORDER BY o.created_at DESC LIMIT 8");
if ($r) { while ($row = mysqli_fetch_assoc($r)) $recent[] = $row; }

$r = mysqli_query($conn, "SELECT 
    o.id, 
    o.full_name, 
    o.total, 
    o.status, 
    o.created_at, 
    p.title as package_name 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    LEFT JOIN packages p ON oi.package_id = p.id 
    ORDER BY o.created_at DESC 
    LIMIT 8");

$recent = []; 
if ($r) { 
    while ($row = mysqli_fetch_assoc($r)) {
        $recent[] = $row; 
    }
}

$completion = $total_orders > 0 ? round((($total_orders - $pending) / $total_orders) * 100) : 0;

$total_revenue = 0;
$rev_query = mysqli_query($conn, "SELECT SUM(total) as rev FROM orders WHERE status != 'Cancelled'");
if ($rev_query) { $total_revenue = (float)mysqli_fetch_assoc($rev_query)['rev']; }

//Total Cust
$user_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM login WHERE usertype = 'user'");
$total_login = 0;
if ($user_query) {
    $row = mysqli_fetch_assoc($user_query);
    $total_login = (int)$row['c'];
}

//Total Revenue
$rev_query = mysqli_query($conn, "SELECT SUM(total) as rev FROM orders WHERE status != 'Cancelled'");
$total_revenue = 0;
if ($rev_query) {
    $row = mysqli_fetch_assoc($rev_query);
    $total_revenue = (float)($row['rev'] ?? 0);
}

//Best Sales Chart
$pie_labels = [];
$pie_counts = [];

$pie_sql = "SELECT p.title, COUNT(oi.id) as count 
            FROM order_items oi 
            INNER JOIN packages p ON oi.package_id = p.id 
            GROUP BY p.title 
            ORDER BY count DESC 
            LIMIT 5";

$pie_query = mysqli_query($conn, $pie_sql);

if ($pie_query && mysqli_num_rows($pie_query) > 0) {
    while($row = mysqli_fetch_assoc($pie_query)) {
        $pie_labels[] = $row['title']; 
        $pie_counts[] = (int)$row['count'];
    }
} else {
    $pie_labels = ["No Data"];
    $pie_counts = [1];
}

//Timeline
$recent_activity_sql = "
    (SELECT 
        'user' as type, 
        username as user, 
        created_at, 
        'Created an account' as detail, 
        0 as value 
     FROM login)
    UNION 
    (SELECT 
        'order' as type, 
        full_name as user, 
        created_at, 
        CONCAT('Ordered: ', (SELECT p.title FROM order_items oi JOIN packages p ON oi.package_id = p.id WHERE oi.order_id = o.id LIMIT 1)) as detail, 
        total as value 
     FROM orders o)
    ORDER BY created_at DESC 
    LIMIT 10";

$r = mysqli_query($conn, $recent_activity_sql);
$activities = [];
if ($r) { 
    while ($row = mysqli_fetch_assoc($r)) {
        $activities[] = $row;
    } 
}

//add item
$categoriesData = [];
$cat_res = mysqli_query($conn, "SELECT * FROM categories");
if ($cat_res) {
    while($row = mysqli_fetch_assoc($cat_res)) {
        $categoriesData[$row['id']] = [
            'name' => $row['name'],
        ]; 
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ChapterTwo</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Bonheur+Royale&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .wedding-item { display: flex; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f1f1; }
    .date-badge { background: #8E2E3E; color: white; padding: 5px 10px; border-radius: 8px; text-align: center; margin-right: 12px; min-width: 45px; }
    .date-badge strong { display: block; font-size: 1.1rem; }
    .date-badge small { display: block; font-size: 0.7rem; text-transform: uppercase; }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; margin-left: auto; }
        #productModal {
            display: none; 
            position: fixed; 
            z-index: 9999; 
            left: 0; top: 0; 
            width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.5); 
            overflow-y: auto;
        }
        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 2; }
        .form-grid label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; }
        .form-grid input, .form-grid select, .form-grid textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;
        }
        .form-actions { margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end; }
        .button-details { background: #8E2E3E; color: white; }
        .btn-cancel-modal { background: #eee; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
</style>
</head>

<body>

<!--Header-->
<?php include __DIR__ . '/../includes/header_admin.php'; ?>
<div class="mobile-header">
    <button id="toggleSidebar" class="menu-btn"><i class="fas fa-bars"></i></button>
</div>
<header class="admin-header">
    <h1>Dashboard Overview</h1>
    <div class="admin-profile">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <i class='bx bx-user' style="font-size:24px;"></i>
    </div>

    
</header>

<!--Card-->
<section class="stats-grid" 
        style="display:flex; gap:30px; align-items:stretch;">

    <!-- Pending Orders -->
    <div class="stat-card" style="flex:1;">
        <div class="stat-icon-wrapper bg-orange">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <p>Pending Orders</p>
            <h3><?php echo $pending; ?></h3>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="stat-card" style="flex:1;">
        <div class="stat-icon-wrapper bg-blue">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <p>Total Customers</p>
            <h3><?php echo $total_login; ?></h3>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="stat-card" style="flex:1;">
        <div class="stat-icon-wrapper bg-green">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-info">
            <h3>RM <?php echo number_format($total_revenue, 2); ?></h3>
            <p>Total Revenue</p>
            <span class="stat-trend trend-up">
                +15% this month
            </span>
        </div>
    </div>
    
    <!-- Quick Add -->
    <div class="stat-card"
         style="
            cursor:pointer;
            border:2px dashed #8E2E3E;
            flex:1;
            display:flex;
            align-items:center;
            gap:20px;
         "
         onclick="openModal()">

        <i class="fas fa-plus-circle fa-2x"
           style="color:#8E2E3E;"></i>

        <div class="stat-info">
            <h3 style="font-size:1.1rem; color:#8E2E3E;">Quick Add</h3>
            <p>New Package</p>
        </div>
    </div>
</section>

<!--Best Sales Chart-->
<div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 30px;">
    
    <section class="visual-overview-box" style="flex: 1; margin-bottom: 0;">
        <h2 style="font-size: 1.1rem; margin-bottom: 15px;"> Best Selling Packages</h2>
        <div style="height: 300px;">
            <canvas id="bestSalesPie"></canvas>
        </div>
    </section>


<!--Time Line-->
<section class="visual-overview-box" style="flex: 1; margin-bottom: 0; position: sticky; top: 20px; max-height: 400px; overflow-y: auto;">
    <div class="visual-overview-box" style="flex: 1; background: #fff; padding: 20px; border-radius: 12px; box-shadow: var(--shadow);">
    <h3 style="margin-bottom: 20px; font-size: 1.1rem;">Recent Activities</h3>
    
    <div class="timeline" style="border-left: 2px solid #eee; padding-left: 20px; margin-left: 10px;">
        <?php foreach ($activities as $act): 
            $icon = 'fa-shopping-bag'; $color = '#8E2E3E'; $label = 'Ordered';
            if($act['type'] == 'user') { $icon = 'fa-user-plus'; $color = '#28a745'; $label = 'New Member'; }
            if($act['type'] == 'payment') { $icon = 'fa-check-circle'; $color = '#007bff'; $label = 'Payment'; }
        ?>
        <div class="timeline-item" style="margin-bottom: 20px; position: relative;">
            <div style="position: absolute; left: -29px; top: 2px; width: 20px; height: 20px; background: white; border: 2px solid <?php echo $color; ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 2;">
                <i class="fas <?php echo $icon; ?>" style="font-size: 0.6rem; color: <?php echo $color; ?>;"></i>
            </div>
            
            <div class="timeline-content">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($act['user']); ?></strong>
                        <span style="font-size: 0.75rem; color: #999; margin-left: 8px;">
                            <?php echo date('H:i', strtotime($act['created_at'])); ?>
                        </span>
                    </div>
                    <?php if($act['value'] > 0): ?>
                        <span style="font-weight: bold; color: #444; font-size: 0.85rem;">+RM <?php echo number_format($act['value'], 2); ?></span>
                    <?php endif; ?>
                </div>
                
                <p style="font-size: 0.8rem; color: #666; margin: 2px 0;">
                    <span style="color: <?php echo $color; ?>; font-weight: 600;"><?php echo $label; ?>:</span> 
                    <?php echo htmlspecialchars($act['detail']); ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
    </section>
</div>

<!--Performance-->
<section class="visual-overview-box" style="margin-bottom:30px;">
    <h3 style="color:var(--text-dark);">Performance</h3>
    <p style="font-size:0.9rem;color:#888;">Booking completion</p>
    <div class="progress-bar-container">
        <div class="progress-fill" style="width:<?php echo $completion; ?>%;"></div>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:0.85rem;font-weight:600;">
        <span>Goal: <?php echo $completion; ?>%</span>
        <span>Total: <?php echo $total_orders; ?> orders</span>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!--Graph-->
<section class="chart-container" style="background:white; padding:20px; border-radius:15px; margin-bottom:30px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Sales Trend analysis</h2>
        <div class="filter-box">
            <label>Start Date: </label>
            <input type="date" id="startDate" value="<?php echo date('Y-m-d', strtotime('-6 days')); ?>" 
                   style="padding:8px; border-radius:5px; border:1px solid #ddd;">
        </div>
    </div>
    <canvas id="salesChart" height="100"></canvas>
</section>

<!--Recent Bookings-->
<section class="table-container">
    <div class="table-header">
        <h2>Recent Bookings</h2>
        <a href="manage_bookings.php" class="btn-view">View All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th> <th>Customer</th>
                <th>Package</th> <th>Amount</th> <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($recent)): ?>
                <tr><td colspan="7" style="text-align:center;">No bookings yet.</td></tr>
            <?php else: ?>
                <?php foreach ($recent as $o): ?>
                <tr>
                    <td style="font-weight: bold; color: #8E2E3E;">#<?php echo $o['id']; ?></td>
                    
                    <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                    
                    <td style="font-size: 0.85rem; color: #666;">
                        <?php echo htmlspecialchars($o['package_name'] ?? 'Custom Service'); ?>
                    </td>
                    
                    <td style="font-weight: 600;">RM <?php echo number_format($o['total'], 2); ?></td>
                    
                    <td>
                        <span class="status-tag <?php echo $o['status']==='Completed'?'status-completed':'status-pending'; ?>">
                            <?php echo htmlspecialchars($o['status']); ?>
                        </span>
                    </td>
                    
                    <td><?php echo date('Y-m-d', strtotime($o['created_at'])); ?></td>
                    
                    <td>
                        <a href="manage_bookings.php?view=<?php echo (int)$o['id']; ?>">
                            <i class="fas fa-external-link-alt" style="color:var(--accent);"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<!--Add product-->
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


</div>
</div>

</main></div>

</body>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

//Sidebar
document.getElementById('toggleSidebar').addEventListener('click', function(e) {
    e.stopPropagation();
    document.querySelector('.sidebar').classList.toggle('active');
    console.log("Sidebar toggled"); 
});

document.querySelector('.main-content').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.remove('active');
});

// Graph
const ctx = document.getElementById('salesChart').getContext('2d');
let salesChart;

function initChart(labels, data) {
    if (salesChart) {
        salesChart.destroy();
    }
    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Sales (RM)',
                data: data,
                borderColor: '#8E2E3E',
                backgroundColor: 'rgba(142, 46, 62, 0.1)',
                fill: true,
                tension: 0.3
            }]
        }
    });
}

function updateChartData(dateValue) {
    fetch(`sales_graph.php?start=${dateValue}`) 
        .then(response => response.json())
        .then(data => {
            initChart(data.labels, data.amounts);
        })
        .catch(error => console.error('Error:', error));
}

document.getElementById('startDate').addEventListener('change', function() {
    updateChartData(this.value);
});

updateChartData(document.getElementById('startDate').value);

//Best Sales Pie Chart
const pieCtx = document.getElementById('bestSalesPie').getContext('2d');

const labels = <?php echo json_encode($pie_labels); ?>;
const data = <?php echo json_encode($pie_counts); ?>;

if (labels.length > 0) {
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: ['#8E2E3E', '#ead1cd', '#ffc107', '#28a745', '#423529'],
                borderWidth: 2,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                }
            }
        }
    });
}
function openModal() {
    document.getElementById('fId').value = '';
    document.getElementById('modalTitle').innerText = 'New Package';
    document.getElementById('productModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('productModal').style.display = 'none';
}

window.onclick = function(event) {
    let modal = document.getElementById('productModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>
</html>
