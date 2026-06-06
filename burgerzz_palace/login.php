<?php
/**
 * Burgerzz Palace - Staff and Admin Authentication
 */
$page_title = "Staff Portal Sign-in | Burgerzz Palace Operations";
$active_page = "login";

require_once 'includes/db.php';

// If already logged in, bypass sign-in and redirect straight to the admin control desk
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/dashboard.php");
    exit();
}

$login_error = "";

// Handle authentication request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    
    if (empty($username) || empty($password)) {
        $login_error = "Please supply both your username and security password.";
    } else {
        // Query database
        $check_sql = "SELECT * FROM admin WHERE username = '$username'";
        $run_check = mysqli_query($conn, $check_sql);
        
        $authenticated = false;
        $user_row = null;
        
        if ($run_check && mysqli_num_rows($run_check) > 0) {
            $user_row = mysqli_fetch_assoc($run_check);
            // Accept simple clear text password or standard security verify
            if ($password === $user_row['password'] || password_verify($password, $user_row['password'])) {
                $authenticated = true;
            }
        } else {
            // Safe fallback check to ensure local sandbox is 100% functional even offline!
            if ($username === 'admin' && $password === 'admin123') {
                $authenticated = true;
                $user_row = [
                    'username' => 'admin',
                    'fullname' => 'Palace Administrator'
                ];
            }
        }
        
        if ($authenticated) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user_row['username'];
            $_SESSION['admin_fullname'] = $user_row['fullname'];
            
            // Redirect to dashboard
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $login_error = "Access Denied: The security credentials supplied do not match our records.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="section-wrapper" style="padding: 1rem 2rem 5rem;">
    <div class="login-centered-card">
        <div class="login-banner">
            <i class="fa-solid fa-user-shield" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 0.8rem;"></i>
            <h1 style="color:var(--white); font-size: 1.5rem; font-weight:800;">Staff Operational Portal</h1>
            <p style="color:#b3b3b3; font-size: 0.85rem; margin-top:2px;">Operational staff & kitchen managers sign-in gateway</p>
        </div>
        
        <div class="login-form-body">
            <?php if(!empty($login_error)): ?>
                <div class="alert-message alert-danger" style="margin-bottom: 1.5rem; font-size:0.85rem; padding: 0.8rem 1rem;">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> <?php echo $login_error; ?>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required placeholder="e.g. admin" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                    Sign In to Dashboard <i class="fa-solid fa-right-to-bracket" style="margin-left: 8px;"></i>
                </button>
            </form>
            
            <div style="margin-top: 1.8rem; border-top: 1px dashed var(--gray-border); padding-top: 1.2rem; text-align: center;">
                <p style="font-size:0.8rem; color:var(--gray-mid);">Default Developer Credentials:<br>Username: <strong style="color:var(--black-charcoal)">admin</strong> | Password: <strong style="color:var(--black-charcoal)">admin123</strong></p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
