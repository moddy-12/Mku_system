<?php
session_start();
include("../config/db.php");

$error = '';
$success = '';
$register_data = [
    'name' => '',
    'email' => '',
    'role' => '',
    'department_id' => ''
];

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // login role check order
    $loginRole = null;
    $user = null;

    // Finance
    $res = $conn->query("SELECT * FROM finance_officers WHERE email='$email'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        $loginRole = 'finance';
    }

    // Admin/HOD
    if(!$user){
        $res = $conn->query("SELECT * FROM hods WHERE email='$email'");
        if($res->num_rows > 0){
            $user = $res->fetch_assoc();
            $loginRole = $user['role'];
        }
    }

    // Student
    if(!$user){
        $res = $conn->query("SELECT * FROM students WHERE email='$email'");
        if($res->num_rows > 0){
            $user = $res->fetch_assoc();
            $loginRole = 'student';
        }
    }

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $loginRole;

        if($loginRole === 'student'){
            header("Location: ../student/dashboard.php");
            exit();
        } elseif($loginRole === 'finance'){
            header("Location: ../finance/dashboard.php");
            exit();
        } else {
            header("Location: ../admin/dashboard.php");
            exit();
        }
    } else {
        $error = "Invalid email or password.";
    }
}

if(isset($_POST['register'])){
    $register_data['name'] = trim($_POST['name']);
    $register_data['email'] = trim($_POST['email']);
    $register_data['role'] = $_POST['role'] ?? '';
    $register_data['department_id'] = $_POST['department_id'] ?? '';
    $password = $_POST['password'];

    if(empty($register_data['name']) || empty($register_data['email']) || empty($password) || empty($register_data['role'])){
        $error = "Please fill in all required fields.";
    } elseif(!filter_var($register_data['email'], FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters.";
    } elseif((in_array($register_data['role'], ['student','hod','superadmin']) && empty($register_data['department_id']))){
        $error = "Department is required for selected role.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        if($register_data['role'] === 'student'){
            $check = $conn->query("SELECT id FROM students WHERE email='{$register_data['email']}'");
            if($check->num_rows > 0){
                $error = "Email already exists.";
            } else {
                $conn->query("INSERT INTO students (name,email,password,department_id) VALUES ('{$register_data['name']}','{$register_data['email']}','$hashed','{$register_data['department_id']}')");
                $success = "Student registration successful. You may login now.";
            }
        } elseif($register_data['role'] === 'hod' || $register_data['role'] === 'superadmin'){
            $check = $conn->query("SELECT id FROM hods WHERE email='{$register_data['email']}'");
            if($check->num_rows > 0){
                $error = "Email already exists.";
            } else {
                $conn->query("INSERT INTO hods (name,email,password,department_id,role) VALUES ('{$register_data['name']}','{$register_data['email']}','$hashed','{$register_data['department_id']}','{$register_data['role']}')");
                $success = "Admin/HOD registration successful. You may login now.";
            }
        } elseif($register_data['role'] === 'finance'){
            $check = $conn->query("SELECT id FROM finance_officers WHERE email='{$register_data['email']}'");
            if($check->num_rows > 0){
                $error = "Email already exists.";
            } else {
                $conn->query("INSERT INTO finance_officers (name,email,password) VALUES ('{$register_data['name']}','{$register_data['email']}','$hashed')");
                $success = "Finance officer registration successful. You may login now.";
            }
        } else {
            $error = "Invalid role selected.";
        }
    }
}

$departments = $conn->query("SELECT * FROM departments ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MKU System - Auth</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/dark_mode.css">
    <link rel="stylesheet" href="../assets/validation.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .home-btn-fixed {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
        }
        .home-btn-fixed a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.2rem;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }
        .home-btn-fixed a:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            text-decoration: none;
            transform: translateY(-2px);
        }
        body.dark-mode .home-btn-fixed a {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        }
        body.dark-mode .home-btn-fixed a:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .logout-btn-fixed {
            position: fixed;
            top: 20px;
            right: 160px;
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

<style>
.auth-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.3);
    z-index: 1;
}

.auth-content {
    position: relative;
    z-index: 2;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
}

