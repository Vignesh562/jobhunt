<?php
session_start();
include 'config.php'; // Your MySQLi connection $conn

$error = "";

// Sanitize GET params
$redirect = filter_input(INPUT_GET, 'redirect', FILTER_SANITIZE_STRING) ?? '';
$job_id = filter_input(INPUT_GET, 'job_id', FILTER_SANITIZE_NUMBER_INT) ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $stmt = mysqli_prepare($conn, "SELECT id, name, email, password, subscription FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) === 1) {
                mysqli_stmt_bind_result($stmt, $id, $name, $emailDB, $hashed_password, $subscription);
                mysqli_stmt_fetch($stmt);

                if (password_verify($password, $hashed_password)) {
                    $tracking = [];
                    $tracking_stmt = mysqli_prepare($conn, "SELECT job_id, status FROM applications WHERE user_id = ?");
                    if ($tracking_stmt) {
                        mysqli_stmt_bind_param($tracking_stmt, "i", $id);
                        mysqli_stmt_execute($tracking_stmt);
                        mysqli_stmt_bind_result($tracking_stmt, $job_id_row, $status);
                        while (mysqli_stmt_fetch($tracking_stmt)) {
                            $tracking[$job_id_row] = $status;
                        }
                        mysqli_stmt_close($tracking_stmt);
                    }

                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $id;
                    $_SESSION['user'] = [
                        'id' => $id,
                        'username' => $name,
                        'email' => $emailDB,
                        'subscription' => $subscription,
                        'tracking' => $tracking
                    ];

                    if ($redirect === 'apply.php' && is_numeric($job_id)) {
                        header("Location: apply.php?job_id=" . intval($job_id));
                    } else {
                        header("Location: index.php");
                    }
                    exit;
                } else {
                    $error = "Incorrect password.";
                }
            } else {
                $error = "User not found with that email.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Database error: Could not prepare statement.";
        }
    } else {
        $error = "Please enter email and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | JobHunt</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f7f9fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .auth-container {
      background: #fff;
      padding: 40px 35px;
      border-radius: 20px;
      width: 380px;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1), inset 0 2px 4px rgba(255, 255, 255, 0.7);
    }

    .auth-container h2 {
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .input-group {
      margin-bottom: 20px;
      position: relative;
    }

    .input-group input {
      width: 100%;
      height: 46px;
      padding: 0 10px;
      border: none;
      border-bottom: 2px solid #ddd;
      font-size: 16px;
      font-weight: 500;
      outline: none;
      transition: border-color 0.3s ease;
      background: transparent;
      color: #333;
    }

    .input-group input::placeholder {
      color: #aaa;
      font-weight: 400;
      transition: color 0.3s ease;
    }

    .input-group input:focus {
      border-bottom-color: #6a38c2;
    }

    .input-group input:focus::placeholder {
      color: transparent;
    }

    .auth-container button {
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      color: white;
      border: none;
      padding: 15px 0;
      width: 100%;
      border-radius: 12px;
      cursor: pointer;
      font-size: 18px;
      font-weight: 700;
      box-shadow: 0 6px 15px rgba(250, 96, 33, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .auth-container button:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(250, 96, 33, 0.5);
    }

    .auth-links {
      margin-top: 22px;
      font-size: 14px;
      font-weight: 600;
    }

    .auth-links a {
      text-decoration: none;
      margin: 0 8px;
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      transition: opacity 0.3s ease;
    }

    .auth-links a:hover {
      opacity: 0.7;
    }

    .error-message {
      color: #d32f2f;
      font-size: 14px;
      margin-bottom: 15px;
      font-weight: 600;
      text-align: left;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
      <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php?<?php echo http_build_query(['redirect' => $redirect, 'job_id' => $job_id]); ?>">
      <div class="input-group">
        <input type="email" name="email" placeholder="Enter your email" required />
      </div>

      <div class="input-group">
        <input type="password" name="password" placeholder="Enter your password" required />
      </div>

      <button type="submit">Login</button>
    </form>

    <div class="auth-links">
      <a href="signup.php">Create Account</a> |
      <a href="resetpass.php">Forgot Password?</a>
    </div>
  </div>
</body>
</html>
