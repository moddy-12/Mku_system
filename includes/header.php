<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>MKU System</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/dark_mode.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .card {
            border-radius: 10px;
        }
        .btn {
            border-radius: 25px;
            font-weight: 500;
        }
        .form-control {
            border-radius: 8px;
        }
        .table th {
            font-weight: 600;
            border-top: none;
        }
        .badge {
            font-size: 0.75em;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .logout-btn-fixed {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
        }
        .logout-btn-fixed a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.2rem;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
            transition: all 0.3s ease;
        }
        .logout-btn-fixed a:hover {
            background: linear-gradient(135deg, #bd2130 0%, #a71d2a 100%);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
            text-decoration: none;
            transform: translateY(-2px);
        }
        body.dark-mode .logout-btn-fixed a {
            background: linear-gradient(135deg, #ff4757 0%, #ff3838 100%);
        }
        body.dark-mode .logout-btn-fixed a:hover {
            background: linear-gradient(135deg, #ff2e2e 0%, #e41e3f 100%);
        }
    </style>
</head>
<body>
    <?php
        // Check if we're on a dashboard page
        $current_page = basename($_SERVER['PHP_SELF']);
        $dashboard_pages = ['dashboard.php'];
        $is_dashboard = in_array($current_page, $dashboard_pages);
    ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm" style="font-weight: 500; <?php echo $is_dashboard ? 'display: none;' : ''; ?>">
        <div class="container">
            <a class="navbar-brand text-dark" href="/mku_system/index.php" style="font-weight: 700;">
                <i class="fas fa-university"></i>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto" style="align-items: center;">
                    <li class="nav-item">
                        <a class="nav-link" href="/mku_system/index.php"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/mku_system/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/mku_system/auth/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/mku_system/student_registration.php"><i class="fas fa-user-plus"></i> Register</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <button id="darkModeToggle" class="dark-mode-toggle" title="Toggle Dark Mode">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Fixed Logout Button (Top Right) -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="logout-btn-fixed">
        <a href="/mku_system/auth/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    <?php endif; ?>