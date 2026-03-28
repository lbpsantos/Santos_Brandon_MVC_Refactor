<?php
// Navigation should be included after header

$currentController = $_GET['controller'] ?? 'home';
$currentAction = $_GET['action'] ?? 'index';

?>
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo ($currentController === 'home' ? 'active' : ''); ?>">Home</a></li>
            <?php if ($user): ?>
                <li><a href="index.php?controller=subject&action=index" class="<?php echo ($currentController === 'subject' ? 'active' : ''); ?>">Subjects</a></li>
                <li><a href="index.php?controller=program&action=index" class="<?php echo ($currentController === 'program' ? 'active' : ''); ?>">Programs</a></li>
                <?php if ($user['account_type'] === 'admin'): ?>
                    <li><a href="index.php?controller=user&action=index" class="<?php echo ($currentController === 'user' ? 'active' : ''); ?>">Users</a></li>
                <?php endif; ?>
                <li style="margin-left: auto;">
                    <a href="index.php?controller=user&action=changePassword">Change Password</a>
                </li>
                <li>
                    <a href="index.php?controller=auth&action=logout">Logout (<?php echo htmlspecialchars($user['username'], ENT_QUOTES); ?>)</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
