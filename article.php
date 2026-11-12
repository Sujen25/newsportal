<?php
require 'config.php';

// Language handling
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'en');
$_SESSION['language'] = $lang;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

// fetch article with multilingual support (with fallback)
try {
  $stmt = $mysqli->prepare("SELECT a.*, c.name AS category, c.name_np AS category_np FROM articles a JOIN categories c ON a.category_id=c.id WHERE a.id=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
  $art = $stmt->get_result()->fetch_assoc();
} catch (mysqli_sql_exception $e) {
  // Fallback if Nepali columns don't exist
  $stmt = $mysqli->prepare("SELECT a.*, c.name AS category, '' as category_np FROM articles a JOIN categories c ON a.category_id=c.id WHERE a.id=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
  $art = $stmt->get_result()->fetch_assoc();
  // Add missing Nepali fields
  if ($art) {
    $art['title_np'] = '';
    $art['content_np'] = '';
  }
}
if (!$art) { header('Location: index.php'); exit; }

// post review handling
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!isset($_SESSION['user_id'])) {
        $err = "You must be logged in to post a review.";
    } else {
        $comment = trim($_POST['comment']);
        if (strlen($comment) < 3) { $err = "Comment is too short."; }
        else {
            $ins = $mysqli->prepare("INSERT INTO reviews (article_id, user_id, comment) VALUES (?, ?, ?)");
            $ins->bind_param("iis", $id, $_SESSION['user_id'], $comment);
            $ins->execute();
            header("Location: article.php?id=$id");
            exit;
        }
    }
}

// fetch reviews
$rev = $mysqli->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.article_id=? ORDER BY r.created_at DESC");
$rev->bind_param("i",$id);
$rev->execute();
$reviews = $rev->get_result()->fetch_all(MYSQLI_ASSOC);

// fetch similar category articles with multilingual support (with fallback)
try {
  $similar = $mysqli->prepare("SELECT id, title, title_np, image, created_at FROM articles WHERE category_id=? AND id!=? ORDER BY created_at DESC LIMIT 6");
  $similar->bind_param("ii", $art['category_id'], $id);
  $similar->execute();
  $similar_articles = $similar->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
  // Fallback if title_np column doesn't exist
  $similar = $mysqli->prepare("SELECT id, title, '' as title_np, image, created_at FROM articles WHERE category_id=? AND id!=? ORDER BY created_at DESC LIMIT 6");
  $similar->bind_param("ii", $art['category_id'], $id);
  $similar->execute();
  $similar_articles = $similar->get_result()->fetch_all(MYSQLI_ASSOC);
}

