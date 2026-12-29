<?php
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>Login</h1>
    <p>Sign in to manage your reports and claims.</p>
</div>

<div class="form-card narrow">
    <form action="" method="post" data-demo-form>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@college.edu.np" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Login</button>
            <a class="small" href="register.php">Need an account?</a>
        </div>
        <p class="form-message" role="status"></p>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
