<?php 
$pageTitle = 'Change Password';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Change Password</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Change Password</button>
                    <a href="index.php" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
