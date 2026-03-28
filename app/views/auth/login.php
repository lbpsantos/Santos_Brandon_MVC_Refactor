<?php 
$pageTitle = 'Login';
require __DIR__ . '/../layouts/header.php'; 
?>

    <div class="container" style="max-width: 420px; margin-top: 60px;">
        <div class="main-content">
            <h2 style="text-align: center; margin-top: 0;">Login</h2>
            <p style="text-align: center; color: #666; margin-bottom: 20px;">Please log in to continue</p>

            <?php if ($flash): ?>
                <div class="alert <?php echo htmlspecialchars($flash['type'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($flash['message'], ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($usernameValue, ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Login</button>
            </form>

            <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
                Demo credentials: <br>
                username: <strong>admin</strong> <br>
                password: <strong>admin123</strong>
            </p>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
