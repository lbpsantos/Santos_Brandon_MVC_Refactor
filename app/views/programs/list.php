<?php 
$pageTitle = 'Programs';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container">
        <div class="main-content">
            <h2>Programs</h2>

            <?php if ($flash): ?>
                <div class="alert <?php echo htmlspecialchars($flash['type'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($flash['message'], ENT_QUOTES); ?>
                </div>
            <?php endif; ?>

            <?php if ($user['account_type'] === 'admin' || $user['account_type'] === 'staff'): ?>
                <p><a href="index.php?controller=program&action=new" class="btn">Add New Program</a></p>
            <?php endif; ?>

            <form method="get" style="margin: 20px 0;">
                <input type="hidden" name="controller" value="program">
                <input type="hidden" name="action" value="index">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="search" placeholder="Search programs..." value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>" style="flex: 1;">
                    <select name="sort">
                        <option value="title" <?php echo ($sort === 'title' ? 'selected' : ''); ?>>Sort by Title</option>
                        <option value="code" <?php echo ($sort === 'code' ? 'selected' : ''); ?>>Sort by Code</option>
                        <option value="years" <?php echo ($sort === 'years' ? 'selected' : ''); ?>>Sort by Years</option>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>

            <?php if (empty($programs)): ?>
                <p>No programs found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Years</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programs as $program): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($program['code'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($program['title'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($program['years'], ENT_QUOTES); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($user['account_type'] === 'admin' || $user['account_type'] === 'staff'): ?>
                                            <a href="index.php?controller=program&action=edit&id=<?php echo $program['program_id']; ?>" class="btn secondary">Edit</a>
                                            <a href="index.php?controller=program&action=delete&id=<?php echo $program['program_id']; ?>" class="btn danger" onclick="return confirm('Are you sure?');">Delete</a>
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
