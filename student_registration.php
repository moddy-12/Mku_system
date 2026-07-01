<?php
session_start();
include("config/db.php");
include("includes/email_notifications.php");
include("includes/document_upload.php");

// If already logged in, redirect to dashboard
if(isset($_SESSION['user_id'])) {
    header("Location: student/dashboard.php");
    exit();
}

$error = '';
$success = '';

if(isset($_POST['register'])) {
    // Personal Info
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    
    // Academic Info
    $department_id = $_POST['department_id'];
    
    // Health Info
    $blood_type = $_POST['blood_type'];
    $allergies = trim($_POST['allergies']);
    $medical_conditions = trim($_POST['medical_conditions']);
    
    // Guardian Info
    $guardian_name = trim($_POST['guardian_name']);
    $guardian_phone = trim($_POST['guardian_phone']);
    $guardian_email = trim($_POST['guardian_email']);

    // Validation
n    if(empty($name) || strlen($name) < 3) {
        $error = "Full name must be at least 3 characters";
    } elseif(empty($email)) {
        $error = "Email address is required";
    } elseif(!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
        $error = "Invalid email address";
    } elseif(empty($phone) || strlen($phone) < 10) {
        $error = "Phone number must be at least 10 digits";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif(empty($department_id)) {
        $error = "Please select a department";
    } elseif(empty($guardian_name) || strlen($guardian_name) < 3) {
        $error = "Guardian name must be at least 3 characters";
    } elseif(empty($guardian_phone) || strlen($guardian_phone) < 10) {
        $error = "Guardian phone must be at least 10 digits";
    } elseif(empty($guardian_email) || !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $guardian_email)) {
        $error = "Invalid guardian email address";
    } else {
        // Check if email exists
        $check = $conn->query("SELECT id FROM students WHERE email='$email'");
        if($check->num_rows > 0) {
            $error = "Email already registered";
        } else {
            // Handle document upload
            $passport_photo = '';
            if(isset($_FILES['passport_photo']) && $_FILES['passport_photo']['tmp_name'] != '') {
                $uploader = new DocumentUpload();
                $upload_result = $uploader->uploadFile($_FILES['passport_photo'], 'passport');
                if($upload_result['success']) {
                    $passport_photo = $upload_result['filename'];
                } else {
                    $error = $upload_result['message'];
                }
            }

            if(!$error) {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Insert student
                $sql = "INSERT INTO students (name, email, password, phone_number, department_id, blood_type, allergies, medical_conditions, guardian_name, guardian_phone, guardian_email, passport_photo, status, fee_status, created_at)
                        VALUES ('$name', '$email', '$hashed_password', '$phone', '$department_id', '$blood_type', '$allergies', '$medical_conditions', '$guardian_name', '$guardian_phone', '$guardian_email', '$passport_photo', 'pending', 'pending', NOW())";

                if($conn->query($sql)) {
                    $student_id = $conn->insert_id;

                    // Send notification to admins
                    $admins = $conn->query("SELECT email FROM students WHERE role='admin'");
                    while($admin = $admins->fetch_assoc()) {
                        sendAdminNotification($admin['email'], $name, $email);
                    }

                    $success = "Registration successful! Your application is pending admin approval. Check your email for updates.";
                } else {
                    $error = "Registration failed: " . $conn->error;
                }
            }
        }
    }
}

