<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LaundryHand - Complete Laundry Solution</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Add Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    .bubble {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: float 6s ease-in-out infinite;
    }

    .bubble:nth-child(odd) {
      animation-delay: -2s;
    }

    .bubble:nth-child(even) {
      animation-delay: -4s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .bubble-1 { width: 80px; height: 80px; top: 20%; left: 10%; }
    .bubble-2 { width: 120px; height: 120px; top: 60%; left: 5%; }
    .bubble-3 { width: 60px; height: 60px; top: 40%; right: 15%; }
    .bubble-4 { width: 100px; height: 100px; top: 70%; right: 20%; }
    .bubble-5 { width: 90px; height: 90px; top: 30%; left: 70%; }
    .bubble-6 { width: 70px; height: 70px; bottom: 20%; left: 20%; }
    .bubble-7 { width: 110px; height: 110px; bottom: 15%; right: 10%; }

    .navbar {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      color: white !important;
      display: flex;
      align-items: center;
    }
    .navbar-brand i {
      margin-right: 8px;
    }

    .navbar-nav .nav-link {
      color: white !important;
      margin: 0 10px;
    }

    .navbar-nav .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }

    .hero-section {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      margin-top: 50px;
      position: relative;
      z-index: 10;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
      z-index: 10;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .btn-primary {
      background: #4a90e2;
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: #357abd;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(74, 144, 226, 0.3);
    }
  </style>
</head>
<body>
  <!-- Floating Bubbles -->
  <div class="bubble bubble-1"></div>
  <div class="bubble bubble-2"></div>
  <div class="bubble bubble-3"></div>
  <div class="bubble bubble-4"></div>
  <div class="bubble bubble-5"></div>
  <div class="bubble bubble-6"></div>
  <div class="bubble bubble-7"></div>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.html">
        <i class="fas fa-tshirt"></i> LaundryHand
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="landingpage.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="register.html">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <!-- Hero Section -->
    <div class="hero-section text-center p-5">
      <h1 class="display-4 fw-bold text-primary mb-3">Welcome to LaundryHand</h1>
      <p class="lead text-muted mb-4">Track your laundry orders, check details, and stay updated in real time.</p>
      <a href="register.html" class="btn btn-primary btn-lg">Get Started</a>
    </div>

    <!-- Features Section -->
    <div class="row mt-5 mb-5">
      <div class="col-md-4 mb-4">
        <div class="card feature-card h-100">
          <div class="card-body text-center p-4">
            <h5 class="card-title text-primary fw-bold">Real-Time Updates</h5>
            <p class="card-text text-muted">Know your laundry status anytime, anywhere.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card feature-card h-100">
          <div class="card-body text-center p-4">
            <h5 class="card-title text-primary fw-bold">Transparent Billing</h5>
            <p class="card-text text-muted">View exact details of weight, soap, and fabric conditioner used.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card feature-card h-100">
          <div class="card-body text-center p-4">
            <h5 class="card-title text-primary fw-bold">Easy Access</h5>
            <p class="card-text text-muted">Login and check your laundry updates on any device.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>