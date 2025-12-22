<?php
ob_start(); // Prevent "headers already sent" error
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
include 'navbar.php';

// Validate job_id
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    echo "<p style='color:red; text-align:center; margin-top:20px;'>No valid job selected.</p>";
    include 'footer.php';
    exit;
}

$job_id = intval($_GET['job_id']);

// User login check
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page and pass job_id so we can redirect back after login
    header("Location: login.php?redirect=apply.php&job_id=$job_id");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info for autofill
$user_name = '';
$user_email = '';

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($user_name, $user_email);
$stmt->fetch();
$stmt->close();

// Handle form submission (AJAX POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    ob_clean();

    try {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $cover_letter = trim($_POST['cover_letter'] ?? '');

        if (!$name || !$email || !$phone || !$cover_letter) {
            throw new Exception('Please fill all required fields.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format.');
        }

        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Resume upload failed.');
        }

        // Validate resume file type
        $allowed_extensions = ['pdf', 'doc', 'docx'];
        $file_name = $_FILES['resume']['name'];
        $file_tmp = $_FILES['resume']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            throw new Exception('Resume must be a PDF or Word document.');
        }

        // Ensure uploads directory exists
        $upload_dir = __DIR__ . '/uploads/resumes/';
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0755, true)) {
                throw new Exception('Failed to create upload directory.');
            }
        }

        // Generate unique file name
        $new_file_name = uniqid('resume_', true) . '.' . $file_ext;
        $upload_path = $upload_dir . $new_file_name;

        if (!move_uploaded_file($file_tmp, $upload_path)) {
            throw new Exception('Failed to save uploaded resume.');
        }

        // Save application in database
        $stmt = $conn->prepare("INSERT INTO applications (user_id, job_id, name, email, phone, resume, cover_letter, status, applied_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'submitted', NOW())");
        $stmt->bind_param("iisssss", $user_id, $job_id, $name, $email, $phone, $new_file_name, $cover_letter);

        if (!$stmt->execute()) {
            unlink($upload_path); // Clean up
            throw new Exception('Database error: ' . $stmt->error);
        }

        $stmt->close();

        echo json_encode(['success' => true]);
    } catch (Exception $ex) {
        echo json_encode(['success' => false, 'message' => $ex->getMessage()]);
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Apply for Job</title>
  <link rel="stylesheet" href="./assets/style.css" />
  <style>
    :root {
      --primary: #6a38c2;
      --accent: #fa6021;
      --background: #f9f8fc;
    }
    * { box-sizing: border-box; }
    body { margin:0; font-family:'Segoe UI', sans-serif; background:var(--background); }
    .container {
      max-width: 760px;
      margin: 70px auto;
      background: #fff;
      border-radius: 18px;
      padding: 40px;
      box-shadow:0 8px 24px rgba(0,0,0,0.07);
      animation: fadeSlide 0.5s ease-in-out;
      text-align: center;
    }
    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    h2 { color: var(--primary); margin-bottom: 35px; font-size: 2rem; }
    .form-group { margin-bottom: 22px; text-align: left; }
    label { display: block; margin-bottom: 6px; font-weight: 600; color: #444; }
    input, select, textarea {
      width: 100%; padding: 13px 14px; border:1px solid #ccc; border-radius: 10px;
      font-size: 15px; background: #fafafa; transition: 0.3s;
    }
    input:focus, select:focus, textarea:focus {
      border-color: var(--primary); background: #fff; box-shadow:0 0 5px rgba(106,56,194,0.25);
    }
    button {
      width:100%; padding:16px; border:none; border-radius:10px;
      font-weight:bold; font-size:16px; cursor:pointer;
      background: var(--accent); color:#fff;
      transition: background 0.3s;
    }
    button:hover { background: #e1541b; }
    .success-message {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--primary);
      padding: 20px;
      border: 2px solid var(--primary);
      border-radius: 12px;
      box-shadow: 0 5px 18px rgba(106,56,194,0.12);
      margin-top: 30px;
    }
  </style>
</head>
<body>

<div class="container" id="content-area">
  <h2>Apply for this Job</h2>
  <form id="appForm" enctype="multipart/form-data" autocomplete="off">
    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
    <div class="form-group">
      <label>Full Name</label>
      <input name="name" type="text" required value="<?php echo htmlspecialchars($user_name); ?>">
    </div>
    <div class="form-group">
      <label>Email</label>
      <input name="email" type="email" required value="<?php echo htmlspecialchars($user_email); ?>">
    </div>
    <div class="form-group">
      <label>Phone</label>
      <input name="phone" type="text" required>
    </div>
    <div class="form-group">
      <label>Upload Resume</label>
      <input name="resume" type="file" accept=".pdf,.doc,.docx" required>
    </div>
    <div class="form-group">
      <label>Cover Letter</label>
      <textarea name="cover_letter" rows="4" required></textarea>
    </div>
    <button type="submit">Submit Application</button>
  </form>
  <div id="success-message" class="success-message" style="display:none;">
    Your application was submitted successfully!
  </div>
</div>

<script>
const form = document.getElementById('appForm');
const successMessage = document.getElementById('success-message');

form.addEventListener('submit', function(e) {
  e.preventDefault();
  const fd = new FormData(form);

  fetch(location.href, {
    method: 'POST',
    body: fd,
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      form.style.display = 'none';
      successMessage.style.display = 'block';
    } else {
      alert(data.message || 'Failed to submit application.');
    }
  })
  .catch(err => {
    console.error(err);
    alert('Network error. Please try again.');
  });
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>

