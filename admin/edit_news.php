<?php
require '../config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: dashboard.php'); exit; }

$err='';
// Fetch article with error handling for missing Nepali columns
try {
  $art = $mysqli->query("SELECT * FROM articles WHERE id=".$id)->fetch_assoc();
} catch (mysqli_sql_exception $e) {
  $art = $mysqli->query("SELECT * FROM articles WHERE id=".$id)->fetch_assoc();
  if ($art) {
    $art['title_np'] = '';
    $art['content_np'] = '';
  }
}

// Fetch categories with error handling
try {
  $cats = $mysqli->query("SELECT id, name, name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
  $cats = $mysqli->query("SELECT id, name, '' as name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title']);
    $title_np = trim($_POST['title_np'] ?? '');
    $content = trim($_POST['content']);
    $content_np = trim($_POST['content_np'] ?? '');
    $author = trim($_POST['author']);
    $category_id = (int)$_POST['category_id'];
    $new_category = trim($_POST['new_category'] ?? '');
    $new_category_np = trim($_POST['new_category_np'] ?? '');

    if ($new_category) {
        try {
            $insc = $mysqli->prepare("INSERT IGNORE INTO categories (name, name_np) VALUES (?, ?)");
            $insc->bind_param("ss", $new_category, $new_category_np);
            $insc->execute();
        } catch (mysqli_sql_exception $e) {
            $insc = $mysqli->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
            $insc->bind_param("s", $new_category);
            $insc->execute();
        }
        $category_id = $mysqli->insert_id ?: $mysqli->query("SELECT id FROM categories WHERE name='".$mysqli->real_escape_string($new_category)."'")->fetch_assoc()['id'];
    }

    // image handling
    $image_name = $art['image'];
    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['size'] > 1024*1024) $err = "Image exceeds 1MB.";
        else {
            $allowed = ['image/jpeg','image/png','image/gif'];
            if (!in_array($_FILES['image']['type'], $allowed)) $err = "Only JPG/PNG/GIF allowed.";
            else {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = time().'_'.uniqid().'.'.$ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/images/'.$image_name);
                if ($art['image'] && file_exists('../uploads/images/'.$art['image'])) unlink('../uploads/images/'.$art['image']);
            }
        }
    }

    if (!$err) {
        try {
            $upd = $mysqli->prepare("UPDATE articles SET title=?, title_np=?, content=?, content_np=?, category_id=?, author=?, image=?, updated_at=NOW() WHERE id=?");
            $upd->bind_param("ssssissi", $title, $title_np, $content, $content_np, $category_id, $author, $image_name, $id);
            if ($upd->execute()) {
                header('Location: dashboard.php'); exit;
            } else $err = "Update failed: ".$mysqli->error;
        } catch (mysqli_sql_exception $e) {
            // Fallback if Nepali columns don't exist
            $upd = $mysqli->prepare("UPDATE articles SET title=?, content=?, category_id=?, author=?, image=?, updated_at=NOW() WHERE id=?");
            $upd->bind_param("ssissi", $title, $content, $category_id, $author, $image_name, $id);
            if ($upd->execute()) {
                header('Location: dashboard.php'); exit;
            } else $err = "Update failed: ".$mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit News - News Portal Admin</title>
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
    
    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      transition: border-color 0.3s ease;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      outline: none;
      border-color: #d41159;
      box-shadow: 0 0 0 3px rgba(212, 17, 89, 0.1);
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    
    .image-preview {
      margin-bottom: 12px;
      max-width: 200px;
    }
    
    .image-preview img {
      max-width: 100%;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
        <a href="manage_logo.php">Manage Logo</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>
  
  <!-- Main Content -->
  <div class="container">
    <div class="page-header">
      <h2>Edit Article</h2>
      <p>Update article content and details</p>
    </div>
    
    <div class="form-container">
      <?php if ($err): ?>
        <div class="error-message"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>
      
      <form method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div class="form-group">
            <label for="title">Article Title (English) *</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($art['title']); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="title_np">Article Title (Nepali)</label>
            <input type="text" id="title_np" name="title_np" value="<?php echo htmlspecialchars($art['title_np'] ?? ''); ?>" placeholder="नेपालीमा शीर्षक लेख्नुहोस्">
          </div>
        </div>
        
        <div class="form-group">
          <label for="content">Content (English) *</label>
          <textarea id="content" name="content" rows="8" required><?php echo htmlspecialchars($art['content']); ?></textarea>
        </div>
        
        <div class="form-group">
          <label for="content_np">Content (Nepali)</label>
          <textarea id="content_np" name="content_np" rows="8" placeholder="नेपालीमा लेखको सामग्री लेख्नुहोस्..."><?php echo htmlspecialchars($art['content_np'] ?? ''); ?></textarea>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($art['author'] ?? ''); ?>">
          </div>
          
          <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id">
              <?php foreach($cats as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php if ($c['id']==$art['category_id']) echo 'selected'; ?>>
                  <?php echo htmlspecialchars($c['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="new_category">Or create new category (English)</label>
            <input type="text" id="new_category" name="new_category" placeholder="Enter new category name">
            <div class="help-text">Leave blank if using existing category above</div>
          </div>
          
          <div class="form-group">
            <label for="new_category_np">New category (Nepali)</label>
            <input type="text" id="new_category_np" name="new_category_np" placeholder="नयाँ श्रेणीको नाम नेपालीमा">
            <div class="help-text">Optional Nepali name for new category</div>
          </div>
        </div>
        
        <div class="form-group">
          <label>Featured Image</label>
          <?php if ($art['image']): ?>
            <div class="image-preview">
              <img src="../uploads/images/<?php echo htmlspecialchars($art['image']); ?>" alt="Current image">
              <p style="font-size: 12px; color: #999; margin-top: 6px;">Current image</p>
            </div>
          <?php endif; ?>
          <input type="file" name="image" accept="image/*">
          <div class="help-text">Optional - Upload new image to replace (Max 1MB, JPG/PNG/GIF)</div>
        </div>
        
        <button type="submit" class="submit-btn">Save Changes</button>
      </form>
    </div>
  </div>
  <?php include '../footer.php'; ?>
</body>
</html>
