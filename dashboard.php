<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TailPanel Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Manrope -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-blue: #3758f9;
            --bg-light: #f8f9fc;
            --sidebar-active-bg: #f0f4ff;
        }
        body {
            font-family: 'Manrope', sans-serif;
            background-color: var(--bg-light);
            color: #1a1d1f;
            overflow-x: hidden;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            font-size: 20px;
        }

        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            border-right: 1px solid #e6e8ec;
            z-index: 1050;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-box {
            width: 32px;
            height: 32px;
            background-color: var(--primary-blue);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 18px;
        }
        .logo-text {
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.5px;
        }
        .nav-link {
            padding: 12px 24px;
            color: #6f767e;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 0;
            transition: all 0.2s;
            text-decoration: none;
        }
        .nav-link:hover {
            color: var(--primary-blue);
            background-color: var(--sidebar-active-bg);
        }
        .nav-link.active {
            color: var(--primary-blue) !important;
            background-color: var(--sidebar-active-bg);
            border-radius: 0 12px 12px 0;
            margin-right: 12px;
        }
        .nav-link.has-arrow::after {
            content: 'expand_more';
            font-family: 'Material Symbols Outlined';
            margin-left: auto;
            font-size: 18px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 24px;
            border-top: 1px solid #e6e8ec;
        }
        .user-profile-sm {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .user-info-sm .name {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 0;
        }
        .user-info-sm .email {
            font-size: 12px;
            color: #6f767e;
            margin-bottom: 0;
        }

        /* Topbar Styles */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s;
        }
        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e6e8ec;
            display: flex;
            align-items: center;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .search-container {
            position: relative;
            max-width: 400px;
            width: 100%;
        }
        .search-input {
            background-color: #f4f4f4;
            border: none;
            border-radius: 12px;
            padding: 10px 16px 10px 44px;
            font-size: 14px;
            width: 100%;
        }
        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6f767e;
        }
        .search-shortcut {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            border: 1px solid #e6e8ec;
            border-radius: 6px;
            padding: 2px 6px;
            font-size: 11px;
            color: #6f767e;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .icon-btn {
            color: #6f767e;
            position: relative;
            cursor: pointer;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff4d4f;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }
        .user-profile-top {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 20px;
            border-left: 1px solid #e6e8ec;
        }

        /* Main Content Styles */
        .breadcrumb {
            font-size: 14px;
            color: #6f767e;
            margin-bottom: 16px;
        }
        .breadcrumb-item + .breadcrumb-item::before {
            content: 'keyboard_arrow_right';
            font-family: 'Material Symbols Outlined';
            font-size: 16px;
            vertical-align: middle;
            color: #6f767e;
        }
        .page-title {
            font-weight: 800;
            font-size: 32px;
            margin-bottom: 8px;
        }
        .page-subtitle {
            color: #6f767e;
            margin-bottom: 32px;
        }

        /* Metric Cards */
        .card {
            background: white;
            border: 1px solid #e6e8ec;
            border-radius: 16px;
            padding: 24px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .metric-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        .metric-label {
            color: #6f767e;
            font-size: 14px;
            font-weight: 600;
        }
        .metric-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .bg-light-green { background-color: #e8fff3; color: #3cd278; }
        .bg-light-red { background-color: #fff0f0; color: #ff4d4f; }

        .metric-value {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .metric-trend {
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .trend-up { color: #3cd278; background: #e8fff3; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
        .trend-down { color: #ff4d4f; background: #fff0f0; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
        .vs-text { color: #6f767e; font-weight: 500; }

        /* Chart Styles */
        .chart-card {
            height: 100%;
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .chart-title {
            font-size: 18px;
            font-weight: 700;
        }

        @media (max-width: 992px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">T</div>
            <span class="logo-text">TailPanel</span>
            <button class="btn d-lg-none ms-auto" onclick="document.getElementById('sidebar').classList.remove('show')">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="nav flex-column mt-2">
            <a class="nav-link active" href="#"><span class="material-symbols-outlined">grid_view</span> Dashboard</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">analytics</span> Analytics</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">group</span> User Management</a>
            <a class="nav-link has-arrow" href="#"><span class="material-symbols-outlined">auto_awesome</span> Showcase</a>
            <a class="nav-link has-arrow" href="#"><span class="material-symbols-outlined">shopping_cart</span> E-Commerce</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">show_chart</span> Charts</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">table_chart</span> Tables</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">description</span> Forms</a>
            <a class="nav-link" href="#"><span class="material-symbols-outlined">layers</span> UI Elements</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-profile-sm">
                <div class="avatar-sm">AS</div>
                <div class="user-info-sm">
                    <p class="name">Admin User</p>
                    <p class="email">admin@tailpanel.com</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div id="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <button class="btn d-lg-none me-3" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="search-container d-none d-md-block">
                <span class="material-symbols-outlined search-icon">search</span>
                <input type="text" class="search-input" placeholder="Search...">
                <div class="search-shortcut">
                    <span style="font-size: 14px;">⌘</span> K
                </div>
            </div>

            <div class="topbar-right">
                <div class="icon-btn d-none d-sm-block">
                    <span class="material-symbols-outlined">monitor</span>
                </div>
                <div class="icon-btn">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="notification-badge">2</span>
                </div>
                <div class="user-profile-top">
                    <div class="avatar-sm" style="width: 32px; height: 32px; font-size: 14px;">AS</div>
                    <div class="user-info-sm d-none d-lg-block">
                        <p class="name">Admin User</p>
                        <p class="email" style="font-size: 11px;">admin@example.com</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 p-lg-5">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted"><span class="material-symbols-outlined" style="font-size: 18px;">home</span></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>

            <h1 class="page-title">Dashboard Overview</h1>
            <p class="page-subtitle">Welcome back! Here's what's happening with your business today.</p>

            <!-- Metric Cards Grid -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="metric-header">
                            <span class="metric-label">Total Revenue</span>
                            <div class="metric-icon bg-light-green">
                                <span class="material-symbols-outlined">attach_money</span>
                            </div>
                        </div>
                        <div class="metric-value">$45,231.89</div>
                        <div class="metric-trend">
                            <span class="trend-up"><span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span> 20.1%</span>
                            <span class="vs-text">vs last month</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="metric-header">
                            <span class="metric-label">Active Users</span>
                            <div class="metric-icon bg-light-green">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                        </div>
                        <div class="metric-value">2,350</div>
                        <div class="metric-trend">
                            <span class="trend-up"><span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span> 15.3%</span>
                            <span class="vs-text">vs last month</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="metric-header">
                            <span class="metric-label">Total Orders</span>
                            <div class="metric-icon bg-light-red">
                                <span class="material-symbols-outlined">shopping_cart</span>
                            </div>
                        </div>
                        <div class="metric-value">1,234</div>
                        <div class="metric-trend">
                            <span class="trend-down"><span class="material-symbols-outlined" style="font-size: 14px;">trending_down</span> 4.2%</span>
                            <span class="vs-text">vs last month</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card metric-card">
                        <div class="metric-header">
                            <span class="metric-label">Conversion Rate</span>
                            <div class="metric-icon bg-light-green">
                                <span class="material-symbols-outlined">show_chart</span>
                            </div>
                        </div>
                        <div class="metric-value">3.42%</div>
                        <div class="metric-trend">
                            <span class="trend-up"><span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span> 8.7%</span>
                            <span class="vs-text">vs last month</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4">
                <div class="col-12 col-xl-6">
                    <div class="card chart-card">
                        <div class="chart-header">
                            <h2 class="chart-title">Revenue Overview</h2>
                        </div>
                        <div class="chart-body">
                            <canvas id="revenueChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="card chart-card">
                        <div class="chart-header">
                            <h2 class="chart-title">Profit vs Expenses</h2>
                        </div>
                        <div class="chart-body">
                            <canvas id="profitChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Revenue Overview Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [3000, 4500, 3500, 5000, 4800, 6000],
                    borderColor: '#3758f9',
                    backgroundColor: 'rgba(55, 88, 249, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5] },
                        ticks: {
                            callback: function(value) { return '$' + value; }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Profit vs Expenses Chart
        const profitCtx = document.getElementById('profitChart').getContext('2d');
        const profitChart = new Chart(profitCtx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    {
                        label: 'Profit',
                        data: [6500, 5900, 8000, 8100, 5600, 5500, 4000],
                        backgroundColor: '#3758f9',
                        borderRadius: 4,
                    },
                    {
                        label: 'Expenses',
                        data: [2800, 4800, 4000, 1900, 8600, 2700, 9000],
                        backgroundColor: '#e6e8ec',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, boxWidth: 6 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5] }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>
</html>
