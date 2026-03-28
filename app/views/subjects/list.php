<?php 
$pageTitle = 'Subjects';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container">
        <div class="main-content">
            <h2>Subjects</h2>

            <?php if ($flash): ?>
                <div class="alert <?php echo htmlspecialchars($flash['type'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($flash['message'], ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <?php if ($user['account_type'] === 'admin' || $user['account_type'] === 'staff'): ?>
                <p><a href="index.php?controller=subject&action=new" class="btn">Add New Subject</a></p>
            <?php endif; ?>

            <form method="get" style="margin: 20px 0;">
                <input type="hidden" name="controller" value="subject">
                <input type="hidden" name="action" value="index">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="search" placeholder="Search subjects..." value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" style="flex: 1;">
                    <select name="sort">
                        <option value="title" <?php echo ($sort === 'title' ? 'selected' : ''); ?>>Sort by Title</option>
                        <option value="code" <?php echo ($sort === 'code' ? 'selected' : ''); ?>>Sort by Code</option>
                        <option value="unit" <?php echo ($sort === 'unit' ? 'selected' : ''); ?>>Sort by Unit</option>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>

            <?php if (empty($subjects)): ?>
                <p>No subjects found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Unit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['code'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($subject['title'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($subject['unit'], ENT_QUOTES); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($user['account_type'] === 'admin' || $user['account_type'] === 'staff'): ?>
                                            <a href="index.php?controller=subject&action=edit&id=<?php echo $subject['subject_id']; ?>" class="btn secondary">Edit</a>
                                            <a href="index.php?controller=subject&action=delete&id=<?php echo $subject['subject_id']; ?>" class="btn danger" onclick="return confirm('Are you sure?');">Delete</a>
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
