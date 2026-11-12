<?php
require '../config.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $st = $mysqli->prepare("SELECT id, password, is_admin FROM users WHERE username=? LIMIT 1");
    $st->bind_param("s",$username);
    $st->execute();
    $res = $st->get_result();
    if ($row = $res->fetch_assoc()) {
        if ($row['is_admin'] && password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $username;
            header('Location: dashboard.php'); exit;
        } else $err = "Invalid admin credentials.";
    } else $err = "Invalid admin credentials.";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login - News Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: #333;
    }
    
    .header {
      background: #000;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
      padding: 15px 20px;
      border-bottom: 1px solid #333;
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
      color: #fff;
      text-decoration: none;
    }
    
    .header-nav a {
      color: #ccc;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      margin-left: 30px;
      transition: color 0.3s ease;
    }
    
    .header-nav a:hover {
      color: #fff;
    }
    
    .auth-link {
      color: #fff !important;
      font-weight: 600 !important;
    }
    
    .container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    
    .login-box {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
      width: 100%;
      max-width: 420px;
      padding: 40px;
      border: 1px solid #e0e0e0;
    }
    
    .login-box h2 {
      font-size: 28px;
      font-weight: 700;
      color: #000;
      margin-bottom: 10px;
      text-align: center;
    }
    
    .login-box p {
      color: #666;
      font-size: 14px;
      margin-bottom: 30px;
      text-align: center;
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
      margin-bottom: 18px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #000;
      font-size: 13px;
      font-weight: 600;
    }
    
    .form-group input {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }
    
    .form-group input:focus {
      outline: none;
      border-color: #000;
      box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
      background: #fff;
    }
    
    .submit-btn {
      width: 100%;
      padding: 14px;
      background: #000;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .submit-btn:hover {
      background: #333;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <a href="../index.php" class="logo-text">News Portal - Admin</a>
    </div>
  </header>
  
  <!-- Login Form -->
  <div class="container">
    <div class="login-box">
      <h2>Admin Login</h2>
      <p>Secure admin access to manage news content</p>
      
      <?php if ($err): ?>
        <div class="error-message"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>
      
      <form method="post">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Enter admin username" required>
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter admin password" required>
        </div>
        
        <button type="submit" class="submit-btn">Login as Admin</button>
      </form>
    </div>
  </div>
</body>
</html>
