<?php
// Include database and functions
require_once '../includes/config/database.php';
require_once '../includes/functions/functions.php';
start_session_if_not_started();

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header("Location: ../login.php");
    exit;
}

// Get counts for dashboard
$sql_products = "SELECT COUNT(*) as count FROM products";
$result_products = $conn->query($sql_products);
$product_count = $result_products->fetch_assoc()['count'];

$sql_orders = "SELECT COUNT(*) as count FROM orders";
$result_orders = $conn->query($sql_orders);
$order_count = $result_orders->fetch_assoc()['count'];

$sql_users = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
$result_users = $conn->query($sql_users);
$user_count = $result_users->fetch_assoc()['count'];

$sql_categories = "SELECT COUNT(*) as count FROM categories";
$result_categories = $conn->query($sql_categories);
$category_count = $result_categories->fetch_assoc()['count'];

// Get recent orders
$sql_recent_orders = "SELECT o.*, u.username, u.email FROM orders o 
                      JOIN users u ON o.user_id = u.id 
                      ORDER BY o.created_at DESC 
                      LIMIT 5";
$result_recent_orders = $conn->query($sql_recent_orders);
$recent_orders = [];

if ($result_recent_orders->num_rows > 0) {
    while ($row = $result_recent_orders->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// Get sales data for chart
$sql_sales = "SELECT DATE(created_at) as date, SUM(total_amount) as total 
              FROM orders 
              WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) 
              GROUP BY DATE(created_at) 
              ORDER BY date";
$result_sales = $conn->query($sql_sales);
$sales_data = [];

if ($result_sales->num_rows > 0) {
    while ($row = $result_sales->fetch_assoc()) {
        $sales_data[] = $row;
    }
}

// Convert sales data to JSON for chart
$sales_dates = [];
$sales_amounts = [];

foreach ($sales_data as $data) {
    $sales_dates[] = date('M j', strtotime($data['date']));
    $sales_amounts[] = $data['total'];
}

$sales_dates_json = json_encode($sales_dates);
$sales_amounts_json = json_encode($sales_amounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - C.Tech</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar p-0">
                <div class="d-flex flex-column flex-shrink-0 p-3 text-white" style="min-height: 100vh;">
                    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-4">C.Tech Admin</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link active" aria-current="page">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="products.php" class="nav-link text-white">
                                <i class="fas fa-box me-2"></i> Products
                            </a>
                        </li>
                        <li>
                            <a href="categories.php" class="nav-link text-white">
                                <i class="fas fa-tags me-2"></i> Categories
                            </a>
                        </li>
                        <li>
                            <a href="orders.php" class="nav-link text-white">
                                <i class="fas fa-shopping-cart me-2"></i> Orders
                            </a>
                        </li>
                        <li>
                            <a href="users.php" class="nav-link text-white">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <li>
                            <a href="settings.php" class="nav-link text-white">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://github.com/C-Tech-22.png" alt="Admin" width="32" height="32" class="rounded-circle me-2">
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="../account.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Main content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="../admin/index.php" class="btn btn-sm btn-outline-secondary">View Site</a>
                        </div>
                    </div>
                </div>
                
                <!-- Stats cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-orangered h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Total Products</h6>
                                        <h2 class="mb-0"><?php echo $product_count; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-box fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="products.php" class="text-white text-decoration-none">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-darkblue h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Total Orders</h6>
                                        <h2 class="mb-0"><?php echo $order_count; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="orders.php" class="text-white text-decoration-none">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-green h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Total Users</h6>
                                        <h2 class="mb-0"><?php echo $user_count; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-users fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="users.php" class="text-white text-decoration-none">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card text-white bg-secondary h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Categories</h6>
                                        <h2 class="mb-0"><?php echo $category_count; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-tags fa-3x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a href="categories.php" class="text-white text-decoration-none">View Details</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Sales Overview (Last 30 Days)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Order Status</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="orderStatusChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent orders -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_orders)): ?>
                            <p class="text-muted">No orders found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_orders as $order): ?>
                                            <tr>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <td><?php echo $order['username']; ?></td>
                                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                                <td>₦<?php echo number_format($order['total_amount'], 2); ?></td>
                                                <td>
                                                    <?php
                                                    switch ($order['status']) {
                                                        case 'pending':
                                                            echo '<span class="badge bg-warning">Pending</span>';
                                                            break;
                                                        case 'processing':
                                                            echo '<span class="badge bg-info">Processing</span>';
                                                            break;
                                                        case 'completed':
                                                            echo '<span class="badge bg-success">Completed</span>';
                                                            break;
                                                        case 'cancelled':
                                                            echo '<span class="badge bg-danger">Cancelled</span>';
                                                            break;
                                                        default:
                                                            echo '<span class="badge bg-secondary">Unknown</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-end mt-3">
                                <a href="orders.php" class="btn btn-orangered">View All Orders</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js initialization -->
    <script>
        // Sales chart
        var salesCtx = document.getElementById('salesChart').getContext('2d');
        var salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: <?php echo $sales_dates_json; ?>,
                datasets: [{
                    label: 'Sales (₦)',
                    data: <?php echo $sales_amounts_json; ?>,
                    backgroundColor: 'rgba(255, 69, 0, 0.2)',
                    borderColor: 'rgba(255, 69, 0, 1)',
                    borderWidth: 2,
                    tension: 0.1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₦' + value;
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₦' + context.parsed.y;
                            }
                        }
                    }
                }
            }
        });
        
        // Order status chart
        var statusCtx = document.getElementById('orderStatusChart').getContext('2d');
        
        // Get order status counts
        <?php
        $sql_status = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
        $result_status = $conn->query($sql_status);
        $status_data = [];
        $status_labels = [];
        $status_colors = [];
        
        if ($result_status->num_rows > 0) {
            while ($row = $result_status->fetch_assoc()) {
                $status_labels[] = ucfirst($row['status']);
                $status_data[] = $row['count'];
                
                // Set colors based on status
                switch ($row['status']) {
                    case 'pending':
                        $status_colors[] = '#ffc107'; // warning
                        break;
                    case 'processing':
                        $status_colors[] = '#0dcaf0'; // info
                        break;
                    case 'completed':
                        $status_colors[] = '#198754'; // success
                        break;
                    case 'cancelled':
                        $status_colors[] = '#dc3545'; // danger
                        break;
                    default:
                        $status_colors[] = '#6c757d'; // secondary
                }
            }
        }
        ?>
        
        var orderStatusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($status_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($status_data); ?>,
                    backgroundColor: <?php echo json_encode($status_colors); ?>,
                    hoverOffset: 4
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>