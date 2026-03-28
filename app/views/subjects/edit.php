<?php 
$pageTitle = 'Edit Subject';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Edit Subject</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="code">Subject Code</label>
                    <input type="text" id="code" name="code" required value="<?php echo htmlspecialchars($subject['code'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="title">Subject Title</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($subject['title'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="unit">Unit</label>
                    <input type="number" id="unit" name="unit" required value="<?php echo htmlspecialchars($subject['unit'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Update Subject</button>
                    <a href="index.php?controller=subject&action=index" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