$logo = site_setting($mysqli,'logo_path');
$site_name = site_setting($mysqli,'site_name');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php 
    $title = ($lang === 'np' && isset($art['title_np']) && !empty($art['title_np'])) ? $art['title_np'] : $art['title'];
    echo htmlspecialchars($title); 
  ?> - News Portal</title>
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
    

    
    .container {
      max-width: 1000px;
      margin: 0 auto;
      padding: 40px 20px;
    }
    
    .article-container {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    
    .article-header {
      padding: 40px;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .article-title {
      font-size: 32px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 15px;
      line-height: 1.3;
    }
    
    .article-meta {
      display: flex;
      gap: 20px;
      align-items: center;
      font-size: 13px;
      color: #999;
    }
    
    .article-meta span {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    
    .category-badge {
      display: inline-block;
      background: #d41159;
      color: #fff;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    
    .article-image {
      width: 100%;
      max-height: 500px;
      object-fit: cover;
    }
    
    .article-content {
      padding: 40px;
      font-size: 15px;
      line-height: 1.8;
      color: #444;
    }
    
    .article-content p {
      margin-bottom: 20px;
    }
    
    .reviews-section {
      padding: 40px;
      border-top: 1px solid #f0f0f0;
    }
    
    .reviews-title {
      font-size: 20px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 30px;
    }
    
    .review-item {
      padding: 20px;
      margin-bottom: 15px;
      background: #f9f9f9;
      border-radius: 6px;
      border-left: 3px solid #d41159;
    }
    
    .review-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }
    
    .review-author {
      font-weight: 600;
      color: #1a1a1a;
      font-size: 14px;
    }
    
    .review-date {
      font-size: 12px;
      color: #999;
    }
    
    .review-text {
      font-size: 14px;
      color: #555;
      line-height: 1.6;
    }
    
    .no-reviews {
      text-align: center;
      padding: 40px 20px;
      color: #999;
      font-size: 14px;
    }
    
    .comment-form {
      margin-top: 30px;
      padding: 20px;
      background: #f9f9f9;
      border-radius: 6px;
    }
    
    .comment-form h4 {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 15px;
      color: #1a1a1a;
    }
    
    .comment-form textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      resize: vertical;
      min-height: 100px;
      transition: border-color 0.3s ease;
    }
    
    .comment-form textarea:focus {
      outline: none;
      border-color: #d41159;
      box-shadow: 0 0 0 3px rgba(212, 17, 89, 0.1);
    }
    
    .submit-btn {
      margin-top: 12px;
      padding: 10px 24px;
      background: #d41159;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    
    .submit-btn:hover {
      background: #a80d44;
    }
    
    .login-prompt {
      text-align: center;
      padding: 30px;
      background: #f0f0f0;
      border-radius: 6px;
      color: #666;
      font-size: 14px;
    }
    
    .login-prompt a {
      color: #d41159;
      text-decoration: none;
      font-weight: 600;
    }
    
    .login-prompt a:hover {
      text-decoration: underline;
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
    
    .more-stories-section {
      padding: 40px;
      border-top: 1px solid #f0f0f0;
    }
    
    .more-stories-title {
      font-size: 20px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 30px;
    }
    
    .stories-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 25px;
    }
    
    .story-card {
      background: #f9f9f9;
      border-radius: 8px;
      overflow: hidden;
      transition: all 0.3s ease;
      border: 1px solid #eee;
    }
    
    .story-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      border-color: #d41159;
    }
    
    .story-image {
      width: 100%;
      height: 160px;
      object-fit: cover;
      background: #e0e0e0;
    }
    
    .story-content {
      padding: 16px;
    }
    
    .story-title {
      font-size: 14px;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 10px;
      line-height: 1.4;
      text-decoration: none;
      display: block;
      transition: color 0.3s ease;
    }
    
    .story-title:hover {
      color: #d41159;
    }
    
    .story-date {
      font-size: 11px;
      color: #999;
    }
    
    .no-similar {
      text-align: center;
      padding: 40px 20px;
      color: #999;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  
  <!-- Main Content -->
  <div class="container">
  

    
    <article class="article-container">
      <!-- Article Header -->
      <div class="article-header">
        <span class="category-badge">
          <?php 
            $categoryName = ($lang === 'np' && isset($art['category_np']) && !empty($art['category_np'])) ? $art['category_np'] : $art['category'];
            echo htmlspecialchars($categoryName); 
          ?>
        </span>
        <h1 class="article-title">
          <?php 
            $title = ($lang === 'np' && isset($art['title_np']) && !empty(trim($art['title_np']))) ? $art['title_np'] : $art['title'];
            echo htmlspecialchars($title);
            // Debug info
            if ($lang === 'np') {
              echo "<!-- Article Title Debug: NP='{$art['title_np']}', EN='{$art['title']}', Using: " . ($title === $art['title_np'] ? 'Nepali' : 'English') . " -->";
            }
          ?>
        </h1>
        <div class="article-meta">
          <span><?php echo date('M d, Y', strtotime($art['created_at'])); ?></span>
          <?php if ($art['author']): ?>
            <span>By <?php echo htmlspecialchars($art['author']); ?></span>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Article Image -->
      <?php if ($art['image']): ?>
        <img src="uploads/images/<?php echo htmlspecialchars($art['image']); ?>" alt="Article" class="article-image">
      <?php endif; ?>
      
      <!-- Article Content -->
      <div class="article-content">
        <?php 
          $content = ($lang === 'np' && isset($art['content_np']) && !empty(trim($art['content_np']))) ? $art['content_np'] : $art['content'];
          echo nl2br(htmlspecialchars($content));
          // Debug info
          if ($lang === 'np') {
            echo "<!-- Article Content Debug: NP length=" . strlen($art['content_np'] ?? '') . ", EN length=" . strlen($art['content']) . ", Using: " . ($content === $art['content_np'] ? 'Nepali' : 'English') . " -->";
          }
        ?>
      </div>
      
      <!-- Reviews Section -->
      <div class="reviews-section">
        <h2 class="reviews-title">Comments & Reviews</h2>
        
        <?php if ($err): ?>
          <div class="error-message"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>
        
        <?php if (count($reviews) > 0): ?>
          <div style="margin-bottom: 40px;">
            <?php foreach($reviews as $r): ?>
              <div class="review-item">
                <div class="review-header">
                  <span class="review-author"><?php echo htmlspecialchars($r['username']); ?></span>
                  <span class="review-date"><?php echo date('M d, Y H:i', strtotime($r['created_at'])); ?></span>
                </div>
                <div class="review-text"><?php echo nl2br(htmlspecialchars($r['comment'])); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="no-reviews">
            <p>No comments yet. Be the first to share your thoughts!</p>
          </div>
        <?php endif; ?>
        
        <!-- Comment Form -->
        <?php if (!isset($_SESSION['user_id'])): ?>
          <div class="login-prompt">
            Please <a href="login.php">login</a> to post a comment
          </div>
        <?php else: ?>
          <div class="comment-form">
            <h4>Share Your Thoughts</h4>
            <form method="post">
              <textarea name="comment" placeholder="Write your comment here..." required></textarea>
              <button type="submit" class="submit-btn">Post Comment</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </article>
    
    <!-- More Stories Section -->
    <?php if (count($similar_articles) > 0): ?>
      <div style="margin-top: 40px;">
        <article class="article-container">
          <div class="more-stories-section">
            <h2 class="more-stories-title">More from 
              <?php 
                $categoryName = ($lang === 'np' && isset($art['category_np']) && !empty($art['category_np'])) ? $art['category_np'] : $art['category'];
                echo htmlspecialchars($categoryName); 
              ?>
            </h2>
            <div class="stories-grid">
              <?php foreach($similar_articles as $story): ?>
                <div class="story-card">
                  <?php if ($story['image']): ?>
                    <a href="article.php?id=<?php echo $story['id']; ?>&lang=<?php echo $lang; ?>">
                      <img src="uploads/images/<?php echo htmlspecialchars($story['image']); ?>" alt="Article" class="story-image">
                    </a>
                  <?php else: ?>
                    <div class="story-image"></div>
                  <?php endif; ?>
                  <div class="story-content">
                    <a href="article.php?id=<?php echo $story['id']; ?>&lang=<?php echo $lang; ?>" class="story-title">
                      <?php 
                        $storyTitle = ($lang === 'np' && isset($story['title_np']) && !empty($story['title_np'])) ? $story['title_np'] : $story['title'];
                        echo htmlspecialchars(substr($storyTitle, 0, 50)); 
                        echo strlen($storyTitle) > 50 ? '...' : ''; 
                      ?>
                    </a>
                    <div class="story-date"><?php echo date('M d, Y', strtotime($story['created_at'])); ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </article>
      </div>
    <?php endif; ?>
  </div>
  
  <?php include 'footer.php'; ?>
  <script src="js/language-switcher.js"></script>
</body>
</html>
