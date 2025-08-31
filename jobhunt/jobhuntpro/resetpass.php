<?php
session_start();
require 'config.php'; // this file defines $conn (MySQLi connection)

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $oldpass = trim($_POST['oldpass']);
    $newpass = trim($_POST['newpass']);
    $confirm = trim($_POST['confirm']);

    if (empty($username) || empty($oldpass) || empty($newpass) || empty($confirm)) {
        $error = "Please fill in all fields.";
    } elseif ($newpass !== $confirm) {
        $error = "New passwords do not match!";
    } else {
        // Prepare and fetch user record by email/username
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
        if ($stmt === false) {
            $error = "Database error: " . htmlspecialchars($conn->error);
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if (!$user) {
                $error = "Username/email not found!";
            } else {
                // Verify old password
                if (!password_verify($oldpass, $user['password'])) {
                    $error = "Old password is incorrect!";
                } else {
                    // Hash new password
                    $newPasswordHash = password_hash($newpass, PASSWORD_DEFAULT);

                    // Update password in database
                    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    if ($update === false) {
                        $error = "Database error: " . htmlspecialchars($conn->error);
                    } else {
                        $update->bind_param("si", $newPasswordHash, $user['id']);
                        if ($update->execute()) {
                            $success = "Password has been successfully updated!";
                        } else {
                            $error = "Failed to update password, please try again.";
                        }
                        $update->close();
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password | JobHunt</title>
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
      padding: 20px;
    }

    .auth-container {
      background: #fff;
      padding: 40px 35px;
      border-radius: 20px;
      width: 400px;
      max-width: 100%;
      text-align: center;
      box-shadow:
        0 10px 25px rgba(0, 0, 0, 0.1),
        inset 0 2px 4px rgba(255, 255, 255, 0.7);
      animation: fadeIn 0.8s ease-in-out;
    }

    .auth-container h2 {
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: 600;
      letter-spacing: 1px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .input-group {
      position: relative;
      text-align: left;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 10px;
      font-size: 16px;
      border: none;
      border-bottom: 2px solid #ddd;
      background: transparent;
      color: #333;
      font-weight: 500;
      outline: none;
      transition: border-color 0.3s ease;
      border-radius: 0;
      letter-spacing: 0.02em;
    }

    input::placeholder {
      color: #aaa;
      font-weight: 400;
      transition: color 0.3s ease;
      font-style: normal;
    }

    input:focus {
      border-bottom-color: #6a38c2;
    }

    input:focus::placeholder {
      color: transparent;
    }

    /* Animated underline */
    .input-group::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0;
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      border-radius: 2px;
      transition: width 0.4s ease;
      pointer-events: none;
      z-index: 1;
    }

    input:focus + .underline,
    input:not(:placeholder-shown) + .underline {
      width: 100%;
    }

    .underline {
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0;
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      border-radius: 2px;
      transition: width 0.4s ease;
      z-index: 1;
      pointer-events: none;
    }

    button {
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
      letter-spacing: 0.05em;
      user-select: none;
    }

    button:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(250, 96, 33, 0.5);
    }

    .error {
      color: #e03e3e;
      font-size: 14px;
      margin-bottom: 15px;
      font-weight: 600;
      letter-spacing: 0.02em;
      text-align: left;
    }

    .success {
      color: #28a745;
      font-size: 14px;
      margin-bottom: 15px;
      font-weight: 600;
      letter-spacing: 0.02em;
      text-align: left;
    }

    .auth-links {
      margin-top: 22px;
      font-size: 15px;
      color: #666;
      font-weight: 600;
    }

    .auth-links a {
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-decoration: none;
      transition: opacity 0.3s ease;
      font-weight: 600;
      cursor: pointer;
    }

    .auth-links a:hover {
      opacity: 0.7;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-25px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <h2>Reset Password</h2>

    <?php 
      if (!empty($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; 
      if (!empty($success)) echo "<p class='success'>" . htmlspecialchars($success) . "</p>"; 
    ?>

    <form method="POST" action="">
      <div class="input-group">
        <input type="text" name="username" placeholder="Enter your username/email" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="password" name="oldpass" placeholder="Enter old password" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="password" name="newpass" placeholder="Enter new password" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="password" name="confirm" placeholder="Confirm new password" required />
        <span class="underline"></span>
      </div>
      <button type="submit">Update Password</button>
    </form>

    <div class="auth-links">
      <p><a href="login.php">Back to Login</a></p>
    </div>
  </div>
</body>
</html>
