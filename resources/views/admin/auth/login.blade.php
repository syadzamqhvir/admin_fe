<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      overflow: hidden;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #4ecdc4 100%);
      position: relative;
    }

    .background-shapes {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }

    .shape {
      position: absolute;
      border-radius: 50% 40% 60% 30%;
      opacity: 0.1;
      animation: float 15s ease-in-out infinite;
    }

    .shape:nth-child(1) {
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.1);
      top: 10%;
      left: -10%;
      animation-delay: 0s;
    }

    .shape:nth-child(2) {
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.08);
      top: 60%;
      right: -5%;
      animation-delay: -5s;
    }

    .shape:nth-child(3) {
      width: 150px;
      height: 150px;
      background: rgba(255, 255, 255, 0.06);
      bottom: 20%;
      left: 20%;
      animation-delay: -10s;
    }

    .shape:nth-child(4) {
      width: 400px;
      height: 400px;
      background: rgba(78, 205, 196, 0.1);
      top: -20%;
      right: 10%;
      animation-delay: -7s;
    }

    .decorative-elements {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 2;
    }

    .chevron {
      position: absolute;
      color: rgba(255, 255, 255, 0.1);
      font-size: 24px;
    }

    .chevron:nth-child(1) {
      top: 15%;
      left: 8%;
      animation: pulse 3s ease-in-out infinite;
    }

    .chevron:nth-child(2) {
      bottom: 20%;
      right: 15%;
      animation: pulse 3s ease-in-out infinite 1s;
    }

    .dots {
      position: absolute;
      width: 100px;
      height: 50px;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><circle cx="2" cy="2" r="1" fill="rgba(255,255,255,0.2)"/><circle cx="6" cy="2" r="1" fill="rgba(255,255,255,0.2)"/><circle cx="10" cy="2" r="1" fill="rgba(255,255,255,0.2)"/></svg>') repeat;
      top: 25%;
      right: 20%;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
      50% { transform: translateY(-30px) rotate(180deg) scale(1.1); }
    }

    @keyframes pulse {
      0%, 100% { opacity: 0.1; transform: scale(1); }
      50% { opacity: 0.3; transform: scale(1.2); }
    }

    .login-container {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      z-index: 10;
      position: relative;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      padding: 0;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
      width: 900px;
      max-width: 95vw;
      height: 550px;
      max-height: 90vh;
      display: flex;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .left-section::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="30" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/><circle cx="25" cy="25" r="10" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="0.5"/></svg>') repeat;
      animation: float 25s linear infinite;
    }

    .logo {
      position: absolute;
      top: 30px;
      left: 30px;
      display: flex;
      align-items: center;
      gap: 10px;
      color: white;
      font-weight: 600;
      z-index: 3;
    }

    .logo-icon {
      width: 12px;
      height: 12px;
      background: white;
      border-radius: 50%;
    }

    .welcome-content {
      text-align: left;
      color: white;
      z-index: 2;
      max-width: 300px;
      padding-left: 40px;
    }

    .welcome-title {
      font-size: 48px;
      font-weight: 300;
      margin-bottom: 20px;
      line-height: 1.1;
    }

    .welcome-subtitle {
      font-size: 16px;
      opacity: 0.8;
      line-height: 1.5;
    }

    .right-section {
      flex: 1;
      padding: 60px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: rgba(248, 249, 252, 0.9);
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #666;
      font-size: 14px;
      font-weight: 500;
    }

    .form-control {
      width: 100%;
      padding: 15px 20px;
      border: 2px solid #e1e8ed;
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: white;
    }

    .form-control:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-size: 14px;
    }

    .remember-me {
      display: flex;
      align-items: center;
      color: #666;
    }

    .remember-me input {
      margin-right: 8px;
      accent-color: #667eea;
    }

    .forgot-password {
      color: #667eea;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .forgot-password:hover {
      color: #764ba2;
    }

    .button-group {
      display: flex;
      gap: 15px;
      margin-bottom: 30px;
    }

    .btn {
      flex: 1;
      padding: 15px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-login {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-signup {
      background: transparent;
      border: 2px solid #e1e8ed !important;
      color: #666;
    }

    .btn-signup:hover {
      border-color: #667eea !important;
      color: #667eea;
    }

    .social-section {
      text-align: center;
    }

    .social-text {
      color: #999;
      font-size: 12px;
      margin-bottom: 15px;
      letter-spacing: 1px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 12px;
    }

    .social-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-decoration: none;
      transition: transform 0.3s ease;
      font-size: 16px;
    }

    .social-icon:hover {
      transform: translateY(-2px);
    }

    .facebook { background: #3b5998; }
    .twitter { background: #1da1f2; }
    .instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }

    .floating-buttons {
      position: fixed;
      bottom: 30px;
      left: 30px;
      z-index: 20;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .floating-btn {
      width: 50px;
      height: 50px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .floating-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    .floating-btn i {
      font-size: 18px;
      color: #667eea;
    }

    @media (max-width: 768px) {
      .login-card {
        flex-direction: column;
        height: auto;
        width: 95vw;
      }

      .left-section {
        height: 200px;
      }

      .welcome-title {
        font-size: 32px;
      }

      .right-section {
        padding: 30px 25px;
      }

      .button-group {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="background-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <div class="decorative-elements">
    <div class="chevron">
      <i class="fas fa-chevron-down"></i>
      <i class="fas fa-chevron-down"></i>
      <i class="fas fa-chevron-down"></i>
    </div>
    <div class="chevron">
      <i class="fas fa-chevron-up"></i>
      <i class="fas fa-chevron-up"></i>
      <i class="fas fa-chevron-up"></i>
    </div>
    <div class="dots"></div>
  </div>

  <div class="login-container">
    <div class="login-card">
      <!-- Left Section -->
      <div class="left-section">
        <div class="logo">
          <div class="logo-icon"></div>
          <span>UPAY</span>
        </div>
        <div class="welcome-content">
          <h1 class="welcome-title">Hello,<br>welcome</h1>
          <p class="welcome-subtitle">It's time to manage user, merchant, and promotion data ! </p>
        </div>
      </div>

      <!-- Right Section -->
      <div class="right-section">
        <form action="{{ route('admin.dashboard') }}" method="GET">
          <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" class="form-control" placeholder="name@gmail.com" required>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" class="form-control" placeholder="••••••••••••" required>
          </div>

          <div class="form-options">
            <label class="remember-me">
              <input type="checkbox" id="remember">
              Remember me
            </label>
            <a href="#" class="forgot-password">Forgot password?</a>
          </div>

          <div class="button-group">
            <button type="submit" class="btn btn-login">Login</button>

          </div>
        </form>

        <div class="social-section">
          <p class="social-text">FOLLOW</p>
          <div class="social-icons">
            <a href="#" class="social-icon facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-icon twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-icon instagram">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="floating-buttons">
    <button class="floating-btn">
      <i class="fas fa-external-link-alt"></i>
    </button>
    <button class="floating-btn">
      <i class="fas fa-sync-alt"></i>
    </button>
  </div>
</body>
</html>
