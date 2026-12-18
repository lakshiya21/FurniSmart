<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin')
{
    header("Location: loginphp.php");
    exit();
}

/* Total Products */
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$product_data = mysqli_fetch_assoc($product_query);
$total_products = $product_data['total'];

/* Total Users */
$user_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'");
$user_data = mysqli_fetch_assoc($user_query);
$total_users = $user_data['total'];

/* Total Feedback */
$feedback_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM feedback");
$feedback_data = mysqli_fetch_assoc($feedback_query);
$total_feedback = $feedback_data['total'];

/* Total Contact Messages */
$contact_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact");
$contact_data = mysqli_fetch_assoc($contact_query);
$total_messages = $contact_data['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>FurniSmart Admin Dashboard</title>
    <link rel="stylesheet" href="admin1.css">
</head>
<body>
<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            Furni<span>Smart</span>
        </div>
        <nav>
            <a href="admindashboard.php" class="active">
                🏠 Dashboard
            </a>
            <a href="addproduct.php">
                🛋️ Products
            </a>
            <a href="adminviewusers.php">
                👥 Users
            </a>
            <a href="admin_feedback.php">
                ⭐ Feedback
            </a>
            <a href="admin_contact.php">
                📩 Contact Messages
            </a>
            <a href="adminlogout.php">
                🚪 Logout
            </a>
        </nav>
    </aside>
    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- TOP BAR -->
        <header class="topbar">
            <div>
                <h2>Hello, Admin 👋</h2>
                <p>Welcome back to FurniSmart Admin Panel</p>
            </div>
            <div class="admin-profile">
                <div class="admin-circle">
                    A
                </div>
                <div>
                    <strong>Admin</strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>
        <!-- STAT CARDS -->
        <section class="cards">
            <div class="card product-card">
                <div class="card-icon">
                    🛋️
                </div>
                <div>
                    <p>Total Products</p>
                    <h2><?php echo $total_products; ?></h2>
                </div>
            </div>
            <div class="card user-card">
                <div class="card-icon">
                    👥
                </div>
                <div>
                    <p>Total Users</p>
                    <h2><?php echo $total_users; ?></h2>
                </div>
            </div>
            <div class="card feedback-card">
                <div class="card-icon">
                    ⭐
                </div>
                <div>
                    <p>Feedback</p>
                    <h2><?php echo $total_feedback; ?></h2>
                </div>
            </div>
            <div class="card message-card">
                <div class="card-icon">
                    📩
                </div>
                <div>
                    <p>Messages</p>
                    <h2><?php echo $total_messages; ?></h2>
                </div>
            </div>
        </section>
        <!-- LOWER SECTION -->
        <section class="dashboard-grid">
            <!-- QUICK ACTIONS -->
            <div class="panel">
                <div class="panel-title">
                    <h3>Quick Actions</h3>
                </div>
                <div class="quick-actions">
                    <a href="adminaddproduct.php">
                        <span>➕</span>
                        <div>
                            <strong>Add Product</strong>
                            <small>Add new furniture</small>
                        </div>
                    </a>
                    <a href="viewproducts.php">
                        <span>🛋️</span>
                        <div>
                            <strong>View Products</strong>
                            <small>Manage furniture</small>
                        </div>
                    </a>
                    <a href="adminviewusers.php">
                        <span>👥</span>
                        <div>
                            <strong>View Users</strong>
                            <small>Manage registered users</small>
                        </div>
                    </a>
                    <a href="admin_contact.php">
                        <span>📩</span>
                        <div>
                            <strong>Contact Messages</strong>
                            <small>View user messages</small>
                        </div>
                    </a>
                </div>
            </div>
            <!-- ADMIN INFO -->
            <div class="panel admin-info">
                <h3>Admin Panel</h3>
                <div class="welcome-box">
                    <div class="big-icon">
                        🏠
                    </div>
                    <h2>FurniSmart</h2>
                    <p>
                        Smart Furniture Recommendation Platform
                    </p>
                    <a href="adminaddproduct.php" class="add-btn">
                        + Add New Product
                    </a>
                </div>
            </div>
        </section>
        <section class="panel activity">
            <div class="panel-title">
                <h3>Admin Activities</h3>
            </div>
            <div class="activity-list">
                <div>
                    <span>🛋️</span>
                    <p>Manage furniture products</p>
                </div>
                <div>
                    <span>👥</span>
                    <p>View registered users</p>
                </div>
                <div>
                    <span>⭐</span>
                    <p>Review customer feedback</p>
                </div>
                <div>
                    <span>📩</span>
                    <p>Check contact messages</p>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>