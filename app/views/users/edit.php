<?php 
$pageTitle = 'Edit User';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Edit User</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($user['username'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="account_type">Account Type</label>
                    <select id="account_type" name="account_type" required>
                        <?php foreach ($accountTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type, ENT_QUOTES); ?>" <?php echo (($user['account_type'] ?? '') === $type ? 'selected' : ''); ?>>
                                <?php echo htmlspecialchars($type, ENT_QUOTES); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Update User</button>
                    <a href="index.php?controller=user&action=index" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
