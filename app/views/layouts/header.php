<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'School Encoding Module', ENT_QUOTES); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; color: #222; background: #f5f5f5; }
        header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 0; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        header h1 { margin: 0; font-size: 24px; }
        nav { background: #333; padding: 0; margin: 0; }
        nav ul { list-style: none; display: flex; }
        nav li { margin: 0; }
        nav a { display: block; color: white; text-decoration: none; padding: 15px 20px; transition: background 0.3s; }
        nav a:hover { background: #555; }
        nav a.active { background: #667eea; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; border-left: 4px solid; }
        .alert.error { background: #ffe3e3; color: #7a1c1c; border-left-color: #f03e3e; }
        .alert.success { background: #e2f5e9; color: #1b6b2c; border-left-color: #4caf50; }
        .alert.info { background: #e0efff; color: #0f4b8f; border-left-color: #2196f3; }
        .alert.warning { background: #fff3e0; color: #7f5621; border-left-color: #ff9800; }
        footer { background: #333; color: #999; padding: 20px; text-align: center; margin-top: 40px; }
        .main-content { background: white; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); min-height: 400px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table th { background: #f0f0f0; padding: 12px; text-align: left; font-weight: bold; border-bottom: 2px solid #ddd; }
        table td { padding: 12px; border-bottom: 1px solid #ddd; }
        table tr:hover { background: #f9f9f9; }
        .btn { display: inline-block; padding: 10px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; font-size: 14px; transition: background 0.3s; }
        .btn:hover { background: #5568d3; }
        .btn.secondary { background: #6c757d; }
        .btn.secondary:hover { background: #5a6268; }
        .btn.danger { background: #dc3545; }
        .btn.danger:hover { background: #c82333; }
        form { margin: 20px 0; }
        .form-group { margin: 16px 0; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="text"],
        input[type="password"],
        input[type="number"],
        select { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; font-size: 14px; }
        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1); }
        .btn-group { margin-top: 20px; }
        .btn-group button { margin-right: 10px; }
        .action-buttons { display: flex; gap: 10px; }
        .action-buttons a,
        .action-buttons button { padding: 6px 12px; font-size: 12px; }
        h2 { margin: 20px 0 16px 0; color: #333; }
        .user-info { background: #f9f9f9; padding: 10px 15px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .breadcrumb { margin: 16px 0; font-size: 13px; color: #666; }
        .breadcrumb a { color: #667eea; text-decoration: none; margin: 0 4px; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>School Encoding Module</h1>
        </div>
    </header>