.auth-panel {
    width: min(100%, 450px);
    display: flex;
    flex-direction: column;
    gap: 0;
}

.auth-card {
    background: rgba(255,255,255,0.98);
    border-radius: 16px;
    border: 1px solid rgba(228, 241, 255,0.8);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    padding: 2.5rem;
    backdrop-filter: blur(8px);
    animation: slideIn 0.5s ease forward;
}

.auth-card:nth-child(2) {
    margin-top: -1rem;
    border-radius: 0 0 16px 16px;
    border-top: none;
}

.auth-card:nth-child(1) {
    border-radius: 16px 16px 0 0;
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

.auth-card h3 {
    margin-bottom: 1.5rem;
    color: #667eea;
    border-bottom: 3px solid #667eea;
    display: inline-block;
    padding-bottom: 0.4rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.auth-card .form-control,
.auth-card .form-select {
    border-radius: 10px;
    border: 1.5px solid #e0e7ff;
    padding: 0.85rem 0.9rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.auth-card .form-control:focus,
.auth-card .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    background-color: #f8fafb;
}

.auth-btn {
    width: 100%;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    color: #fff;
    font-weight: 700;
    padding: 0.95rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-top: 0.5rem;
}

.auth-btn:hover {
    background: linear-gradient(135deg, #5568d3, #6b3f91);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
}

.auth-alert {
    margin-bottom: 1rem;
    border-radius: 10px;
    border: none;
    animation: slideIn 0.3s ease;
}

.auth-footer {
    margin-top: 1rem;
    font-size: 0.9rem;
    color: #6b7280;
    text-align: center;
}

.auth-footer a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
}

.auth-footer a:hover {
    color: #764ba2;
    text-decoration: underline;
}

.mb-3 {
    margin-bottom: 1rem;
}

body.dark-mode .auth-card {
    background: rgba(26, 26, 26, 0.95);
    border-color: rgba(100, 116, 139, 0.3);
}

body.dark-mode .auth-card h3 {
    color: #a78bfa;
}

body.dark-mode .auth-card .form-control,
body.dark-mode .auth-card .form-select {
    background-color: #1f1f1f;
    border-color: #404040;
    color: #e0e0e0;
}

body.dark-mode .auth-card .form-control:focus,
body.dark-mode .auth-card .form-select:focus {
    background-color: #262626;
    border-color: #a78bfa;
}

@media (max-width: 992px) {
    .auth-panel {
        width: min(100%, 400px);
    }
    .auth-card { 
        padding: 1.8rem;
    }
}

@media (max-width: 576px) {
    .auth-panel {
        width: 100%;
    }
    .auth-card { 
        padding: 1.5rem;
    }
    .auth-card h3 {
        font-size: 1.2rem;
    }
}

.auth-tab {
    cursor: pointer;
    outline: none;
}

.auth-tab.active {
    background: rgba(255,255,255,0.98) !important;
    color: #667eea !important;
    border-bottom: 3px solid #667eea !important;
}

@media (max-width: 576px) {
    .home-btn-fixed {
        right: 120px;
    }
    .logout-btn-fixed {
        right: 20px;
    }
    .home-btn-fixed a,
    .logout-btn-fixed a {
        padding: 0.5rem 0.8rem;
        font-size: 0.85rem;
    }
    .home-btn-fixed a i,
    .logout-btn-fixed a i {
        display: none;
    }
}
</style>
</head>
<body>

    <!-- Fixed Home Button (Top Right) -->
    <div class="home-btn-fixed">
        <a href="/mku_system/index.php">
            <i class="fas fa-home"></i> Home
        </a>
    </div>

    <!-- Fixed Logout Button (Top Right) -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="logout-btn-fixed">
        <a href="/mku_system/auth/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    <?php endif; ?>

<div class="auth-page">
    <div class="auth-overlay"></div>
    <div class="auth-content">
        <div class="auth-panel">
            <!-- Tab Navigation -->
            <div style="display: flex; gap: 0; margin-bottom: 0; background: transparent;">
                <button class="auth-tab active" onclick="switchTab('register')" style="flex: 1; padding: 1rem; border: none; background: rgba(255,255,255,0.98); color: #667eea; font-weight: 700; border-radius: 16px 0 0 0; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; border-bottom: 3px solid #667eea;">
                    <i class="fas fa-user-plus"></i> Register
                </button>
                <button class="auth-tab" onclick="switchTab('login')" style="flex: 1; padding: 1rem; border: none; background: rgba(255,255,255,0.7); color: #9ca3af; font-weight: 600; border-radius: 0 16px 0 0; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; border-bottom: 3px solid rgba(255,255,255,0.3);">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </div>

            <!-- Register Card -->
            <div class="auth-card" id="register" style="display: block; border-radius: 0 0 16px 16px; margin-top: 0;">
                <h3>Register</h3>
                <?php if($error && isset($_POST['register'])): ?>
                    <div class="alert alert-danger auth-alert"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success && isset($_POST['register'])): ?>
                    <div class="alert alert-success auth-alert"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST" novalidate id="registerForm">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" data-validate="Full Name" data-type="text" value="<?php echo htmlspecialchars($register_data['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" data-validate="Email" data-type="email" value="<?php echo htmlspecialchars($register_data['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password (min 6 characters)" data-validate="Password" data-type="password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <select name="role" class="form-select" data-validate="Role" required onchange="toggleDepartment(this.value)">
                            <option value="">Select Role</option>
                            <option value="student" <?php echo $register_data['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                            <option value="hod" <?php echo $register_data['role'] === 'hod' ? 'selected' : ''; ?>>HOD/Admin</option>
                            <option value="superadmin" <?php echo $register_data['role'] === 'superadmin' ? 'selected' : ''; ?>>Super Admin</option>
                            <option value="finance" <?php echo $register_data['role'] === 'finance' ? 'selected' : ''; ?>>Finance Officer</option>
                        </select>
                    </div>
                    <div class="mb-3" id="department_group" style="display: <?php echo in_array($register_data['role'], ['student','hod','superadmin']) ? 'block' : 'none'; ?>;">
                        <select name="department_id" id="department_id" class="form-select" data-validate="Department">
                            <option value="">Select Department</option>
                            <?php foreach($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo $register_data['department_id'] == $dept['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="register" class="auth-btn">Create Account</button>
                    <div class="auth-footer">Already have an account? <a href="#login">Login</a></div>
                </form>
            </div>

            <div class="auth-card" id="login" style="display: none; border-radius: 0 0 16px 16px; margin-top: 0;">
                <h3>Login</h3>
                <?php if($error && isset($_POST['login'])): ?>
                    <div class="alert alert-danger auth-alert"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" novalidate id="loginForm">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" data-validate="Email" data-type="email" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" data-validate="Password" data-type="password" required>
                    </div>
                    <button type="submit" name="login" class="auth-btn">Login</button>
                    <div class="auth-footer">Need account? <a href="#register">Register here</a></div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
function toggleDepartment(role) {
    var group = document.getElementById('department_group');
    if(role === 'finance' || role === '') {
        group.style.display = 'none';
    } else {
        group.style.display = 'block';
    }
}

function switchTab(tabName) {
    // Hide all tabs
    document.getElementById('register').style.display = 'none';
    document.getElementById('login').style.display = 'none';
    
    // Remove active class from all buttons
    document.querySelectorAll('.auth-tab').forEach(btn => {
        btn.classList.remove('active');
        btn.style.borderBottom = '3px solid rgba(255,255,255,0.3)';
        btn.style.color = '#9ca3af';
        btn.style.backgroundColor = 'rgba(255,255,255,0.7)';
    });
    
    // Show selected tab
    document.getElementById(tabName).style.display = 'block';
    
    // Highlight active button
    event.target.closest('.auth-tab').classList.add('active');
    event.target.closest('.auth-tab').style.borderBottom = '3px solid #667eea';
    event.target.closest('.auth-tab').style.color = '#667eea';
    event.target.closest('.auth-tab').style.backgroundColor = 'rgba(255,255,255,0.98)';
}
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/validation.js"></script>
<script src="../assets/dark_mode.js"></script>
<script>
    // Initialize form validators when forms are visible
    document.addEventListener('DOMContentLoaded', function() {
        new FormValidator('#registerForm');
        new FormValidator('#loginForm');
    });
</script>
</body>
</html>