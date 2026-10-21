<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}


$error = '';
$name  = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = preg_replace('/[\s\-]/', '', trim($_POST['phone'] ?? ''));   // "077 456-7890" -> "0774567890"
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (strlen($name) > 100 || strlen($email) > 150) {
        $error = 'Your name or email is too long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^0\d{9}$/', $phone)) {
        $error = 'Please enter a valid phone number, for example 0774567890.';
    } elseif (strlen($password) < 8 || !preg_match('/\d/', $password)) {
        $error = 'Your password must be at least 8 characters and include a number.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $email, $hash, $phone);
            $stmt->execute();

            header('Location: /pages/login.php');
            exit;
        }
    }
}

$page_title = 'Register';
$extra_css  = 'auth.css';
require_once '../includes/header.php';
?>

<div class="auth-card">

    <!-- Heading -->
    <div class="auth-header">
        <div class="icon-badge">
            <img src="/assets/images/school_logo.svg" class="school-logo" width="28px">
        </div>
        <h1>Join Campus Marketplace</h1>
        <p>Create an account to buy and sell safely on campus.</p>
    </div>

    <?php if ($error){ ?>
        <div class="form-error"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <!-- Form -->
    <form method="post" onsubmit="return validateRegister()">

        <!-- Full name -->
        <div class="form-group">
            <label for="name">Full Name</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/login_person.svg" width="20px">
                </span>
                <input type="text" id="name" name="name" data-label="Full name"
                       placeholder="e.g. Dilshan Madusanka"
                       value="<?php echo htmlspecialchars($name) ?>" required>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/mail.svg" width="20px">
                </span>
                <input type="email" id="email" name="email" data-label="Email"
                       placeholder="e.g. student@sjp.ac.lk"
                       value="<?php echo htmlspecialchars($email) ?>" required>
            </div>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/phone.svg" width="20px">
                </span>
                <input type="tel" id="phone" name="phone" data-label="Phone number"
                       placeholder="e.g. 077 456 7890"
                       value="<?php echo htmlspecialchars($phone) ?>" required>
            </div>
            <p class="sub-hint">Shown to logged-in buyers so they can call or WhatsApp you.</p>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/password.svg" width="20px">
                </span>
                <input type="password" id="password" name="password" data-label="Password"
                       placeholder="Create a password" required>
                <button type="button" class="input-icon-right" data-toggle-password="password"
                        aria-label="Show or hide password">
                    <img src="/assets/images/visibility.svg" width="19px">
                </button>
            </div>
            <p class="hint-text">At least 8 characters, including a number.</p>
        </div>

        <!-- Confirm password -->
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <img src="/assets/images/retype.svg" width="20px">
                </span>
                <input type="password" id="confirm_password" name="confirm_password" data-label="Confirm password"
                       placeholder="Re-enter your password" required>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-block">Create Account</button>
    </form>

    <p class="auth-footer">
        Already have an account? <a href="/pages/login.php">Log in</a>
    </p>
</div>

<?php require_once '../includes/footer.php'; ?>