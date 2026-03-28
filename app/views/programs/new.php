<?php 
$pageTitle = 'Add Program';
require __DIR__ . '/../layouts/header.php'; 
require __DIR__ . '/../layouts/navigation.php'; 
?>

    <div class="container" style="max-width: 600px;">
        <div class="main-content">
            <h2>Add New Program</h2>

            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="code">Program Code</label>
                    <input type="text" id="code" name="code" required value="<?php echo htmlspecialchars($formData['code'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="title">Program Title</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($formData['title'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="form-group">
                    <label for="years">Years</label>
                    <input type="number" id="years" name="years" required value="<?php echo htmlspecialchars($formData['years'] ?? '', ENT_QUOTES); ?>">
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn">Create Program</button>
                    <a href="index.php?controller=program&action=index" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
