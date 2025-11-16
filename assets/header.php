<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TheraPix Cinic</title>
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lora:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
       <link rel="icon" href="../Images/Zara-Logo.png">
    <style>
        :root {
            --heading-font: 'Playfair Display', serif;
            --text-font: 'Lora', serif;
            --background-color: #e5f8e5;
            --primary-color: #A8D5BA;
            --accent-color: #A7C7E7;
            --heading-color: #2C6E49;
            --text-color: #4A4A4A;
            --button-color: #6CA6C1;
            --button-hover: #4F91B8;
            --border-color: #DCEAE3;
            --text-white: #ffff;
        }

        body {
            font-family: var(--text-font);
            color: var(--text-color);
            background-color: var(--background-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--heading-font);
            color: var(--heading-color);
        }

        .auth-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(167, 199, 231, 0.25);
        }

        .btn-primary {
            background-color: var(--button-color);
            border-color: var(--button-color);
            font-family: var(--heading-font);
        }

        .btn-primary:hover {
            background-color: var(--button-hover);
            border-color: var(--button-hover);
        }

        .alert-success {
            background-color: var(--primary-color);
            color: var(--heading-color);
            border-color: var(--border-color);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .auth-toggle {
            color: var(--button-color);
            cursor: pointer;
            text-decoration: underline;
        }

        .auth-toggle:hover {
            color: var(--button-hover);
        }

        @media (max-width: 768px) {
            .auth-container {
                margin: 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <h2 class="text-center mb-4" id="form-title">Log In</h2>
            
            <div id="alert-container">
                <?php
                session_start();
                if (isset($_SESSION['message'])) {
                    echo '<div class="alert alert-'.$_SESSION['message_type'].' alert-dismissible fade show">';
                    echo $_SESSION['message'];
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    echo '</div>';
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                }
                ?>
            </div>
            
            <!-- Sign Up Form -->
            <!-- Same <head> as yours -->
<!-- ... (keep head content same) ... -->

<!-- In <body> replace your <form> section with this fixed version -->

<!-- Sign Up Form -->
<form id="signup-form" method="POST" action="process_signup.php" style="display: none;">
    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" required>
        <div class="invalid-feedback">Please enter a valid email address.</div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" minlength="8" required>
        <small class="text-muted">Minimum 8 characters</small>
    </div>

    <!-- <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select class="form-select" id="role" name="role" required>
            <option value="" selected disabled>Select your role</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div> -->

    <button type="submit" class="btn btn-primary w-100 mb-3">Sign Up</button>

    <p class="text-center">Already have an account? <span class="auth-toggle" onclick="toggleForms()">Log in</span></p>
</form>

<!-- Login Form -->
<form id="login-form" action="process_login.php" method="POST" style="display: block;">
    <div class="mb-3">
        <label for="login-email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="login-email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="login-password" class="form-label">Password</label>
        <input type="password" class="form-control" id="login-password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">Log In</button>

    <p class="text-center">Don't have an account? <span class="auth-toggle" onclick="toggleForms()">Sign up</span></p>
</form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle between forms
        function toggleForms() {
            const signupForm = document.getElementById('signup-form');
            const loginForm = document.getElementById('login-form');
            const formTitle = document.getElementById('form-title');
            
            if (signupForm.style.display === 'none') {
                signupForm.style.display = 'block';
                loginForm.style.display = 'none';
                formTitle.textContent = 'Sign Up';
            } else {
                signupForm.style.display = 'none';
                loginForm.style.display = 'block';
                formTitle.textContent = 'Log In';
            }
        }
        
        // Email validation
        document.getElementById('email')?.addEventListener('input', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.value)) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html>