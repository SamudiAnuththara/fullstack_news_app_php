<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../auth/signin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern Form with News</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="../asset/css/useradd.css" rel="stylesheet"/>
</head>
<body>
  <div class="container">
    
    <!-- Form Section -->
    <div class="form-section">
      <div class="form-header">
        <h2><i class="fas fa-user-plus"></i> Add User</h2>
        <p>Keep remeber the role</p>
      </div>
      
      <form action="../actions/admin/userhandler.inc.php" method="post">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" name="username" class="form-control" id="username" required>
        </div>
        
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" class="form-control" id="email" required>
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" class="form-control" id="password" required>
        </div>
        
        <div class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" required>
        </div>
        
        <div class="form-group">
          <label for="role">Role</label>
          <select class="form-control" name="role" id="role" required>
            <option value="">Select Role</option>
            <option value="ADMIN">ADMIN</option>
            <option value="USER">USER</option>
          </select>
        </div>
        
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-rocket"></i> Create User
        </button>
      </form>
      
      <a href="../admin.php" class="btn btn-secondary">
        <i class="fas fa-shield-alt"></i> Admin Dashboard
      </a>
    </div>
    
    <!-- News Section -->
    <div class="news-section">
      <div class="news-header">
        <h2>Latest News</h2>
        <div class="news-badge">Live</div>
      </div>
      
      <div class="news-card">

        <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80" class="news-image" alt="Breaking News">
        <div class="news-content">
          <div class="news-category">Breaking News</div>
          <h3 class="news-title">Global Technology Summit Announces Revolutionary AI Breakthrough</h3>
          <p class="news-summary">Industry leaders reveal groundbreaking advancements in artificial intelligence that promise to transform multiple sectors including healthcare, finance, and education.</p>
        </div>
      </div>
      
      <div class="news-card">
        <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80" class="news-image" alt="Market News">
        <div class="news-content">
          <div class="news-category">Market Watch</div>
          <h3 class="news-title">Stock Markets Reach Record Highs Amid Economic Recovery</h3>
          <p class="news-summary">Major stock indices continue their upward trajectory as investors show confidence in the ongoing economic recovery and corporate earnings reports.</p>

        </div>
      </div>
      
      <div class="news-card">
        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2344&q=80" class="news-image" alt="Science News">
        <div class="news-content">
          <div class="news-category">Science</div>
          <h3 class="news-title">NASA Announces New Space Exploration Mission to Mars</h3>
          <p class="news-summary">The space agency unveils ambitious plans for the next generation of Mars exploration, featuring advanced robotics and potential human missions.</p>

        </div>
      </div>
      
      <div class="news-card">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2426&q=80" class="news-image" alt="Business News">
        <div class="news-content">
          <div class="news-category">Business</div>
          <h3 class="news-title">Renewable Energy Sector Experiences Unprecedented Growth</h3>
          <p class="news-summary">Clean energy investments surge as governments worldwide commit to ambitious carbon neutrality goals and sustainable development initiatives.</p>

        </div>
      </div>
      
    </div>
  </div>
</body>
</html>