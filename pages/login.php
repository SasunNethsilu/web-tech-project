<?php
require_once '../includes/auth.php';
require_once '../config/db.php';


if (isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}


$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, name, password_hash, role, is_banned FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();


    if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'Invalid email or password.';
    } elseif ($user['is_banned']) {
        $error = 'This account has been suspended.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];
        header('Location: /');
        exit;
    }
}

$page_title = 'Log In';
$extra_css  = 'auth.css';
require_once '../includes/header.php';
?>

<div class="auth-card">

    
    <div class="auth-header">
        <div class="icon-badge">
            <img src="/assets/images/school_logo.svg" class="school-logo" width="28px">
        </div>
        <h1>Welcome Back</h1>
        <p>Sign in to your account to continue buying and selling on campus.</p>
    </div>

    <?php if ($error){ ?>
        <div class="form-error"><?php echo htmlspecialchars($error) ?></div>
    <?php } ?>


    <form method="post" data-validate>

        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/mail.svg" width="20px">
                </span>
                <input type="email" id="email" name="email" data-label="Email"
                       placeholder="Enter your Email"
                       value="<?php echo htmlspecialchars($email) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/password.svg" width="20px">
                </span>
                <input type="password" id="password" name="password" data-label="Password"
                       placeholder="Enter your password" required>
                <button type="button" class="input-icon-right" data-toggle-password="password"
                        aria-label="Show or hide password">
                    <img src="/assets/images/visibility.svg" width="19px">
                </button>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-block">Sign In</button>
    </form>

    <p class="auth-footer">
        Don't have an account? <a href="/pages/register.php">Sign up</a>
    </p>
</div>

<?php require_once '../includes/footer.php'; ?>