<?php
require 'config.php';

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Language handling
$lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'en';
if (isset($_GET['lang'])) {
  $_SESSION['language'] = $_GET['lang'];
  $lang = $_GET['lang'];
}

// Translation arrays
$translations = [
  'en' => [
    'home' => 'Home',
    'login' => 'Login',
    'register' => 'Register',
    'logout' => 'Logout',
    'categories' => 'Categories',
    'about' => 'About',
    'forex_rates' => 'Forex Rates',
    'currency_pair' => 'Currency Pair',
    'rate_trend' => 'Rate & Trend',
    'loading_rates' => 'Loading rates...',
    'market_watch' => 'Market Watch',
    'real_time_stock' => 'Real-time Stock Prices',
    'loading_market' => 'Loading market data...',
    'no_articles' => 'No articles found',
    'check_back' => 'Check back soon for new content!',
    'previous' => 'Previous',
    'next' => 'Next',
    'about_text' => 'This is a newsportal I created for my Intership marks.'
  ],
  'np' => [
    'home' => 'गृहपृष्ठ',
    'login' => 'लगइन',
    'register' => 'दर्ता',
    'logout' => 'लगआउट',
    'categories' => 'श्रेणीहरू',
    'about' => 'बारेमा',
    'forex_rates' => 'विदेशी मुद्रा दर',
    'currency_pair' => 'मुद्रा जोडी',
    'rate_trend' => 'दर र प्रवृत्ति',
    'loading_rates' => 'दरहरू लोड गर्दै...',
    'market_watch' => 'बजार निगरानी',
    'real_time_stock' => 'वास्तविक समय स्टक मूल्यहरू',
    'loading_market' => 'बजार डेटा लोड गर्दै...',
    'no_articles' => 'कुनै लेखहरू फेला परेन',
    'check_back' => 'नयाँ सामग्रीको लागि चाँडै फर्केर जाँच गर्नुहोस्!',
    'previous' => 'अघिल्लो',
    'next' => 'अर्को',
    'about_text' => 'यो मेरो इन्टर्नशिप अंकका लागि बनाएको समाचार पोर्टल हो।'
  ]
];

