<?php
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Create Account</h1>
    <p>Register with your college email to report items and submit claims.</p>
</div>

<div class="form-card narrow">
    <form action="" method="post" data-demo-form>
        <div class="form-group">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" placeholder="Your full name" autocomplete="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@college.edu.np" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" minlength="8" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" autocomplete="new-password" minlength="8" required>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Register</button>
            <a class="small" href="login.php">Already have an account?</a>
        </div>
        <p class="form-message" role="status"></p>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
