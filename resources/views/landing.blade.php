<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Management Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #4F46E5;
      --secondary-blue: #7C3AED;
      --accent-teal: #06B6D4;
      --text-dark: #1F2937;
      --text-light: #6B7280;
      --bg-light: #F8FAFC;
      --gradient-start: #EEF2FF;
      --gradient-end: #E0F2FE;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
      background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* Header/Navigation */
    .navbar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(79, 70, 229, 0.1);
      padding: 1rem 0;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      color: var(--primary-blue) !important;
      display: flex;
      align-items: center;
      gap: 0.7rem;
    }

    .brand-logo {
      width: 32px;
      height: 32px;
      background: var(--primary-blue);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.1rem;
    }

    .navbar-nav .nav-link {
      color: var(--text-light) !important;
      font-weight: 500;
      margin: 0 0.8rem;
      padding: 0.5rem 0 !important;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: var(--primary-blue) !important;
    }

    .btn-login {
      background: var(--primary-blue);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-login:hover {
      background: var(--secondary-blue);
      transform: translateY(-1px);
      box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
      color: white;
    }

    .institution-logo {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 50px;
      height: 50px;
      background: white;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      z-index: 1000;
    }

    /* Hero Section */
    .hero-section {
      padding: 6rem 0 4rem;
      text-align: center;
      position: relative;
      z-index: 10;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 1.5rem;
      line-height: 1.15;
    }

    .hero-title .highlight {
      background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-subtitle {
      font-size: 1.25rem;
      color: var(--text-light);
      margin-bottom: 2.5rem;
      font-weight: 400;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .tagline {
      font-size: 1rem;
      color: var(--text-light);
      margin-bottom: 3rem;
      font-style: italic;
      opacity: 0.8;
    }

    .cta-button {
      background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
      color: white;
      border: none;
      border-radius: 12px;
      padding: 1rem 2.5rem;
      font-weight: 600;
      font-size: 1.1rem;
      display: inline-flex;
      align-items: center;
      gap: 0.7rem;
      transition: all 0.3s ease;
      text-decoration: none;
      box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
    }

    .cta-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
      color: white;
    }

    /* Floating Icons */
    .floating-icon {
      position: absolute;
      width: 60px;
      height: 60px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      color: white;
      animation: float 6s ease-in-out infinite;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      z-index: 5;
    }

    .icon-users {
      background: linear-gradient(135deg, #10B981, #059669);
      top: 15%;
      left: 8%;
      animation-delay: 0s;
    }

    .icon-store {
      background: linear-gradient(135deg, #F59E0B, #D97706);
      top: 20%;
      right: 12%;
      animation-delay: 1s;
    }

    .icon-chart {
      background: linear-gradient(135deg, #06B6D4, #0891B2);
      bottom: 25%;
      left: 15%;
      animation-delay: 2s;
    }

    .icon-tag {
      background: linear-gradient(135deg, #EF4444, #DC2626);
      top: 50%;
      right: 8%;
      animation-delay: 3s;
    }

    .icon-shield {
      background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
      top: 35%;
      left: 20%;
      animation-delay: 1.5s;
    }

    .icon-settings {
      background: linear-gradient(135deg, #8B5CF6, #7C3AED);
      bottom: 35%;
      right: 20%;
      animation-delay: 2.5s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      25% { transform: translateY(-8px) rotate(1deg); }
      50% { transform: translateY(-15px) rotate(0deg); }
      75% { transform: translateY(-8px) rotate(-1deg); }
    }

    /* Demo Window */
    .demo-window {
      max-width: 900px;
      margin: 3rem auto 0;
      background: white;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      position: relative;
      z-index: 10;
    }

    .window-header {
      background: #F8FAFC;
      padding: 1rem 1.5rem;
      border-bottom: 1px solid #E5E7EB;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .window-dots {
      display: flex;
      gap: 0.4rem;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }

    .dot.red { background: #EF4444; }
    .dot.yellow { background: #F59E0B; }
    .dot.green { background: #10B981; }

    .url-bar {
      flex: 1;
      margin-left: 1rem;
      background: white;
      border: 1px solid #E5E7EB;
      border-radius: 6px;
      padding: 0.5rem 1rem;
      color: var(--text-light);
      font-size: 0.9rem;
    }

    .window-content {
      padding: 3rem 2rem;
      background: linear-gradient(135deg, #F8FAFC 0%, #EEF2FF 100%);
      min-height: 250px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dashboard-preview {
      text-align: center;
      color: var(--text-light);
    }

    .dashboard-icon {
      font-size: 4rem;
      background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 1rem;
    }

    /* Footer Info */
    .footer-info {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-top: 1px solid rgba(79, 70, 229, 0.1);
      padding: 1rem 0;
      z-index: 1000;
    }

    .footer-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      font-size: 0.9rem;
      color: var(--text-light);
    }

    .footer-links {
      display: flex;
      gap: 2rem;
      align-items: center;
    }

    .footer-links a {
      color: var(--text-light);
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .footer-links a:hover {
      color: var(--primary-blue);
    }

    .version-badge {
      background: var(--primary-blue);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .maintenance-notice {
      position: fixed;
      top: 80px;
      right: 20px;
      background: linear-gradient(135deg, #FEF3C7, #FDE68A);
      border-left: 4px solid #F59E0B;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      font-size: 0.85rem;
      color: #92400E;
      max-width: 300px;
      z-index: 1000;
      animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }

      .floating-icon {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
      }

      .hero-section {
        padding: 4rem 0 2rem;
      }

      .demo-window {
        margin: 2rem 1rem 0;
      }

      .navbar-nav {
        display: none;
      }

      .footer-content {
        flex-direction: column;
        text-align: center;
      }

      .footer-links {
        flex-direction: column;
        gap: 1rem;
      }

      .maintenance-notice {
        position: relative;
        top: auto;
        right: auto;
        margin: 1rem;
        max-width: none;
      }

      .institution-logo {
        position: relative;
        top: auto;
        right: auto;
        margin: 1rem auto;
      }
    }

    @media (max-width: 576px) {
      .floating-icon {
        display: none;
      }

      .hero-title {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <!-- Institution Logo -->
  <div class="institution-logo">
    <i class="fas fa-university" style="color: var(--primary-blue); font-size: 1.5rem;"></i>
  </div>

  <!-- Maintenance Notice -->
  <div class="maintenance-notice">
    <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
    <strong>Info:</strong> Sistem akan update setiap Minggu 01.00 WIB
  </div>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">
        <div class="brand-logo">
          <i class="fas fa-shield-alt"></i>
        </div>
        Admin Management Portal
      </a>

      <div class="navbar-nav ms-auto d-none d-lg-flex">
        <a class="nav-link" href="#">Home</a>
        <a class="nav-link" href="#">Features</a>
        <a class="nav-link" href="#">Dashboard</a>
        <a class="nav-link" href="#">Support</a>
      </div>

      <a href="{{ route('admin.login') }}" class="btn-login">
        <i class="fas fa-sign-in-alt"></i>
        Login
      </a>
    </div>
  </nav>

  <!-- Floating Icons -->
  <div class="floating-icon icon-users">
    <i class="fas fa-users"></i>
  </div>

  <div class="floating-icon icon-store">
    <i class="fas fa-store"></i>
  </div>

  <div class="floating-icon icon-chart">
    <i class="fas fa-chart-bar"></i>
  </div>

  <div class="floating-icon icon-tag">
    <i class="fas fa-tags"></i>
  </div>

  <div class="floating-icon icon-shield">
    <i class="fas fa-shield-alt"></i>
  </div>

  <div class="floating-icon icon-settings">
    <i class="fas fa-cog"></i>
  </div>

  <!-- Hero Section -->
  <div class="container">
    <div class="hero-section">
      <h1 class="hero-title">
        Where your <span class="highlight">data</span> turns<br>
        into <span class="highlight">dashboard</span> with a click
      </h1>



      <p class="hero-subtitle">
        Kelola User, Merchant, dan Promo dengan mudah dan efisien.
        Dari konsep hingga peluncuran dalam hitungan menit, bukan bulan.
      </p>

      <a href="{{ route('admin.login') }}" class="cta-button">
        <i class="fas fa-tachometer-alt"></i>
        Masuk Dashboard
      </a>

      <!-- Demo Window -->
      <div class="demo-window">
        <div class="window-header">
          <div class="window-dots">
            <div class="dot red"></div>
            <div class="dot yellow"></div>
            <div class="dot green"></div>
          </div>
          <div class="url-bar">admin.management.portal.com/dashboard</div>
        </div>
        <div class="window-content">
          <div class="dashboard-preview">
            <i class="fas fa-tachometer-alt dashboard-icon"></i>
            <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Admin Dashboard Preview</h4>
            <p>Powerful tools untuk mengelola semua aspek bisnis Anda</p>
            <div style="margin-top: 1.5rem; display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
              <span style="background: #EEF2FF; color: var(--primary-blue); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; font-weight: 500;">
                <i class="fas fa-users" style="margin-right: 0.5rem;"></i>User Management
              </span>
              <span style="background: #F0FDF4; color: #059669; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; font-weight: 500;">
                <i class="fas fa-store" style="margin-right: 0.5rem;"></i>Merchant Control
              </span>
              <span style="background: #FEF3C7; color: #D97706; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; font-weight: 500;">
                <i class="fas fa-tags" style="margin-right: 0.5rem;"></i>Promo Manager
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer Info -->
  <div class="footer-info">
    <div class="container">
      <div class="footer-content">
        <div>
          <span>Copyright © 2024 Admin Management Portal</span>
        </div>

        <div class="footer-links">
          <span class="version-badge">v1.0.0</span>
          <a href="#"><i class="fas fa-book"></i> Dokumentasi</a>
          <a href="#"><i class="fas fa-life-ring"></i> Helpdesk</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Enhanced entrance animations
    window.addEventListener('load', function() {
      const elements = [
        { el: document.querySelector('.hero-title'), delay: 200 },
        { el: document.querySelector('.tagline'), delay: 400 },
        { el: document.querySelector('.hero-subtitle'), delay: 600 },
        { el: document.querySelector('.cta-button'), delay: 800 },
        { el: document.querySelector('.demo-window'), delay: 1000 }
      ];

      elements.forEach(item => {
        if (item.el) {
          item.el.style.opacity = '0';
          item.el.style.transform = 'translateY(30px)';

          setTimeout(() => {
            item.el.style.transition = 'all 0.8s ease';
            item.el.style.opacity = '1';
            item.el.style.transform = 'translateY(0)';
          }, item.delay);
        }
      });
    });

    // Enhanced floating icon interactions
    document.querySelectorAll('.floating-icon').forEach(icon => {
      icon.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.15) translateY(-8px)';
        this.style.transition = 'transform 0.3s ease';
        this.style.boxShadow = '0 15px 40px rgba(0, 0, 0, 0.2)';
      });

      icon.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1) translateY(0)';
        this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
      });
    });

    // Parallax effect for floating icons
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const rate = scrolled * -0.3;

      document.querySelectorAll('.floating-icon').forEach((icon, index) => {
        const speed = 0.3 + index * 0.1;
        icon.style.transform = `translateY(${rate * speed}px)`;
      });
    });

    // Add subtle animation to CTA button
    const ctaButton = document.querySelector('.cta-button');
    if (ctaButton) {
      ctaButton.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px) scale(1.02)';
      });

      ctaButton.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    }

    // Smooth navbar background on scroll
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
      } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
      }
    });
  </script>
</body>
</html>
