<?php 
$pageTitle = 'Home';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container">
        <div class="main-content">
            <h2>Welcome, <?php echo htmlspecialchars($user['username'] ?? 'User', ENT_QUOTES); ?>!</h2>

            <?php if ($flash): ?>
                <div class="alert <?php echo htmlspecialchars($flash['type'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($flash['message'], ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <div class="user-info">
                <strong>Account Type:</strong> <?php echo htmlspecialchars($user['account_type'] ?? '', ENT_QUOTES); ?>
            </div>

            <h3>Quick Links</h3>
            <ul style="list-style: none; padding: 0; font-size: 16px;">
                <li style="padding: 8px 0;"><a href="index.php?controller=subject&action=index" style="color: #667eea; text-decoration: none;">View Subjects</a></li>
                <li style="padding: 8px 0;"><a href="index.php?controller=program&action=index" style="color: #667eea; text-decoration: none;">View Programs</a></li>
                <?php if ($user['account_type'] === 'admin' || $user['account_type'] === 'staff'): ?>
                    <li style="padding: 8px 0;"><a href="index.php?controller=subject&action=new" style="color: #667eea; text-decoration: none;">Add Subject</a></li>
                    <li style="padding: 8px 0;"><a href="index.php?controller=program&action=new" style="color: #667eea; text-decoration: none;">Add Program</a></li>
                <?php endif; ?>
                <?php if ($user['account_type'] === 'admin'): ?>
                    <li style="padding: 8px 0;"><a href="index.php?controller=user&action=index" style="color: #667eea; text-decoration: none;">Manage Users</a></li>
                    <li style="padding: 8px 0;"><a href="index.php?controller=user&action=new" style="color: #667eea; text-decoration: none;">Add User</a></li>
                <?php endif; ?>
                <li style="padding: 8px 0;"><a href="index.php?controller=user&action=changePassword" style="color: #667eea; text-decoration: none;">Change Password</a></li>
            </ul>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
