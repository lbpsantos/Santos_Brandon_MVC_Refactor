<?php 
$pageTitle = 'Users';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container">
        <div class="main-content">
            <h2>Users</h2>

            <?php if ($flash): ?>
                <div class="alert <?php echo htmlspecialchars($flash['type'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($flash['message'], ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <p><a href="index.php?controller=user&action=new" class="btn">Add New User</a></p>

            <?php if (empty($users)): ?>
                <p>No users found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Account Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($user['account_type'], ENT_QUOTES); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="index.php?controller=user&action=edit&id=<?php echo $user['id']; ?>" class="btn secondary">Edit</a>
                                        <?php if ($user['id'] !== 1): ?>
                                            <a href="index.php?controller=user&action=delete&id=<?php echo $user['id']; ?>" class="btn danger" onclick="return confirm('Are you sure?');">Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
