<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Language handling
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'en');
$_SESSION['language'] = $lang;

// Translation arrays (simplified for navbar)
$nav_translations = [
  'en' => [
    'home' => 'Home',
    'login' => 'Login',
    'register' => 'Register',
    'logout' => 'Logout'
  ],
  'np' => [
    'home' => 'गृहपृष्ठ',
    'login' => 'लगइन',
    'register' => 'दर्ता',
    'logout' => 'लगआउट'
  ]
];

function nav_t($key, $lang, $translations) {
  return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// Fetch categories for navigation
try {
  $cats = $mysqli->query("SELECT id, name, name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
  $cats = $mysqli->query("SELECT id, name, '' as name_np FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
}

$logo = site_setting($mysqli, 'logo_path');
$site_name = site_setting($mysqli, 'site_name');
?>

<!-- Fixed Navigation Bar -->
<header class="fixed-header">
  <div class="header-content">
    <div class="logo-section">
      <?php if ($logo): ?>
        <img src="uploads/logos/<?php echo htmlspecialchars($logo); ?>" alt="Logo">
      <?php else: ?>
        <div class="logo-text"><?php echo htmlspecialchars($site_name ?: 'News Portal'); ?></div>
      <?php endif; ?>
    </div>
    
    <nav class="nav-menu">
      <a href="index.php?lang=<?php echo $lang; ?>" class="nav-link" data-translate="home" data-en="Home" data-np="गृहपृष्ठ"><?php echo nav_t('home', $lang, $nav_translations); ?></a>
      <?php foreach($cats as $c): ?>
        <a href="category.php?id=<?php echo $c['id']; ?>&lang=<?php echo $lang; ?>" class="nav-link nav-category" data-en="<?php echo htmlspecialchars($c['name']); ?>" data-np="<?php echo htmlspecialchars($c['name_np'] ?? ''); ?>">
          <?php 
            $catName = ($lang === 'np' && isset($c['name_np']) && !empty($c['name_np'])) ? $c['name_np'] : $c['name'];
            echo htmlspecialchars($catName); 
          ?>
        </a>
      <?php endforeach; ?>
    </nav>
    
    <div class="auth-buttons">
      <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="login.php" class="login-btn" data-translate="login" data-en="Login" data-np="लगइन"><?php echo nav_t('login', $lang, $nav_translations); ?></a>
        <a href="register.php" class="register-btn" data-translate="register" data-en="Register" data-np="दर्ता"><?php echo nav_t('register', $lang, $nav_translations); ?></a>
      <?php else: ?>
        <span class="user-greeting">Hi, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
        <a href="logout.php" class="logout-btn" data-translate="logout" data-en="Logout" data-np="लगआउट"><?php echo nav_t('logout', $lang, $nav_translations); ?></a>
      <?php endif; ?>
      
      <div class="language-switcher">
        <a href="#" class="lang-btn <?php echo $lang === 'en' ? 'active' : ''; ?>" data-lang="en">EN</a>
        <a href="#" class="lang-btn <?php echo $lang === 'np' ? 'active' : ''; ?>" data-lang="np">नेपाली</a>
      </div>
    </div>
  </div>
</header>

<style>
.fixed-header {
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  font-family: 'Poppins', sans-serif;
}

.header-content {
  max-width: 1400px;
  margin: 0 auto;
  padding: 15px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo-section {
  display: flex;
  align-items: center;
  flex: 0 0 auto;
}

.logo-section img {
  max-height: 50px;
  max-width: 200px;
  object-fit: contain;
}

.logo-text {
  font-weight: 700;
  font-size: 20px;
  color: #1a1a1a;
  letter-spacing: -0.5px;
}

.nav-menu {
  display: flex;
  gap: 30px;
  align-items: center;
  flex: 1;
  margin-left: 40px;
}

.nav-menu a {
  text-decoration: none;
  color: #555;
  font-size: 14px;
  font-weight: 500;
  transition: color 0.3s ease;
}

.nav-menu a:hover {
  color: #d41159;
}

.auth-buttons {
  display: flex;
  gap: 15px;
  align-items: center;
}

.auth-buttons a {
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.login-btn {
  color: #555;
}

.login-btn:hover {
  color: #d41159;
}

.register-btn {
  background: #d41159;
  color: #fff;
  padding: 6px 16px;
  border-radius: 4px;
}

.register-btn:hover {
  background: #a80d44;
}

.logout-btn {
  color: #d41159;
  font-weight: 600;
}

.logout-btn:hover {
  color: #a80d44;
}

.user-greeting {
  font-size: 13px;
  font-weight: 500;
  color: #666;
}

.language-switcher {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-left: 15px;
}

.lang-btn {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border: 1px solid #dee2e6;
  color: #495057;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
  text-transform: uppercase;
}

.lang-btn:hover {
  background: linear-gradient(135deg, #d41159 0%, #a80d44 100%);
  color: #fff;
  border-color: #d41159;
  transform: translateY(-1px);
}

.lang-btn.active {
  background: linear-gradient(135deg, #d41159 0%, #a80d44 100%);
  color: #fff;
  border-color: #d41159;
}

/* Add top padding to body to account for fixed header */
body {
  padding-top: 80px;
}

@media (max-width: 768px) {
  .nav-menu {
    display: none;
  }
  
  .header-content {
    flex-wrap: wrap;
  }
}
</style>