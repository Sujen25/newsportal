<?php
require 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'en');
$_SESSION['language'] = $lang;

$cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$cat_id) { header('Location: index.php'); exit; }

// fetch category
try {
  $stmt = $mysqli->prepare("SELECT id, name, name_np FROM categories WHERE id=? LIMIT 1");
  $stmt->bind_param("i",$cat_id);
  $stmt->execute();
  $cat = $stmt->get_result()->fetch_assoc();
  $stmt->close();
} catch (mysqli_sql_exception $e) {
  $stmt = $mysqli->prepare("SELECT id, name, '' as name_np FROM categories WHERE id=? LIMIT 1");
  $stmt->bind_param("i",$cat_id);
  $stmt->execute();
  $cat = $stmt->get_result()->fetch_assoc();
  $stmt->close();
}
if (!$cat) { header('Location: index.php'); exit; }

// fetch articles
try {
  $stmt2 = $mysqli->prepare("SELECT id, title, title_np, content, content_np, image, created_at FROM articles WHERE category_id=? ORDER BY created_at DESC");
  $stmt2->bind_param("i",$cat_id);
  $stmt2->execute();
  $articles = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
  $stmt2 = $mysqli->prepare("SELECT id, title, '' as title_np, content, '' as content_np, image, created_at FROM articles WHERE category_id=? ORDER BY created_at DESC");
  $stmt2->bind_param("i",$cat_id);
  $stmt2->execute();
  $articles = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
}

$logo = site_setting($mysqli,'logo_path');
$site_name = site_setting($mysqli,'site_name');

// Debug: Check what we got from database
error_log("Category ID: " . $cat_id);
error_log("Category data: " . print_r($cat, true));

$catName = ($lang === 'np' && isset($cat['name_np']) && !empty($cat['name_np'])) ? $cat['name_np'] : $cat['name'];
error_log("Final catName: " . $catName);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title><?php echo htmlspecialchars($catName); ?> - <?php echo htmlspecialchars($site_name); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Debug: Cat ID=<?php echo $cat_id; ?>, Name=<?php echo $cat['name']; ?> -->
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #f7f7f7; padding-top: 80px; }
    
    .container { max-width: 1000px; margin: 0 auto; padding: 30px 20px; }
    
    .category-header {
      background: linear-gradient(135deg, #d41159 0%, #a80d44 100%);
      color: #fff;
      padding: 30px;
      border-radius: 8px;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(212, 17, 89, 0.2);
    }
    
    .category-header h1 {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 8px;
    }
    
    .category-header p {
      font-size: 14px;
      opacity: 0.9;
    }
    
    .article-list { display: flex; flex-direction: column; gap: 20px; }
    
    .article-item {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      gap: 20px;
    }
    
    .article-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    
    .article-image {
      width: 200px;
      height: 150px;
      object-fit: cover;
      flex-shrink: 0;
    }
    
    .article-content { padding: 20px; flex: 1; }
    
    .article-title {
      font-size: 18px;
      font-weight: 600;
      color: #1a1a1a;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      line-height: 1.4;
    }
    
    .article-title:hover { color: #d41159; }
    
    .article-excerpt {
      font-size: 14px;
      color: #666;
      line-height: 1.6;
      margin-bottom: 12px;
    }
    
    .article-meta {
      font-size: 12px;
      color: #999;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .no-articles {
      text-align: center;
      padding: 60px 20px;
      background: #fff;
      border-radius: 8px;
      color: #999;
    }
    
    @media (max-width: 768px) {
      .article-item { flex-direction: column; }
      .article-image { width: 100%; height: 200px; }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  
  <div class="container">
    <div class="category-header">
      <h1 data-en="<?php echo htmlspecialchars($cat['name']); ?>" data-np="<?php echo htmlspecialchars($cat['name_np'] ?? ''); ?>"><?php echo htmlspecialchars($catName); ?></h1>
      <p><?php echo count($articles); ?> <?php echo $lang === 'np' ? 'लेखहरू' : 'articles'; ?></p>
    </div>
    
    <?php if (count($articles) > 0): ?>
      <div class="article-list">
        <?php foreach($articles as $a): ?>
          <div class="article-item">
            <?php if ($a['image']): ?>
              <img src="uploads/images/<?php echo htmlspecialchars($a['image']); ?>" alt="<?php echo htmlspecialchars($a['title']); ?>" class="article-image">
            <?php endif; ?>
            <div class="article-content">
              <a href="article.php?id=<?php echo $a['id']; ?>&lang=<?php echo $lang; ?>" class="article-title">
                <?php 
                  $title = ($lang === 'np' && isset($a['title_np']) && !empty(trim($a['title_np']))) ? $a['title_np'] : $a['title'];
                  echo htmlspecialchars($title);
                ?>
              </a>
              <div class="article-excerpt">
                <?php 
                  $content = ($lang === 'np' && isset($a['content_np']) && !empty(trim($a['content_np']))) ? $a['content_np'] : $a['content'];
                  echo htmlspecialchars(substr(strip_tags($content), 0, 180));
                ?>...
              </div>
              <div class="article-meta">
                <span>📅 <?php echo date('M d, Y', strtotime($a['created_at'])); ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="no-articles">
        <h3><?php echo $lang === 'np' ? 'कुनै लेखहरू फेला परेन' : 'No articles found'; ?></h3>
        <p><?php echo $lang === 'np' ? 'यस श्रेणीमा अहिलेसम्म कुनै लेख छैन।' : 'No articles in this category yet.'; ?></p>
      </div>
    <?php endif; ?>
  </div>
  
  <?php include 'footer.php'; ?>
  <script src="js/language-switcher.js"></script>
</body>
</html>
