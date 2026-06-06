<?php
/**
 * Burgerzz Palace - Manage Orders
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Manage Orders";
$is_admin = true;

require_once '../includes/db.php';

$success_msg = "";
$error_msg = "";

$allowed_statuses = ['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'];

/* Delete Order */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($order_id > 0) {
        $delete_sql = "DELETE FROM orders WHERE id = $order_id";
        $delete_result = mysqli_query($conn, $delete_sql);

        if ($delete_result && mysqli_affected_rows($conn) > 0) {
            header("Location: manage_orders.php?status=deleted");
            exit();
        } else {
            header("Location: manage_orders.php?status=notfound");
            exit();
        }
    } else {
        header("Location: manage_orders.php?status=error");
        exit();
    }
}

/* Update Order Status */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $new_status = isset($_POST['order_status']) ? trim($_POST['order_status']) : '';

    if ($order_id > 0 && in_array($new_status, $allowed_statuses)) {
        $safe_status = mysqli_real_escape_string($conn, $new_status);

        $update_sql = "UPDATE orders SET order_status = '$safe_status' WHERE id = $order_id";
        $update_result = mysqli_query($conn, $update_sql);

        if ($update_result && mysqli_affected_rows($conn) >= 0) {
            header("Location: manage_orders.php?status=updated");
            exit();
        } else {
            header("Location: manage_orders.php?status=error");
            exit();
        }
    } else {
        header("Location: manage_orders.php?status=error");
        exit();
    }
}

/* Status Messages */
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'deleted') {
        $success_msg = "Order was successfully deleted.";
    } elseif ($_GET['status'] === 'updated') {
        $success_msg = "Order status was successfully updated.";
    } elseif ($_GET['status'] === 'notfound') {
        $error_msg = "Order was not found or already deleted.";
    } elseif ($_GET['status'] === 'error') {
        $error_msg = "Something went wrong. Please try again.";
    }
}

/* Fetch real database orders only */
$query = "SELECT orders.*, food_items.name AS food_name
          FROM orders
          LEFT JOIN food_items ON orders.food_id = food_items.id
          ORDER BY orders.id DESC";

$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="section-wrapper" style="padding-top: 3rem;">
    <div class="admin-heading-bar">
        <div>
            <h1 style="font-size: 2.2rem; display:flex; align-items:center; gap: 12px;">
                <i class="fa-solid fa-receipt" style="color:var(--primary-color);"></i>
                Manage Orders
            </h1>
            <p style="color:var(--gray-mid); margin-top:4px;">
                View, update, and delete customer food orders.
            </p>
        </div>
    </div>

    <?php if (!empty($success_msg)): ?>
        <div class="alert-message alert-success">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i>
            <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_msg)): ?>
        <div class="alert-message alert-danger">
            <i class="fa-solid fa-circle-xmark" style="margin-right: 8px;"></i>
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Order Details</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <strong>#<?php echo $row['id']; ?></strong>
                            </td>

                            <td>
                                <div style="font-weight:700; color:var(--black-charcoal);">
                                    <?php echo htmlspecialchars($row['customer_name']); ?>
                                </div>

                                <div style="font-size:0.85rem; color:var(--primary-color); margin-top:4px;">
                                    <i class="fa-solid fa-phone"></i>
                                    <?php echo htmlspecialchars($row['phone']); ?>
                                </div>

                                <?php if (!empty($row['email'])): ?>
                                    <div style="font-size:0.8rem; color:#777; margin-top:4px;">
                                        <i class="fa-solid fa-envelope"></i>
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </div>
                                <?php endif; ?>

                                <div style="font-size:0.8rem; color:#555; margin-top:6px;">
                                    <strong>Address:</strong>
                                    <?php echo htmlspecialchars($row['address']); ?>
                                </div>
                            </td>

                            <td>
                                <div style="font-weight:700; color:var(--black-charcoal);">
                                    <?php echo !empty($row['food_name']) ? htmlspecialchars($row['food_name']) : 'Deleted Food Item'; ?>
                                </div>

                                <div style="font-size:0.85rem; color:#555; margin-top:5px;">
                                    Quantity: <?php echo intval($row['quantity']); ?>
                                </div>
                            </td>

                            <td>
                                <strong style="color:var(--primary-color);">
                                    Rs. <?php echo number_format($row['total_price'], 0); ?>
                                </strong>
                            </td>

                            <td>
                                <form method="POST" action="manage_orders.php" style="display:flex; gap:8px; align-items:center;">
                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

                                    <select name="order_status" class="form-control" style="min-width:130px; padding:8px;">
                                        <?php foreach ($allowed_statuses as $status): ?>
                                            <option value="<?php echo $status; ?>" <?php echo ($row['order_status'] === $status) ? 'selected' : ''; ?>>
                                                <?php echo $status; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" name="update_status" class="btn-primary" style="padding:8px 12px; font-size:0.8rem;">
                                        Update
                                    </button>
                                </form>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['created_at']); ?>
                            </td>

                            <td style="text-align:center;">
                                <a href="manage_orders.php?action=delete&id=<?php echo $row['id']; ?>"
                                   class="btn-action-delete"
                                   style="display:inline-block;"
                                   onclick="return confirm('Are you sure you want to delete this order?');">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:2rem; color:#777;">
                            No orders found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top:2rem;">
        <a href="dashboard.php" class="nav-link" style="color:var(--primary-color); font-weight:600;">
            <i class="fa-solid fa-chevron-left" style="margin-right:6px;"></i>
            Return to Staff Dashboard
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>