function t($key, $lang, $translations) {
  return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// fetch categories with Nepali names (with fallback for missing columns)
$cats = [];
try {
  $res = $mysqli->query("SELECT id, name, name_np FROM categories ORDER BY name");
  while ($r = $res->fetch_assoc()) $cats[] = $r;
} catch (mysqli_sql_exception $e) {
  // Fallback if name_np column doesn't exist
  $res = $mysqli->query("SELECT id, name, '' as name_np FROM categories ORDER BY name");
  while ($r = $res->fetch_assoc()) $cats[] = $r;
}

// pagination (simple)
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 8;
$start = ($page-1)*$perPage;

// fetch articles with category name and language support (with fallback)
$articles = [];
$nepali_columns_exist = false;
try {
  $stmt = $mysqli->prepare("
    SELECT a.id, a.title, a.title_np, a.content, a.content_np, a.image, a.created_at, 
           c.name AS category, c.name_np AS category_np
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    ORDER BY a.created_at DESC
    LIMIT ?, ?");
  $stmt->bind_param("ii", $start, $perPage);
  $stmt->execute();
  $res = $stmt->get_result();
  $articles = $res->fetch_all(MYSQLI_ASSOC);
  $nepali_columns_exist = true;
} catch (mysqli_sql_exception $e) {
  // Fallback if Nepali columns don't exist
  $stmt = $mysqli->prepare("
    SELECT a.id, a.title, '' as title_np, a.content, '' as content_np, a.image, a.created_at, 
           c.name AS category, '' as category_np
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    ORDER BY a.created_at DESC
    LIMIT ?, ?");
  $stmt->bind_param("ii", $start, $perPage);
  $stmt->execute();
  $res = $stmt->get_result();
  $articles = $res->fetch_all(MYSQLI_ASSOC);
}

// Debug: Check if we're in Nepali mode and have Nepali content
if ($lang === 'np' && $nepali_columns_exist && !empty($articles)) {
  // Add debug info to first article for testing
  if (isset($articles[0])) {
    $debug_info = "Lang: $lang, Nepali columns exist: " . ($nepali_columns_exist ? 'Yes' : 'No');
    $debug_info .= ", Title NP: '" . ($articles[0]['title_np'] ?? 'NULL') . "'";
    $debug_info .= ", Content NP length: " . strlen($articles[0]['content_np'] ?? '') . " chars";
    // You can uncomment the line below to see debug info
    // echo "<!-- DEBUG: $debug_info -->";
  }
}

$logo = site_setting($mysqli, 'logo_path');
$site_name = site_setting($mysqli, 'site_name');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($site_name ?: 'News Portal'); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f7f7f7;
      color: #333;
    }
    

    
    /* Main Container */
    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 30px 20px;
    }
    
    .main-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 30px;
    }
    
    /* Article Grid */
    .articles-section {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    
    .article-card {
      background: #fff;
      border-radius: 6px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .article-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    
    .article-image {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
    }
    
    .article-content {
      padding: 16px;
    }
    
    .article-category {
      font-size: 11px;
      font-weight: 600;
      color: #d41159;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }
    
    .article-title {
      font-size: 15px;
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 8px;
      line-height: 1.4;
      text-decoration: none;
      display: block;
    }
    
    .article-title:hover {
      color: #d41159;
    }
    
    .article-excerpt {
      font-size: 13px;
      color: #666;
      line-height: 1.5;
      margin-bottom: 10px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    
    .article-meta {
      font-size: 12px;
      color: #999;
      border-top: 1px solid #eee;
      padding-top: 10px;
    }
    
    /* Sidebar */
    .sidebar {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .sidebar-box {
      background: #fff;
      border-radius: 6px;
      padding: 18px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
    
    .sidebar-box h3 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 15px;
      color: #1a1a1a;
      border-bottom: 2px solid #d41159;
      padding-bottom: 10px;
    }
    
    .sidebar-box ul {
      list-style: none;
    }
    
    .sidebar-box li {
      padding: 8px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .sidebar-box li:last-child {
      border-bottom: none;
    }
    
    .sidebar-box a {
      text-decoration: none;
      color: #555;
      font-size: 13px;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    
    .sidebar-box a:hover {
      color: #d41159;
    }
    
    .sidebar-box p {
      color: #666;
      font-size: 13px;
      line-height: 1.6;
    }
    
    /* Forex Table */
    .forex-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
    }
    
    .forex-table thead {
      background: #f0f0f0;
    }
    
    .forex-table th {
      padding: 8px;
      text-align: left;
      font-weight: 600;
      color: #333;
      border-bottom: 2px solid #ddd;
    }
    
    .forex-table td {
      padding: 8px;
      border-bottom: 1px solid #eee;
      color: #555;
    }
    
    .forex-table tbody tr:hover {
      background: #f9f9f9;
    }
    
    .forex-table tbody tr:last-child td {
      border-bottom: none;
    }
    
    .forex-pair {
      font-weight: 600;
      color: #1a1a1a;
    }
    
    .forex-rate {
      color: #d41159;
      font-weight: 600;
    }
    
    /* Pagination */
    .pagination {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 40px;
    }
    
    .pagination a {
      padding: 8px 14px;
      background: #fff;
      color: #555;
      text-decoration: none;
      border-radius: 4px;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 1px solid #e0e0e0;
    }
    
    .pagination a:hover {
      background: #d41159;
      color: #fff;
      border-color: #d41159;
    }
    
    /* Empty State */
    .no-articles {
      text-align: center;
      padding: 60px 20px;
      color: #999;
      background: #fff;
      border-radius: 6px;
      grid-column: 1 / -1;
    }
    
    .no-articles h3 {
      font-size: 18px;
      margin-bottom: 10px;
      color: #666;
    }
    
    /* Stock News Section */
    .stock-section {
      grid-column: 1 / -1;
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
      border-radius: 8px;
      padding: 0;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      overflow: hidden;
    }
    
    .stock-section-header {
      padding: 15px 20px;
      border-bottom: 2px solid rgba(212, 17, 89, 0.3);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .stock-section-header h2 {
      color: #fff;
      font-size: 16px;
      margin: 0;
      font-weight: 700;
      white-space: nowrap;
    }
    
    .stock-ticker-wrapper {
      overflow: hidden;
      position: relative;
    }
    
    .stock-ticker {
      display: flex;
      gap: 20px;
      padding: 15px 20px;
      animation: scrollTicker 40s linear infinite;
      width: fit-content;
    }
    
    .stock-ticker:hover {
      animation-play-state: paused;
    }
    
    @keyframes scrollTicker {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }
    
    .stock-ticker-duplicate {
      animation: scrollTicker 40s linear infinite;
    }
    
    .stock-item {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(212, 17, 89, 0.3);
      border-radius: 6px;
      padding: 12px 16px;
      transition: all 0.3s ease;
      cursor: pointer;
      white-space: nowrap;
      min-width: 180px;
      flex-shrink: 0;
    }
    
    .stock-item:hover {
      background: rgba(255,255,255,0.1);
      border-color: #d41159;
      transform: translateY(-2px);
    }
    
    .stock-symbol {
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 4px;
    }
    
    .stock-price {
      font-size: 16px;
      font-weight: 700;
      color: #d41159;
      margin-bottom: 4px;
    }
    
    .stock-change {
      font-size: 12px;
      font-weight: 600;
      padding: 2px 6px;
      border-radius: 4px;
      display: inline-block;
    }
    
    .stock-change.positive {
      background: rgba(76, 175, 80, 0.2);
      color: #4caf50;
    }
    
    .stock-change.negative {
      background: rgba(244, 67, 54, 0.2);
      color: #f44336;
    }
    
    .stock-loading {
      text-align: center;
      color: #999;
      padding: 20px;
      font-size: 14px;
    }
    
    .stock-error {
      background: rgba(244, 67, 54, 0.1);
      color: #f44336;
      padding: 15px 20px;
      border-radius: 0;
      border-left: 4px solid #f44336;
      font-size: 13px;
    }
    
    .ticker-label {
      background: #d41159;
      color: #fff;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
    }
    
    /* Forex Section */
    .forex-section {
      grid-column: 1 / -1;
      background: linear-gradient(135deg, #1f4d6d 0%, #2d5f7f 100%);
      border-radius: 8px;
      padding: 0;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      overflow: hidden;
    }
    
    .forex-section-header {
      padding: 15px 20px;
      border-bottom: 2px solid rgba(52, 152, 219, 0.3);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .forex-section-header h2 {
      color: #fff;
      font-size: 16px;
      margin: 0;
      font-weight: 700;
      white-space: nowrap;
    }
    
    .forex-ticker-wrapper {
      overflow: hidden;
      position: relative;
    }
    
    .forex-ticker {
      display: flex;
      gap: 20px;
      padding: 15px 20px;
      animation: scrollTicker 40s linear infinite;
      width: fit-content;
    }
    
    .forex-ticker:hover {
      animation-play-state: paused;
    }
    
    .forex-item {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(52, 152, 219, 0.3);
      border-radius: 6px;
      padding: 12px 16px;
      transition: all 0.3s ease;
      cursor: pointer;
      white-space: nowrap;
      min-width: 180px;
      flex-shrink: 0;
    }
    
    .forex-item:hover {
      background: rgba(255,255,255,0.1);
      border-color: #3498db;
      transform: translateY(-2px);
    }
    
    .forex-pair {
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 4px;
    }
    
    .forex-rate {
      font-size: 16px;
      font-weight: 700;
      color: #3498db;
      margin-bottom: 4px;
    }
    
    .forex-label {
      background: #3498db;
      color: #fff;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
    }
    
    .forex-error {
      background: rgba(244, 67, 54, 0.1);
      color: #f44336;
      padding: 15px 20px;
      border-radius: 0;
      border-left: 4px solid #f44336;
      font-size: 13px;
    }
    
    .forex-loading {
      text-align: center;
      color: #aaa;
      padding: 20px;
      font-size: 14px;
    }
    
    /* Responsive */
    @media (max-width: 1024px) {
      .articles-section {
        grid-template-columns: 1fr;
      }
      
      .stock-ticker {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      }
    }
    
    @media (max-width: 768px) {
      .main-grid {
        grid-template-columns: 1fr;
      }
      
      .nav-menu {
        display: none;
      }
      
      .stock-ticker {
        grid-template-columns: repeat(2, 1fr);
      }
      
      .stock-section {
        padding: 20px;
      }
    }
  </style>
  <script>
    function loadStocks() {
      const stockContainer = document.getElementById('stock-ticker');
      if (!stockContainer) return;
      
      stockContainer.innerHTML = '<div class="stock-loading">Loading market data...</div>';
      
      fetch('fetch_stock.php?symbols=AAPL,GOOGL,MSFT,TSLA,AMZN')
        .then(response => response.json())
        .then(stocks => {
          if (stocks.length === 0) {
            stockContainer.innerHTML = '<div class="stock-error">Unable to load stock data. Please try again later.</div>';
            return;
          }
          
          let html = '';
          stocks.forEach(stock => {
            const change = parseFloat(stock.change);
            const changeClass = change >= 0 ? 'positive' : 'negative';
            const changeSign = change >= 0 ? '+' : '';
            
            html += `
              <div class="stock-item">
                <div class="stock-symbol">${stock.symbol}</div>
                <div class="stock-price">$${stock.price}</div>
                <div class="stock-change ${changeClass}">
                  ${changeSign}${stock.change} (${stock.changePercent})
                </div>
              </div>
            `;
          });
          
          // Duplicate the stocks for seamless scrolling
          stockContainer.innerHTML = html + html;
          
          // Apply animation to both original and duplicate
          const ticker = stockContainer.parentElement;
          ticker.style.animation = 'scrollTicker 40s linear infinite';
        })
        .catch(error => {
          stockContainer.innerHTML = '<div class="stock-error">Error loading stock data. Please refresh the page.</div>';
          console.error('Stock fetch error:', error);
        });
    }
    
    function loadForex() {
      const forexTableBody = document.getElementById('forex-table-body');
      if (!forexTableBody) return;
      
      fetch('fetch_fx.php?base=USD&targets=NPR,EUR,GBP,INR,JPY,AUD')
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(rates => {
          // Check if rates is an array and has data
          if (!Array.isArray(rates) || rates.length === 0) {
            forexTableBody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 10px; color: #999;">Unable to load data</td></tr>';
            console.warn('No forex rates received:', rates);
            return;
          }
          
          // Check for error object
          if (rates[0] && rates[0].error) {
            forexTableBody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 10px; color: #999;">' + rates[0].error + '</td></tr>';
            return;
          }
          
          let html = '';
          rates.forEach(rate => {
            if (rate.pair && rate.rate) {
              html += `
                <tr>
                  <td class="forex-pair">${rate.pair}</td>
                  <td class="forex-rate">${rate.rate}</td>
                </tr>
              `;
            }
          });
          
          if (!html) {
            forexTableBody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 10px; color: #999;">No data available</td></tr>';
            return;
          }
          
          forexTableBody.innerHTML = html;
        })
        .catch(error => {
          forexTableBody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 10px; color: #999;">Error loading data</td></tr>';
          console.error('Forex fetch error:', error);
        });
    }
    
    // Load stocks and forex when page loads
    window.addEventListener('load', () => {
      loadStocks();
      loadForex();
    });
    
    // Refresh data every 5 minutes
    setInterval(() => {
      loadStocks();
      loadForex();
    }, 5 * 60 * 1000);
  </script>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  
  <!-- Main Content -->
  <div class="container">
    <div class="main-grid">
      <!-- Stock Section -->
      <div class="stock-section">
        <div class="stock-section-header">
          <span class="ticker-label">📈 <?php echo t('market_watch', $lang, $translations); ?></span>
          <h2><?php echo t('real_time_stock', $lang, $translations); ?></h2>
        </div>
        <div class="stock-ticker-wrapper">
          <div class="stock-ticker" id="stock-ticker">
            <div class="stock-loading">Loading market data...</div>
          </div>
        </div>
      </div>
      
      <!-- Articles Section -->
      <div class="articles-section">
        <?php if (count($articles) > 0): ?>
          <?php foreach($articles as $a): ?>
            <article class="article-card">
              <?php if ($a['image']): ?>
                <img src="uploads/images/<?php echo htmlspecialchars($a['image']); ?>" alt="<?php echo htmlspecialchars($a['title']); ?>" class="article-image">
              <?php endif; ?>
              <div class="article-content">
                <div class="article-category" data-original-en="<?php echo htmlspecialchars($a['category']); ?>" data-original-np="<?php echo htmlspecialchars($a['category_np'] ?? ''); ?>">
                  <?php 
                    $categoryName = ($lang === 'np' && isset($a['category_np']) && !empty($a['category_np'])) ? $a['category_np'] : $a['category'];
                    echo htmlspecialchars($categoryName); 
                  ?>
                </div>
                <a href="article.php?id=<?php echo $a['id']; ?>&lang=<?php echo $lang; ?>" class="article-title" data-original-en="<?php echo htmlspecialchars($a['title']); ?>" data-original-np="<?php echo htmlspecialchars($a['title_np'] ?? ''); ?>">
                  <?php 
                    $title = ($lang === 'np' && isset($a['title_np']) && !empty(trim($a['title_np']))) ? $a['title_np'] : $a['title'];
                    echo htmlspecialchars($title);
                  ?>
                </a>
                <p class="article-excerpt" data-original-en="<?php echo htmlspecialchars(substr(strip_tags($a['content']), 0, 100)); ?>" data-original-np="<?php echo htmlspecialchars(substr(strip_tags($a['content_np'] ?? ''), 0, 100)); ?>">
                  <?php 
                    $content = ($lang === 'np' && isset($a['content_np']) && !empty(trim($a['content_np']))) ? $a['content_np'] : $a['content'];
                    echo htmlspecialchars(substr(strip_tags($content), 0, 100));
                  ?>
                </p>
                <div class="article-meta">
                  <?php echo date('M d, Y', strtotime($a['created_at'])); ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="no-articles">
            <h3><?php echo t('no_articles', $lang, $translations); ?></h3>
            <p><?php echo t('check_back', $lang, $translations); ?></p>
          </div>
        <?php endif; ?>
      </div>
      
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="sidebar-box">
          <h3><?php echo t('categories', $lang, $translations); ?></h3>
          <ul>
            <?php foreach($cats as $c): ?>
              <li>
                <a href="category.php?id=<?php echo $c['id']; ?>&lang=<?php echo $lang; ?>">
                  <?php 
                    $catName = ($lang === 'np' && isset($c['name_np']) && !empty($c['name_np'])) ? $c['name_np'] : $c['name'];
                    echo htmlspecialchars($catName); 
                  ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        
        <div class="sidebar-box">
          <h3><?php echo t('about', $lang, $translations); ?></h3>
          <p><?php echo t('about_text', $lang, $translations); ?></p>
        </div>
        
        <div class="sidebar-box">
          <h3>💱 <?php echo t('forex_rates', $lang, $translations); ?></h3>
          <table class="forex-table">
            <thead>
              <tr>
                <th><?php echo t('currency_pair', $lang, $translations); ?></th>
                <th><?php echo t('rate_trend', $lang, $translations); ?></th>
              </tr>
            </thead>
            <tbody id="forex-table-body">
              <tr>
                <td colspan="2" style="text-align: center; padding: 10px; color: #999;"><?php echo t('loading_rates', $lang, $translations); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </aside>
    </div>
    
    <!-- Pagination -->
    <?php if (count($articles) > 0): ?>
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?page=<?php echo $page - 1; ?>&lang=<?php echo $lang; ?>">← <?php echo t('previous', $lang, $translations); ?></a>
        <?php endif; ?>
        <a href="?page=<?php echo $page + 1; ?>&lang=<?php echo $lang; ?>"><?php echo t('next', $lang, $translations); ?> →</a>
      </div>
    <?php endif; ?>
  </div>
  <?php include 'footer.php'; ?>
  <script src="js/language-switcher.js"></script>
</body>
</html>
