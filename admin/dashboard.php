<?php
require '../config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

// fetch articles
$res = $mysqli->query("SELECT a.id, a.title, c.name AS category, a.created_at FROM articles a JOIN categories c ON a.category_id=c.id ORDER BY a.created_at DESC");
$articles = $res->fetch_all(MYSQLI_ASSOC);
$logo = site_setting($mysqli,'logo_path');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard - News Portal</title>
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
    
    .admin-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    
    .admin-user {
      font-size: 13px;
      font-weight: 500;
      color: #666;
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
    
    .logout-btn {
      color: #d41159 !important;
      font-weight: 600 !important;
    }
    
    .container {
      max-width: 1400px;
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
      margin-bottom: 10px;
    }
    
    .add-btn {
      display: inline-block;
      background: #d41159;
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      transition: background 0.3s ease;
    }
    
    .add-btn:hover {
      background: #a80d44;
    }
    
    .table-container {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    
    .table {
      width: 100%;
      border-collapse: collapse;
    }
    
    .table thead {
      background: #f7f7f7;
      border-bottom: 2px solid #e0e0e0;
    }
    
    .table th {
      padding: 14px;
      text-align: left;
      font-size: 12px;
      font-weight: 600;
      color: #333;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .table td {
      padding: 14px;
      border-bottom: 1px solid #eee;
      font-size: 13px;
    }
    
    .table tbody tr:hover {
      background: #f9f9f9;
    }
    
    .table tbody tr:last-child td {
      border-bottom: none;
    }
    
    .action-links {
      display: flex;
      gap: 8px;
    }
    
    .action-links a {
      color: #d41159;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 8px;
      border-radius: 3px;
      transition: all 0.3s ease;
    }
    
    .action-links a:hover {
      background: #fff0f5;
    }
    
    .view-link { color: #555; }
    .view-link:hover { color: #d41159; background: #f9f9f9; }
    
    .delete-link { color: #c62828; }
    .delete-link:hover { color: #fff; background: #c62828; }
    
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #999;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <a href="../index.php" class="logo-text">News Portal - Admin</a>
      <div class="admin-info">
        <span class="admin-user">Admin: <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <div class="nav-links">
          <a href="manage_categories.php">Categories</a>
          <a href="manage_logo.php">Manage Logo</a>
          <a href="add_news.php" style="background: #d41159; color: #fff;">+ Add News</a>
          <a href="logout.php" class="logout-btn">Logout</a>
        </div>
      </div>
    </div>
  </header>
  
  <!-- Main Content -->
  <div class="container">
    <div class="page-header">
      <h2>Articles</h2>
    </div>
    
    <?php if (count($articles) > 0): ?>
      <div class="table-container">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Category</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($articles as $a): ?>
              <tr>
                <td><?php echo $a['id']; ?></td>
                <td><?php echo htmlspecialchars(substr($a['title'], 0, 50)); ?></td>
                <td><?php echo htmlspecialchars($a['category']); ?></td>
                <td><?php echo date('M d, Y', strtotime($a['created_at'])); ?></td>
                <td>
                  <div class="action-links">
                    <a href="../article.php?id=<?php echo $a['id']; ?>" class="view-link">View</a>
                    <a href="edit_news.php?id=<?php echo $a['id']; ?>">Edit</a>
                    <a href="delete_news.php?id=<?php echo $a['id']; ?>" class="delete-link" onclick="return confirm('Delete this article?')">Delete</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>No articles yet</h3>
        <p><a href="add_news.php" class="add-btn">Add your first news article</a></p>
      </div>
    <?php endif; ?>
  </div>
  <?php include '../footer.php'; ?>
</body>
</html>
