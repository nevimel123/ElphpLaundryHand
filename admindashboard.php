<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LaundryHand - Admin Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- Add Font Awesome for Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* Floating bubbles */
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

    /* Navbar */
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

    /* Dashboard card */
    .dashboard-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      border: none;
      position: relative;
      z-index: 10;
    }
  </style>
</head>
<body>
  <!-- Floating Bubbles -->
  <div class="bubble bubble-1"></div>
  <div class="bubble bubble-2"></div>
  <div class="bubble bubble-3"></div>
  <div class="bubble bubble-4"></div>

  <nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="landingpage.html">
      <i class="fas fa-tshirt"></i> LaundryHand
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="customerdashboard.html">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="adminprofile.html">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.html">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

  <!-- Admin Dashboard -->
  <div class="container">
    <div class="dashboard-card text-center p-5 mt-4">
      <h1 class="display-5 fw-bold text-primary mb-3">Admin Dashboard</h1>
      <p class="lead text-muted">Manage all laundry orders and customers</p>
        <div class="mt-4">
          <button id="ordersBtn" class="btn btn-primary me-2"><i class="fas fa-list"></i> Orders</button>
          <button id="usersBtn" class="btn btn-secondary"><i class="fas fa-users"></i> User List</button>
        </div>
    </div>
  </div>

  <div class="container py-5">
    <div id="ordersSection">
      <table class="table table-bordered table-striped" id="ordersTable">
        <thead class="table-dark">
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Weight (kg)</th>
            <th>Soap</th>
            <th>Fabric Conditioner</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          
        </tbody>
      </table>
    </div>
    <div id="usersSection" style="display:none;">
      <h2 class="mb-3 text-white">Registered Accounts</h2>
      <table class="table table-bordered table-striped" id="accountsTable">
        <thead class="table-dark">
          <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
              <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Accounts will be rendered here -->
        </tbody>
      </table>
  <!-- User Details Modal -->
  <div class="modal fade" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius:20px;">
        <div class="modal-header" style="border-bottom:none;">
          <h5 class="modal-title" id="userDetailsModalLabel">User Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="userDetailsBody" style="background:rgba(255,255,255,0.95); border-radius:15px;">
          <!-- User details will be rendered here -->
        </div>
        <div class="modal-footer" style="border-top:none;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
    </div>
  </div>

  <script>
    // Load orders from localStorage or use sample data
    let orders = JSON.parse(localStorage.getItem("orders")) || [
      { id: "LH1001", customer: "John Doe", weight: 3.5, soap: "Tide", fabcon: "Downy", status: "Pending" },
      { id: "LH1002", customer: "Jane Smith", weight: 5.2, soap: "Ariel", fabcon: "Comfort", status: "In-Progress" }
    ];

    function saveOrders() {
      localStorage.setItem("orders", JSON.stringify(orders));
    }

    function renderOrders() {
      const tbody = document.querySelector("#ordersTable tbody");
      tbody.innerHTML = "";

      orders.forEach((order, index) => {
        const row = document.createElement("tr");

        row.innerHTML = `
          <td>${order.id}</td>
          <td>${order.customer}</td>
          <td>${order.weight}</td>
          <td>${order.soap}</td>
          <td>${order.fabcon}</td>
          <td class="status-cell">${order.status}</td>
          <td>
            <button class="btn btn-sm btn-primary edit-btn" data-index="${index}">Edit</button>
            <button class="btn btn-sm btn-danger delete-btn" data-index="${index}">Delete</button>
          </td>
        `;

        tbody.appendChild(row);
      });

      attachEventListeners();
    }

    function attachEventListeners() {
      document.querySelectorAll(".edit-btn").forEach(btn => {
        btn.addEventListener("click", function () {
          const index = this.dataset.index;
          const row = this.closest("tr");
          const statusCell = row.querySelector(".status-cell");

          statusCell.innerHTML = `
            <select class="form-select form-select-sm status-select">
              <option value="Pending">Pending</option>
              <option value="In-Progress">In-Progress</option>
              <option value="Ready to pick up">Ready to pick up</option>
              <option value="Picked up">Picked up</option>
            </select>
            <button class="btn btn-sm btn-success save-btn mt-1">Save</button>
          `;

          const select = statusCell.querySelector(".status-select");
          select.value = orders[index].status;

          statusCell.querySelector(".save-btn").addEventListener("click", function () {
            const newStatus = select.value;
            orders[index].status = newStatus;
            saveOrders();
            renderOrders();
          });
        });
      });

      document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", function () {
          const index = this.dataset.index;
          if (confirm("Are you sure you want to delete this order?")) {
            orders.splice(index, 1);
            saveOrders();
            renderOrders();
          }
        });
      });
    }

    // Initial render
    renderOrders();

    // Load accounts from localStorage or use sample data
    let accounts = JSON.parse(localStorage.getItem("accounts")) || [
      { username: "gjoy", email: "gjoy@laundryhand.com", role: "customer" },
      { username: "keish", email: "sha@example.com", role: "customer" },
      { username: "nev", email: "vi@example.com", role: "customer" },
      { username: "bel", email: "joy@example.com", role: "customer" }
    ];

    function renderAccounts() {
      const tbody = document.querySelector("#accountsTable tbody");
      tbody.innerHTML = "";
      accounts.forEach((account, idx) => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${account.username}</td>
          <td>${account.email}</td>
          <td>${account.role}</td>
          <td><button class="btn btn-info btn-sm view-details-btn" data-index="${idx}"><i class="fas fa-eye"></i> View Details</button></td>
        `;
        tbody.appendChild(row);
      });

      // Attach event listeners for view details buttons
      document.querySelectorAll('.view-details-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const index = this.dataset.index;
          const parentRow = this.closest('tr');
          // Remove any existing details row
          if (parentRow.nextSibling && parentRow.nextSibling.classList && parentRow.nextSibling.classList.contains('details-row')) {
            parentRow.nextSibling.remove();
            return;
          }
          // Remove other open details rows
          document.querySelectorAll('.details-row').forEach(r => r.remove());
          // Hardcoded details for demonstration
          const details = [
            {
              name: 'Grace Joy',
              contact: '09123456789',
              address: '123 Main St, City',
              registered: '2025-01-10',
              orders: [
                { id: 'LH1001', status: 'Pending', weight: 3.5, soap: 'Tide', fabcon: 'Downy' }
              ]
            },
            {
              name: 'Keisha',
              contact: '09987654321',
              address: '456 Elm St, City',
              registered: '2025-02-15',
              orders: [
                { id: 'LH1002', status: 'In-Progress', weight: 5.2, soap: 'Ariel', fabcon: 'Comfort' }
              ]
            },
            {
              name: 'Nev',
              contact: '09112223344',
              address: '789 Oak St, City',
              registered: '2025-03-20',
              orders: []
            },
            {
              name: 'Bel',
              contact: '09223334455',
              address: '321 Pine St, City',
              registered: '2025-04-05',
              orders: [
                { id: 'LH1003', status: 'Ready to pick up', weight: 4.0, soap: 'Surf', fabcon: 'Downy' }
              ]
            }
          ];
          const userDetail = details[index] || details[0];
          let detailRow = document.createElement('tr');
          detailRow.className = 'details-row';
          detailRow.innerHTML = `<td colspan="4">
            <div class="card card-body mb-2" style="background:rgba(74,144,226,0.07); border-radius:12px;">
              <strong>Name:</strong> ${userDetail.name}<br>
              <strong>Contact:</strong> ${userDetail.contact}<br>
              <strong>Address:</strong> ${userDetail.address}<br>
              <strong>Registered:</strong> ${userDetail.registered}<br>
              <strong>Orders:</strong>
              <div class="table-responsive">
                <table class="table table-sm table-bordered mt-2">
                  <thead><tr><th>Order ID</th><th>Status</th><th>Weight</th><th>Soap</th><th>Fabcon</th></tr></thead>
                  <tbody>
                    ${userDetail.orders.length > 0 ? userDetail.orders.map(o => `<tr><td>${o.id}</td><td>${o.status}</td><td>${o.weight}</td><td>${o.soap}</td><td>${o.fabcon}</td></tr>`).join('') : '<tr><td colspan="5">No orders found.</td></tr>'}
                  </tbody>
                </table>
              </div>
            </div>
          </td>`;
          parentRow.parentNode.insertBefore(detailRow, parentRow.nextSibling);
        });
      });
    }

    function showUserDetails(index) {
      const user = accounts[index];
      // Find orders for this user
      const userOrders = orders.filter(order => order.customer === user.username || order.customer === user.email);
      let detailsHtml = `
        <div class="card shadow-sm border-0" style="border-radius:15px;">
          <div class="card-body text-center">
            <div class="mb-3">
              <i class="fas fa-user-circle fa-3x text-primary"></i>
            </div>
            <h5 class="card-title mb-1">${user.username}</h5>
            <p class="mb-1"><strong>Email:</strong> ${user.email}</p>
            <p class="mb-1"><strong>Role:</strong> <span class="badge bg-primary">${user.role}</span></p>
            <p class="mb-1"><strong>Contact:</strong> ${user.contact || 'N/A'}</p>
            <p class="mb-1"><strong>Address:</strong> ${user.address || 'N/A'}</p>
            <p class="mb-1"><strong>Registered:</strong> ${user.registeredDate || 'N/A'}</p>
            <hr>
            <h6 class="mb-2">Orders</h6>
            <div class="table-responsive">
              <table class="table table-sm table-bordered">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Status</th>
                    <th>Weight (kg)</th>
                    <th>Soap</th>
                    <th>Fabric Conditioner</th>
                  </tr>
                </thead>
                <tbody>
      `;
      if (userOrders.length > 0) {
        userOrders.forEach(order => {
          detailsHtml += `
            <tr>
              <td>${order.id}</td>
              <td><span class="badge bg-info">${order.status}</span></td>
              <td>${order.weight}</td>
              <td>${order.soap}</td>
              <td>${order.fabcon}</td>
            </tr>
          `;
        });
      } else {
        detailsHtml += '<tr><td colspan="5">No orders found.</td></tr>';
      }
      detailsHtml += '</tbody></table></div></div></div>';
      document.getElementById('userDetailsBody').innerHTML = detailsHtml;
      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('userDetailsModal'));
      modal.show();
    }

    renderAccounts();

    // Tab button logic
    document.getElementById("ordersBtn").addEventListener("click", function() {
      document.getElementById("ordersSection").style.display = "block";
      document.getElementById("usersSection").style.display = "none";
      this.classList.add("btn-primary");
      this.classList.remove("btn-secondary");
      document.getElementById("usersBtn").classList.add("btn-secondary");
      document.getElementById("usersBtn").classList.remove("btn-primary");
    });
    document.getElementById("usersBtn").addEventListener("click", function() {
      document.getElementById("ordersSection").style.display = "none";
      document.getElementById("usersSection").style.display = "block";
      this.classList.add("btn-primary");
      this.classList.remove("btn-secondary");
      document.getElementById("ordersBtn").classList.add("btn-secondary");
      document.getElementById("ordersBtn").classList.remove("btn-primary");
    });
  </script>
</body>
</html>