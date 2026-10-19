<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Campus Marketplace</title>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="icon-badge">
                <i data-lucide="graduation-cap" size="28"></i>
            </div>
            <h1>Welcome Back</h1>
            <p>Sign in to your account to continue buying and selling on campus.</p>
        </div>

        <!-- Form -->
        <form action="login.php" method="POST">
            <!-- Email -->
            <div class="form-group">
                <label for="email">University Email</label>
                <div class="input-wrapper" style="margin-top: 6px;">
                    <span class="input-icon-left"><i data-lucide="mail" size="18"></i></span>
                    <input type="email" id="email" name="email" placeholder="e.g., student@eng.pdn.ac.lk" required>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper" style="margin-top: 6px;">
                    <span class="input-icon-left"><i data-lucide="lock" size="18"></i></span>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <span class="input-icon-right" onclick="togglePasswordVisibility('password')">
                        <i data-lucide="eye" id="eye-icon" size="18"></i>
                    </span>
                </div>
            </div>

            <!-- Options Row -->
            <div class="options-row">
                <label class="checkbox-container">
                    <input type="checkbox" name="remember">
                    <span class="custom-checkbox">
                        <i data-lucide="check" size="12"></i>
                    </span>
                    <span class="checkbox-label">Remember me</span>
                </label>
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <!-- Footer link to Registration -->
        <div class="footer-text">
            Don't have an account? <a href="register.html">Sign Up</a>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Toggle Password Visibility
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>