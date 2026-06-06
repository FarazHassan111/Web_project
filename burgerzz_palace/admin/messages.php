<?php
/**
 * Burgerzz Palace - Customer Messages Management
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Customer Messages";
$is_admin = true;

require_once '../includes/db.php';

$success_msg = "";
$error_msg = "";

/* Delete message */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $msg_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($msg_id > 0) {
        $delete_sql = "DELETE FROM contact_messages WHERE id = $msg_id";
        $delete_result = mysqli_query($conn, $delete_sql);

        if ($delete_result && mysqli_affected_rows($conn) > 0) {
            header("Location: messages.php?status=deleted");
            exit();
        } else {
            header("Location: messages.php?status=notfound");
            exit();
        }
    } else {
        header("Location: messages.php?status=error");
        exit();
    }
}

/* Status messages */
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'deleted') {
        $success_msg = "Contact message was successfully deleted.";
    } elseif ($_GET['status'] === 'notfound') {
        $error_msg = "Message was not found or already deleted.";
    } elseif ($_GET['status'] === 'error') {
        $error_msg = "Something went wrong. Please try again.";
    }
}

/* Fetch real database messages only */
$query = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="section-wrapper" style="padding-top: 3rem;">
    <div class="admin-heading-bar">
        <div>
            <h1 style="font-size: 2.2rem; display:flex; align-items:center; gap: 12px;">
                <i class="fa-solid fa-inbox" style="color:var(--primary-color);"></i>
                Customer Messages
            </h1>
            <p style="color:var(--gray-mid); margin-top:4px;">
                View and manage customer messages submitted from the contact page.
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
                    <th style="width: 80px;">ID</th>
                    <th style="width: 250px;">Customer</th>
                    <th>Message</th>
                    <th style="width: 160px; text-align:center;">Action</th>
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
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </div>

                                <div style="font-size:0.85rem; color:var(--primary-color); margin-top:4px;">
                                    <i class="fa-solid fa-envelope"></i>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </div>

                                <div style="font-size:0.75rem; color:#777; margin-top:4px;">
                                    <i class="fa-solid fa-calendar-day"></i>
                                    <?php echo htmlspecialchars($row['created_at']); ?>
                                </div>
                            </td>

                            <td>
                                <div style="font-weight:700; margin-bottom:8px; color:var(--black-charcoal);">
                                    Subject:
                                    "<?php echo !empty($row['subject']) ? htmlspecialchars($row['subject']) : 'No Subject'; ?>"
                                </div>

                                <div style="font-size:0.9rem; color:#444; line-height:1.5; background-color:var(--gray-light); padding:0.8rem; border-radius:6px; border:1px solid #e9e9e9;">
                                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                                </div>
                            </td>

                            <td style="text-align:center;">
                                <a href="messages.php?action=delete&id=<?php echo $row['id']; ?>"
                                   class="btn-action-delete"
                                   style="display:inline-block;"
                                   onclick="return confirm('Are you sure you want to delete this message?');">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:2rem; color:#777;">
                            No customer messages found.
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