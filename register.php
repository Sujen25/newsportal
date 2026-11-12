<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if (!$username || !$password) $err = "Username and password required.";
    else {
        // check exists
        $st = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $st->bind_param("s",$username);
        $st->execute();
        $st->store_result();
        if ($st->num_rows>0) $err = "Username already taken.";
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss",$username,$email,$hash);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $mysqli->insert_id;
                $_SESSION['username'] = $username;
                header('Location: index.php'); exit;
            } else $err = "Registration failed.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - News Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f5f5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: #333;
    }
    
    .header {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 15px 20px;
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
    
    .header-nav a {
      color: #555;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      margin-left: 30px;
      transition: color 0.3s ease;
    }
    
    .header-nav a:hover {
      color: #d41159;
    }
    
    .auth-link {
      color: #d41159 !important;
      font-weight: 600 !important;
    }
    
    .container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    
    .register-box {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
      padding: 40px;
    }
    
    .register-box h2 {
      font-size: 28px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 10px;
    }
    
    .register-box p {
      color: #666;
      font-size: 14px;
      margin-bottom: 30px;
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
      color: #333;
      font-size: 13px;
      font-weight: 500;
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
      width: 100%;
      padding: 11px;
      background: #d41159;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
      margin-top: 10px;
    }
    
    .submit-btn:hover {
      background: #a80d44;
    }
    
    .form-footer {
      margin-top: 24px;
      padding-top: 24px;
      border-top: 1px solid #eee;
      text-align: center;
      font-size: 13px;
      color: #666;
    }
    
    .form-footer a {
      color: #d41159;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    
    .form-footer a:hover {
      color: #a80d44;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <a href="index.php" class="logo-text">News Portal</a>
      <nav class="header-nav">
        <a href="index.php">Home</a>
        <a href="login.php" class="auth-link">Login</a>
      </nav>
    </div>
  </header>
  
  <!-- Register Form -->
  <div class="container">
    <div class="register-box">
      <h2>Create Account</h2>
      <p>Join us and stay updated with the latest news</p>
      
      <?php if ($err): ?>
        <div class="error-message"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>
      
      <form method="post">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Choose your username" required>
        </div>
        
        <div class="form-group">
          <label for="email">Email (Optional)</label>
          <input type="email" id="email" name="email" placeholder="your@email.com">
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Create a strong password" required>
        </div>
        
        <button type="submit" class="submit-btn">Register</button>
      </form>
      
      <div class="form-footer">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </div>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>
