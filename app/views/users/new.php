<?php 
$pageTitle = 'Add User';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Add New User</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($formData['username'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="account_type">Account Type</label>
                    <select id="account_type" name="account_type" required>
                        <option value="">-- Select Account Type --</option>
                        <?php foreach ($accountTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type, ENT_QUOTES); ?>" <?php echo (($formData['account_type'] ?? '') === $type ? 'selected' : ''); ?>>
                                <?php echo htmlspecialchars($type, ENT_QUOTES); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Create User</button>
                    <a href="index.php?controller=user&action=index" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
