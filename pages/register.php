<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Campus Marketplace</title>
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
            <h1>Join Campus Marketplace</h1>
            <p>Create an account with your official university email to buy and sell safely on campus.</p>
        </div>

        <!-- Form -->
        <form action="register.php" method="POST">
            <!-- Full Name -->
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <div class="input-wrapper" style="margin-top: 6px;">
                    <span class="input-icon-left"><i data-lucide="user" size="18"></i></span>
                    <input type="text" id="fullname" name="fullname" placeholder="e.g., Dilshan Madusanka" required>
                </div>
            </div>

            <!-- University Email -->
            <div class="form-group">
                <div class="label-row">
                    <label for="email">University Email</label>
                    <span class="badge-verified"><i data-lucide="shield-check" size="14"></i> Verified Domain</span>
                </div>
                <div class="input-wrapper valid">
                    <span class="input-icon-left"><i data-lucide="mail" size="18"></i></span>
                    <input type="email" id="email" name="email" value="d.madusanka@eng.pdn.ac.lk" required>
                    <span class="input-icon-right"><i data-lucide="check-circle-2" size="18"></i></span>
                </div>
                <div class="hint-text">
                    <i data-lucide="check" size="14"></i> Must end in .ac.lk or recognized university domain
                </div>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="phone-group" style="margin-top: 6px;">
                    <div class="phone-prefix">+94</div>
                    <div class="input-wrapper" style="flex: 1;">
                        <input type="tel" id="phone" name="phone" placeholder="e.g., 077 456 7890">
                    </div>
                </div>
                <div class="sub-hint">
                    <i data-lucide="phone" size="14"></i> Displayed to buyers so they can call or WhatsApp you directly.
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper" style="margin-top: 6px;">
                    <span class="input-icon-left"><i data-lucide="lock" size="18"></i></span>
                    <input type="password" id="password" name="password" value="............" required>
                    <span class="input-icon-right" onclick="togglePasswordVisibility('password', this)">
                        <i data-lucide="eye" size="18" style="color: #64748b;"></i>
                    </span>
                </div>
                <div class="rules-row">
                    <div class="rule-item"><i data-lucide="check-circle-2" size="14"></i> Minimum 8 characters</div>
                    <div class="rule-item"><i data-lucide="check-circle-2" size="14"></i> At least 1 number</div>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <div class="input-wrapper valid" style="margin-top: 6px;">
                    <span class="input-icon-left"><i data-lucide="rotate-ccw" size="18"></i></span>
                    <input type="password" id="confirm_password" name="confirm_password" value="............" required>
                    <span class="input-icon-right"><i data-lucide="check-circle-2" size="18"></i></span>
                </div>
                <div class="hint-text">
                    <i data-lucide="check" size="14"></i> Passwords match
                </div>
            </div>

            <!-- Terms Checkbox -->
            <label class="checkbox-container">
                <input type="checkbox" name="terms" checked required>
                <span class="custom-checkbox">
                    <i data-lucide="check" size="14"></i>
                </span>
                <span class="checkbox-label">
                    I agree to the <a href="#">Campus Safety Guidelines</a> and <a href="#">Student Honor Code</a> for in-person transactions.
                </span>
            </label>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Create Account</button>
        </form>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Password visibility toggle logic
        function togglePasswordVisibility(inputId, iconEl) {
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