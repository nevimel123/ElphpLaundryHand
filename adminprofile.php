<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile - LaundryHand</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
    .bubble:nth-child(odd) { animation-delay: -2s; }
    .bubble:nth-child(even) { animation-delay: -4s; }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    .bubble-1 { width: 80px; height: 80px; top: 20%; left: 10%; }
    .bubble-2 { width: 120px; height: 120px; top: 60%; left: 5%; }
    .bubble-3 { width: 60px; height: 60px; top: 40%; right: 15%; }
    .bubble-4 { width: 100px; height: 100px; top: 70%; right: 20%; }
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
    .profile-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      border: none;
      position: relative;
      z-index: 10;
      max-width: 400px;
      margin: 40px auto;
      padding: 40px 30px;
    }
    .profile-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 20px;
      border: 4px solid #4a90e2;
      background: #eaf6ff;
    }
    .profile-info h3 {
      margin-bottom: 10px;
      color: #357abd;
    }
    .profile-info p {
      margin-bottom: 5px;
      color: #555;
    }
    .edit-btn {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="bubble bubble-1"></div>
  <div class="bubble bubble-2"></div>
  <div class="bubble bubble-3"></div>
  <div class="bubble bubble-4"></div>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="admindashboard.html">
        <i class="fas fa-tshirt"></i> LaundryHand
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="admindashboard.html">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="login.html">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container">
    <div class="profile-card text-center">
      <img src="https://play-lh.googleusercontent.com/ACxlXnn_o1AmwiiWj-Gs2TUdTx27asctBFC8PXOKSP8mIyOLgQmuuCLZ80tPetZnPIY" alt="Admin Avatar" class="profile-avatar">
      <div class="profile-info">
        <h3 id="adminName">Gloribel Aguipo</h3>
        <p id="adminEmail">belle@gmail.com</p>
        <p><span class="badge bg-primary">Admin</span></p>
      </div>
      <button class="btn btn-primary edit-btn" onclick="editProfile()"><i class="fas fa-edit"></i> Edit Profile</button>
    </div>
  </div>
  <script>
    // Example: Load admin info from localStorage
    let accounts = JSON.parse(localStorage.getItem("accounts")) || [];
    let admin = accounts.find(acc => acc.role === "admin") || { username: "Gloribel Aguipo", email: "belle@gmail.com" };
    document.getElementById("adminName").textContent = admin.username;
    document.getElementById("adminEmail").textContent = admin.email;
    function editProfile() {
    }
  </script>
</body>
</html>
