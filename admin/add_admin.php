<?php
session_start();
include("../config/db.php");

// Only users with admin/hod role can add new admins
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod'])){
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';

if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $department = $_POST['department'];

    if (empty($name) || empty($email) || empty($password) || empty($department)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = $conn->query("SELECT * FROM hods WHERE email='$email'");
        if($check->num_rows > 0){
            $error = "Email already exists!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO hods (name, email, password, department_id, role) 
                         VALUES ('$name', '$email', '$password_hash', '$department', 'admin')");
            $success = "Administrator added successfully!";
        }
    }
}

// Fetch departments for dropdown
$deptResult = $conn->query("SELECT * FROM departments ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Administrator - MKU System</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/dark_mode.css">
    <link rel="stylesheet" href="../assets/validation.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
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
            transform: translateY(-2px);
        }

        .form-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(228, 241, 255, 0.8);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            width: min(100%, 480px);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h1 {
            font-size: 2rem;
            color: #dc2626;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #9ca3af;
            font-size: 0.95rem;
        }

        .form-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            border-radius: 12px;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.9rem 1.1rem;
            border: 1.5px solid #e0e7ff;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #dc2626;
            background-color: #f8fafc;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.2rem;
            background: #f3f4f6;
            color: #6b7280;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        .btn-back:hover {
            background: #e5e7eb;
            color: #374151;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        body.dark-mode {
            background: linear-gradient(135deg, #7f1d1d 0%, #5f3d16 100%);
        }

        body.dark-mode .form-container {
            background: rgba(26, 26, 26, 0.95);
        }

        body.dark-mode .form-header h1 {
            color: #fca5a5;
        }

        body.dark-mode .form-group label {
            color: #e0e0e0;
        }

        body.dark-mode .form-group input,
        body.dark-mode .form-group select {
            background: #1f1f1f;
            border-color: #404040;
            color: #e0e0e0;
        }

        body.dark-mode .form-group input:focus,
        body.dark-mode .form-group select:focus {
            background: #262626;
            border-color: #fca5a5;
        }

        body.dark-mode .btn-back {
            background: #333;
            color: #a0a0a0;
        }

        body.dark-mode .btn-back:hover {
            background: #404040;
            color: #e0e0e0;
        }
    </style>
</head>
<body>

    <!-- Logout Button -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="logout-btn-fixed">
        <a href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    <?php endif; ?>

    <div class="form-container">
        <div class="form-header">
            <div class="form-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1>Add Administrator</h1>
            <p>Register a new system administrator</p>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate id="adminForm">
            <div class="form-group">
                <label for="name">
                    <i class="fas fa-user"></i> Full Name
                </label>
                <input type="text" id="name" name="name" placeholder="e.g., Admin Manager" data-validate="Full Name" data-type="text" required>
            </div>

            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" id="email" name="email" placeholder="e.g., admin@example.com" data-validate="Email" data-type="email" required>
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" id="password" name="password" placeholder="Minimum 6 characters" data-validate="Password" data-type="password" required minlength="6">
            </div>

            <div class="form-group">
                <label for="department">
                    <i class="fas fa-building"></i> Department
                </label>
                <select id="department" name="department" data-validate="Department" required>
                    <option value="">Select Department</option>
                    <?php while($row = $deptResult->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" name="add" class="btn-submit">
                <i class="fas fa-plus"></i> Add Administrator
            </button>

            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/validation.js"></script>
    <script src="../assets/dark_mode.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new FormValidator('#adminForm');
        });
    </script>
</body>
</html>