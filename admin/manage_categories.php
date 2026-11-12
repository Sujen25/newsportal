<?php
require '../config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$err = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $name_np = trim($_POST['name_np']);
    
    if ($category_id && $name_np) {
        try {
            $stmt = $mysqli->prepare("UPDATE categories SET name_np = ? WHERE id = ?");
            $stmt->bind_param("si", $name_np, $category_id);
            if ($stmt->execute()) {
                $success = "Category updated successfully!";
            } else {
                $err = "Failed to update category.";
            }
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'name_np') !== false) {
                $err = "Nepali column doesn't exist. Please run the database setup first.";
            } else {
                $err = "Database error: " . $e->getMessage();
            }
        }
    } else {
        $err = "Please fill in all fields.";
    }
}

// Fetch categories with error handling
$nepali_column_exists = false;
try {
    $cats = $mysqli->query("SELECT id, name, name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
    $nepali_column_exists = true;
} catch (mysqli_sql_exception $e) {
    $cats = $mysqli->query("SELECT id, name, '' as name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
    if (empty($err)) {
        $err = "Nepali columns don't exist yet. Please setup the database first.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Categories - News Portal Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #f7f7f7; color: #333; }
    
    .header {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 15px 20px;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .header-content {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    
    .logo-text {
      font-weight: 700;
      font-size: 20px;
      color: #1a1a1a;
      text-decoration: none;
    }
    
    .nav-links {
      display: flex;
      gap: 15px;
    }
    
    .nav-links a {
      color: #555;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    
    .nav-links a:hover {
      background: #f0f0f0;
      color: #d41159;
    }
    
    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 30px 20px;
    }
    
    .page-header {
      margin-bottom: 30px;
    }
    
    .page-header h2 {
      font-size: 28px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 5px;
    }
    
    .page-header p {
      color: #666;
      font-size: 14px;
    }
    
    .message {
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 13px;
    }
    
    .error-message {
      background: #ffebee;
      color: #c62828;
      border-left: 4px solid #c62828;
    }
    
    .success-message {
      background: #e8f5e8;
      color: #2e7d32;
      border-left: 4px solid #4caf50;
    }
    
    .category-list {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    
    .category-item {
      padding: 20px;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .category-item:last-child {
      border-bottom: none;
    }
    
    .category-form {
      display: grid;
      grid-template-columns: 1fr 1fr auto;
      gap: 15px;
      align-items: end;
    }
    
    .form-group {
      display: flex;
      flex-direction: column;
    }
    
    .form-group label {
      font-size: 12px;
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }
    
    .form-group input {
      padding: 8px 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
    }
    
    .form-group input:focus {
      outline: none;
      border-color: #d41159;
    }
    
    .update-btn {
      background: #d41159;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    
    .update-btn:hover {
      background: #a80d44;
    }
    
    .update-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      opacity: 0.6;
    }
    
    .update-btn:disabled:hover {
      background: #ccc;
    }
    
    .current-name {
      font-weight: 600;
      color: #1a1a1a;
    }
    
    .nepali-preview {
      color: #666;
      font-size: 12px;
      margin-top: 2px;
    }
    
    .setup-warning {
      background: #fff3cd;
      color: #856404;
      padding: 12px;
      border-radius: 6px;
      margin-top: 15px;
      border-left: 4px solid #ffc107;
    }
    
    .setup-warning a {
      color: #d41159;
      font-weight: 600;
      text-decoration: none;
    }
    
    .setup-warning a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="header-content">
      <a href="dashboard.php" class="logo-text">News Portal - Admin</a>
      <nav class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="add_news.php">Add News</a>
        <a href="manage_logo.php">Manage Logo</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>
  
  <div class="container">
    <div class="page-header">
      <h2>Manage Categories</h2>
      <p>Add Nepali translations for category names</p>
      <?php if (!$nepali_column_exists): ?>
        <div style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 6px; margin-top: 15px; border-left: 4px solid #ffc107;">
          ⚠️ <strong>Setup Required:</strong> Nepali columns don't exist yet. 
          <a href="../setup_nepali_db.php" style="color: #d41159; font-weight: 600;">Click here to setup the database</a>
        </div>
      <?php endif; ?>
    </div>
    
    <?php if ($err): ?>
      <div class="message error-message"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="message success-message"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <div class="category-list">
      <?php foreach($cats as $cat): ?>
        <div class="category-item">
          <form method="post" class="category-form">
            <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
            
            <div class="form-group">
              <label>English Name</label>
              <div class="current-name"><?php echo htmlspecialchars($cat['name']); ?></div>
              <?php if (!empty($cat['name_np'])): ?>
                <div class="nepali-preview">Current Nepali: <?php echo htmlspecialchars($cat['name_np']); ?></div>
              <?php endif; ?>
            </div>
            
            <div class="form-group">
              <label for="name_np_<?php echo $cat['id']; ?>">Nepali Name</label>
              <input type="text" 
                     id="name_np_<?php echo $cat['id']; ?>" 
                     name="name_np" 
                     value="<?php echo htmlspecialchars($cat['name_np'] ?? ''); ?>" 
                     placeholder="नेपाली नाम लेख्नुहोस्">
            </div>
            
            <button type="submit" class="update-btn" <?php echo !$nepali_column_exists ? 'disabled title="Setup database first"' : ''; ?>>Update</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>