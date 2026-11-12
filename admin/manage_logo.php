<?php
require '../config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_FILES['logo']['name'])) {
        if ($_FILES['logo']['size'] > 1024*1024) $err = "Logo exceeds 1MB.";
        else {
            $allowed = ['image/jpeg','image/png','image/gif','image/svg+xml'];
            if (!in_array($_FILES['logo']['type'], $allowed)) $err = "Only JPG/PNG/GIF/SVG allowed.";
            else {
                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $logo_name = 'logo_'.time().'.'.$ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], '../uploads/logos/'.$logo_name);
                // remove old
                $old = site_setting($mysqli,'logo_path');
                if ($old && file_exists('../uploads/logos/'.$old)) unlink('../uploads/logos/'.$old);
                // update DB
                $stmt = $mysqli->prepare("UPDATE settings SET logo_path=? WHERE id=1");
                $stmt->bind_param("s",$logo_name);
                $stmt->execute();
                header('Location: dashboard.php'); exit;
            }
        }
    } else {
        $err = "Select a file.";
    }
}
$current_logo = site_setting($mysqli,'logo_path');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Logo - News Portal Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f7f7f7;
      color: #333;
    }
    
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
      max-width: 600px;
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
    
    .form-container {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      padding: 30px;
    }
    
    .error-message {
      background: #ffebee;
      color: #c62828;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 13px;
      border-left: 4px solid #c62828;
    }
    
    .success-message {
      background: #e8f5e9;
      color: #2e7d32;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 13px;
      border-left: 4px solid #2e7d32;
    }
    
    .current-logo {
      margin-bottom: 30px;
      padding-bottom: 30px;
      border-bottom: 1px solid #eee;
    }
    
    .current-logo h3 {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 12px;
      color: #333;
    }
    
    .logo-preview {
      max-width: 200px;
      padding: 12px;
      background: #f9f9f9;
      border-radius: 6px;
      text-align: center;
    }
    
    .logo-preview img {
      max-width: 100%;
      max-height: 100px;
      object-fit: contain;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-size: 13px;
      font-weight: 600;
    }
    
    .form-group input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      transition: border-color 0.3s ease;
    }
    
    .form-group input:focus {
      outline: none;
      border-color: #d41159;
      box-shadow: 0 0 0 3px rgba(212, 17, 89, 0.1);
    }
    
    .submit-btn {
      background: #d41159;
      color: #fff;
      padding: 12px 28px;
      border: none;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    
    .submit-btn:hover {
      background: #a80d44;
    }
    
    .help-text {
      font-size: 12px;
      color: #999;
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <a href="dashboard.php" class="logo-text">News Portal - Admin</a>
      <nav class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="add_news.php">+ Add News</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>
  
  <!-- Main Content -->
  <div class="container">
    <div class="page-header">
      <h2>Manage Site Logo</h2>
      <p>Upload or update your website logo</p>
    </div>
    
    <div class="form-container">
      <?php if ($err): ?>
        <div class="error-message"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>
      
      <?php if ($current_logo): ?>
        <div class="current-logo">
          <h3>Current Logo</h3>
          <div class="logo-preview">
            <img src="../uploads/logos/<?php echo htmlspecialchars($current_logo); ?>" alt="Current logo">
          </div>
        </div>
      <?php endif; ?>
      
      <form method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="logo">Upload New Logo</label>
          <input type="file" id="logo" name="logo" accept="image/*" required>
          <div class="help-text">Max 1MB (JPG, PNG, GIF, or SVG)</div>
        </div>
        
        <button type="submit" class="submit-btn">Update Logo</button>
      </form>
    </div>
  </div>
  <?php include '../footer.php'; ?>
</body>
</html>
