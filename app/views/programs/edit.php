<?php 
$pageTitle = 'Edit Program';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Edit Program</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="code">Program Code</label>
                    <input type="text" id="code" name="code" required value="<?php echo htmlspecialchars($program['code'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="title">Program Title</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($program['title'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="years">Years</label>
                    <input type="number" id="years" name="years" required value="<?php echo htmlspecialchars($program['years'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Update Program</button>
                    <a href="index.php?controller=program&action=index" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
