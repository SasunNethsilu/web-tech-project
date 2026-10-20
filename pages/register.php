<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

// Already logged in? Nothing to do here.
if (isset($_SESSION['user_id'])) {
    header('Location: /');
    exit;
}

// ---------- LOGIC ----------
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
        // Is this email already registered?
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
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/>
                <path d="M22 10v6"/>
                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>
            </svg>
        </div>
        <h1>Join Campus Marketplace</h1>
        <p>Create an account to buy and sell safely on campus.</p>
    </div>

    <?php if ($error): ?>
        <div class="form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form -->
    <form method="post" data-validate>

        <!-- Full name -->
        <div class="form-group">
            <label for="name">Full Name</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <input type="text" id="name" name="name" data-label="Full name"
                       placeholder="e.g. Dilshan Madusanka"
                       value="<?= htmlspecialchars($name) ?>" required>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </span>
                <input type="email" id="email" name="email" data-label="Email"
                       placeholder="e.g. student@sjp.ac.lk"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                </span>
                <input type="tel" id="phone" name="phone" data-label="Phone number"
                       placeholder="e.g. 077 456 7890"
                       value="<?= htmlspecialchars($phone) ?>" required>
            </div>
            <p class="sub-hint">Shown to logged-in buyers so they can call or WhatsApp you.</p>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </span>
                <input type="password" id="password" name="password" data-label="Password"
                       placeholder="Create a password" required>
                <button type="button" class="input-icon-right" data-toggle-password="password"
                        aria-label="Show or hide password">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            <p class="hint-text">At least 8 characters, including a number.</p>
        </div>

        <!-- Confirm password -->
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="input-wrapper">
                <span class="input-icon-left">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>
                    </svg>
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