// Get departments for dropdown
$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - MKU System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/validation.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .registration-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .registration-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .registration-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
            font-weight: 700;
        }
        .registration-header p {
            opacity: 0.9;
            margin: 0;
        }
        .form-section {
            padding: 30px;
            border-bottom: 1px solid #f0f0f0;
        }
        .form-section:last-child {
            border-bottom: none;
        }
        .form-section h5 {
            color: #667eea;
            margin-bottom: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-group label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 2px solid #f0f0f0;
            border-radius: 8px;
            padding: 12px;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        .file-input-label {
            display: block;
            padding: 12px;
            background: #f8f9fa;
            border: 2px dashed #667eea;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-input-label:hover {
            background: #fff;
            border-color: #764ba2;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px 40px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 8px;
            width: 100%;
            margin-top: 20px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        .alert-custom {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="registration-header">
            <h1><i class="fas fa-graduation-cap"></i> Student Registration</h1>
            <p>Complete your registration to get started with MKU Student Portal</p>
        </div>

        <div class="form-section">
            <?php if($error): ?>
                <div class="alert alert-danger alert-custom">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success alert-custom">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
                <div class="text-center mt-4">
                    <a href="auth/login.php" class="btn btn-primary">Proceed to Login</a>
                </div>
            <?php else: ?>
                <form method="POST" enctype="multipart/form-data" id="registrationForm">
                    <!-- Personal Information -->
                    <h5><i class="fas fa-user"></i> Personal Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" data-validate="Full Name" data-type="text" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" data-validate="Email" data-type="email" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone" placeholder="0712345678" data-validate="Phone Number" data-validate-rule="phone" data-validate-msg="Phone number must be at least 10 digits" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Passport Photo *</label>
                            <div class="file-input-wrapper">
                                <input type="file" name="passport_photo" id="passport_photo" accept="image/*" required>
                                <label class="file-input-label" for="passport_photo">
                                    <i class="fas fa-cloud-upload-alt"></i><br>
                                    Click to upload passport photo
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <h5 class="mt-4"><i class="fas fa-book"></i> Academic Information</h5>
                    <div class="mb-3">
                        <label class="form-label">Department *</label>
                        <select class="form-select" name="department_id" data-validate="Department" required>
                            <option value="">Select Department</option>
                            <?php while($dept = $departments->fetch_assoc()): ?>
                                <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Health Information -->
                    <h5 class="mt-4"><i class="fas fa-heartbeat"></i> Health Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Blood Type</label>
                            <select class="form-select" name="blood_type">
                                <option value="">Select Blood Type</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Allergies</label>
                            <input type="text" class="form-control" name="allergies" placeholder="e.g., Peanuts, Shellfish">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Medical Conditions</label>
                        <textarea class="form-control" name="medical_conditions" rows="2" placeholder="Any medical conditions we should know about"></textarea>
                    </div>

                    <!-- Guardian Information -->
                    <h5 class="mt-4"><i class="fas fa-family"></i> Guardian Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Guardian Name *</label>
                            <input type="text" class="form-control" name="guardian_name" data-validate="Guardian Name" data-type="text" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guardian Phone *</label>
                            <input type="tel" class="form-control" name="guardian_phone" data-validate="Guardian Phone" data-validate-rule="phone" data-validate-msg="Phone number must be at least 10 digits" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Guardian Email *</label>
                        <input type="email" class="form-control" name="guardian_email" data-validate="Guardian Email" data-type="email" required>
                    </div>

                    <!-- Password -->
                    <h5 class="mt-4"><i class="fas fa-lock"></i> Account Security</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" data-validate="Password" data-type="password" required minlength="6">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" class="form-control" name="confirm_password" data-validate="Confirm Password" placeholder="Re-enter your password" required minlength="6">
                        </div>
                    </div>

                    <button type="submit" name="register" class="btn btn-register text-white">
                        <i class="fas fa-check"></i> Complete Registration
                    </button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="auth/login.php">Login here</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="assets/validation.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new FormValidator('#registrationForm');
            
            // Custom password match validation
            const regForm = document.getElementById('registrationForm');
            if(regForm) {
                regForm.addEventListener('submit', function(e) {
                    const password = document.querySelector('input[name="password"]').value;
                    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
                    
                    if(password !== confirmPassword) {
                        e.preventDefault();
                        alert('Passwords do not match. Please try again.');
                        return false;
                    }
                });
            }
        });
    </script>
</body>
</html>