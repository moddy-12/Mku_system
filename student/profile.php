<?php
session_start();
include("../config/db.php");

// Check if student is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get complete student information
$student = $conn->query("SELECT s.*, d.name AS dept_name 
                         FROM students s 
                         LEFT JOIN departments d ON s.department_id = d.id
                         WHERE s.id = '$student_id'")->fetch_assoc();

if(!$student) {
    header("Location: dashboard.php");
    exit();
}

// Handle profile update
$update_message = '';
$update_error = '';

if(isset($_POST['update_profile'])) {
    $phone = trim($_POST['phone_number']);
    $blood_type = $_POST['blood_type'];
    $allergies = trim($_POST['allergies']);
    $medical = trim($_POST['medical_conditions']);
    $guardian_name = trim($_POST['guardian_name']);
    $guardian_phone = trim($_POST['guardian_phone']);
    $guardian_email = trim($_POST['guardian_email']);

    // Update query
    $update_query = "UPDATE students SET 
                        phone_number = '$phone',
                        blood_type = '$blood_type',
                        allergies = '$allergies',
                        medical_conditions = '$medical',
                        guardian_name = '$guardian_name',
                        guardian_phone = '$guardian_phone',
                        guardian_email = '$guardian_email'
                     WHERE id = '$student_id'";

    if($conn->query($update_query)) {
        $update_message = "Profile updated successfully!";
        // Refresh student data
        $student = $conn->query("SELECT s.*, d.name AS dept_name 
                                 FROM students s 
                                 LEFT JOIN departments d ON s.department_id = d.id
                                 WHERE s.id = '$student_id'")->fetch_assoc();
    } else {
        $update_error = "Failed to update profile. Please try again.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - MKU System</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/dark_mode.css">
    <link rel="stylesheet" href="../assets/validation.css">
</head>
<body>

<!-- Simple Navigation Bar -->
<nav class="profile-nav">
    <a href="dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</nav>

<style>
    body {
        font-family: 'Inter', sans-serif;
        padding-top: 70px;
    }

    .profile-nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 1rem 2rem;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    body.dark-mode .profile-nav {
        background: rgba(26, 26, 26, 0.95);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        text-decoration: none;
        color: white;
    }
</style>

<style>
    .profile-container {
        background: #f8fafc;
        min-height: 100vh;
        padding: 3rem 0;
    }

    .profile-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }

    .profile-header h2 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .profile-header p {
        opacity: 0.9;
        margin: 0;
    }

    .profile-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #0d6efd;
    }

    .profile-card h4 {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 1.5rem;
    }

    .info-row.full {
        grid-template-columns: 1fr;
    }

    .info-group {
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 600;
        color: #475569;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        color: #1e293b;
        font-size: 1.1rem;
        font-weight: 500;
        padding: 0.75rem;
        background: #f1f5f9;
        border-radius: 6px;
        min-height: 2.5rem;
        display: flex;
        align-items: center;
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-approved {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-pending {
        background: #fff3cd;
        color: #664d03;
    }

    .status-paid {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-unpaid {
        background: #f8d7da;
        color: #842029;
    }

    .edit-mode-toggle {
        background: #0d6efd;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        margin-bottom: 1.5rem;
    }

    .edit-mode-toggle:hover {
        background: #0b5ed7;
        transform: translateY(-2px);
    }

    .edit-btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn-save, .btn-cancel {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-save {
        background: #198754;
        color: white;
    }

    .btn-save:hover {
        background: #157347;
    }

    .btn-cancel {
        background: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background: #5c636a;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 1rem;
    }

    .form-control:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .passport-photo {
        width: 150px;
        height: 150px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #0d6efd;
        margin-top: 0.5rem;
    }

    .alert-message {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .alert-error {
        background: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    /* Dark mode support */
    [data-theme="dark"] .profile-container {
        background: #1a1a2e;
    }

    [data-theme="dark"] .profile-card {
        background: #252d42;
        border-left-color: #667eea;
        color: #e8e8e8;
    }

    [data-theme="dark"] .profile-card h4 {
        color: #667eea;
    }

    [data-theme="dark"] .info-value {
        background: #1f2937;
        color: #e8e8e8;
    }

    [data-theme="dark"] .form-control {
        background: #1f2937;
        color: #e8e8e8;
        border-color: #3f4655;
    }

    [data-theme="dark"] .form-control:focus {
        border-color: #667eea;
    }
</style>

<div class="container profile-container">
    <div class="container">
        <div class="profile-header">
            <h2><i class="fas fa-user-circle"></i> My Profile</h2>
            <p>View and manage your personal information</p>
        </div>

        <?php if($update_message): ?>
            <div class="alert-message alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $update_message; ?>
            </div>
        <?php endif; ?>

        <?php if($update_error): ?>
            <div class="alert-message alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $update_error; ?>
            </div>
        <?php endif; ?>

        <!-- Personal Information Card -->
        <div class="profile-card">
            <h4><i class="fas fa-user"></i> Personal Information</h4>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Full Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['name']); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Email Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['email']); ?></div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Phone Number</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['phone_number'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Student ID</div>
                    <div class="info-value">STD-<?php echo str_pad($student['id'], 5, '0', STR_PAD_LEFT); ?></div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Date Registered</div>
                    <div class="info-value"><?php echo date('F d, Y', strtotime($student['created_at'] ?? date('Y-m-d'))); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Account Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($student['status']); ?>">
                            <?php echo ucfirst($student['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Information Card -->
        <div class="profile-card">
            <h4><i class="fas fa-book"></i> Academic Information</h4>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Department</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['dept_name'] ?? 'Not assigned'); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Fee Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($student['fee_status']); ?>">
                            <?php echo ucfirst($student['fee_status']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Registered Courses</div>
                    <div class="info-value">
                        <?php 
                        $course_count = $conn->query("SELECT COUNT(*) as count FROM student_courses WHERE student_id='$student_id'")->fetch_assoc()['count'];
                        echo $course_count . " course" . ($course_count != 1 ? "s" : "");
                        ?>
                    </div>
                </div>
                <div class="info-group">
                    <div class="info-label">Fee Amount Due</div>
                    <div class="info-value">KES <?php echo number_format($student['fee_amount'] ?? 50000, 2); ?></div>
                </div>
            </div>
        </div>

        <!-- Health Information Card -->
        <div class="profile-card">
            <h4><i class="fas fa-heartbeat"></i> Health Information</h4>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Blood Type</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['blood_type'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Allergies</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['allergies'] ?? 'None reported'); ?></div>
                </div>
            </div>
            <div class="info-row full">
                <div class="info-group">
                    <div class="info-label">Medical Conditions</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['medical_conditions'] ?? 'None reported'); ?></div>
                </div>
            </div>
        </div>

        <!-- Guardian Information Card -->
        <div class="profile-card">
            <h4><i class="fas fa-family"></i> Guardian Information</h4>
            <div class="info-row">
                <div class="info-group">
                    <div class="info-label">Guardian Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_name'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Guardian Phone</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_phone'] ?? 'Not provided'); ?></div>
                </div>
            </div>
            <div class="info-row full">
                <div class="info-group">
                    <div class="info-label">Guardian Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($student['guardian_email'] ?? 'Not provided'); ?></div>
                </div>
            </div>
        </div>

        <!-- Passport Photo Card -->
        <?php if(!empty($student['passport_photo'])): ?>
        <div class="profile-card">
            <h4><i class="fas fa-image"></i> Passport Photo</h4>
            <div style="text-align: center;">
                <img src="../uploads/<?php echo htmlspecialchars($student['passport_photo']); ?>" alt="Passport Photo" class="passport-photo">
                <p style="margin-top: 1rem; color: #6c757d; font-size: 0.9rem;">
                    <i class="fas fa-check-circle"></i> Document Verified
                </p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Edit Profile Card -->
        <div class="profile-card">
            <h4><i class="fas fa-edit"></i> Update Profile Information</h4>
            <button class="edit-mode-toggle" onclick="toggleEditMode()">
                <i class="fas fa-pencil-alt"></i> Edit Profile
            </button>

            <form method="POST" id="editForm" style="display: none;">
                <div class="info-row">
                    <div class="info-group">
                        <label class="info-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone_number" value="<?php echo htmlspecialchars($student['phone_number'] ?? ''); ?>" data-validate="Phone Number" data-validate-rule="phone" data-validate-msg="Phone number must be at least 10 digits">
                    </div>
                    <div class="info-group">
                        <label class="info-label">Blood Type</label>
                        <select class="form-control" name="blood_type">
                            <option value="">Select Blood Type</option>
                            <option value="O+" <?php echo $student['blood_type'] === 'O+' ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo $student['blood_type'] === 'O-' ? 'selected' : ''; ?>>O-</option>
                            <option value="A+" <?php echo $student['blood_type'] === 'A+' ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo $student['blood_type'] === 'A-' ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo $student['blood_type'] === 'B+' ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo $student['blood_type'] === 'B-' ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo $student['blood_type'] === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo $student['blood_type'] === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        </select>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-group">
                        <label class="info-label">Allergies</label>
                        <input type="text" class="form-control" name="allergies" value="<?php echo htmlspecialchars($student['allergies'] ?? ''); ?>" placeholder="e.g., Peanuts, Shellfish">
                    </div>
                    <div class="info-group">
                        <label class="info-label">Medical Conditions</label>
                        <input type="text" class="form-control" name="medical_conditions" value="<?php echo htmlspecialchars($student['medical_conditions'] ?? ''); ?>" placeholder="Any medical conditions">
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-group">
                        <label class="info-label">Guardian Name</label>
                        <input type="text" class="form-control" name="guardian_name" value="<?php echo htmlspecialchars($student['guardian_name'] ?? ''); ?>" data-validate="Guardian Name" data-type="text">
                    </div>
                    <div class="info-group">
                        <label class="info-label">Guardian Phone</label>
                        <input type="tel" class="form-control" name="guardian_phone" value="<?php echo htmlspecialchars($student['guardian_phone'] ?? ''); ?>" data-validate="Guardian Phone" data-validate-rule="phone" data-validate-msg="Phone number must be at least 10 digits">
                    </div>
                </div>

                <div class="info-row full">
                    <div class="info-group">
                        <label class="info-label">Guardian Email</label>
                        <input type="email" class="form-control" name="guardian_email" value="<?php echo htmlspecialchars($student['guardian_email'] ?? ''); ?>" data-validate="Guardian Email" data-type="email">
                    </div>
                </div>

                <div class="edit-btn-group">
                    <button type="submit" name="update_profile" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <button type="button" class="btn-cancel" onclick="toggleEditMode()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleEditMode() {
    const editForm = document.getElementById('editForm');
    if(editForm.style.display === 'none') {
        editForm.style.display = 'block';
    } else {
        editForm.style.display = 'none';
    }
}
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/validation.js"></script>
<script src="../assets/dark_mode.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new FormValidator('#editForm');
    });
</script>
</body>
</html>