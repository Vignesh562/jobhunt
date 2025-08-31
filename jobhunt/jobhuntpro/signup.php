<?php
session_start();
include 'config.php'; // Make sure this file contains your MySQLi connection $conn

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address!";
    } else {
        // Check if email already exists
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = "Email is already registered!";
            } else {
                mysqli_stmt_close($stmt);

                // Hash the password securely
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $passwordHash);
                    if (mysqli_stmt_execute($stmt)) {
                        // Signup success: set session and redirect
                        $_SESSION['user_id'] = mysqli_insert_id($conn);
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;

                        session_regenerate_id(true);

                        header("Location: index.php");
                        exit();
                    } else {
                        $error = "Failed to create account. Please try again.";
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $error = "Database error: Could not prepare insert statement.";
                }
            }
        } else {
            $error = "Database error: Could not prepare select statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Signup | JobHunt</title>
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
    input[type="email"],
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
    <h2>Create Account</h2>

    <?php if (!empty($error)) { echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; } ?>

    <form method="POST" action="">
      <div class="input-group">
        <input type="text" name="name" placeholder="Full Name" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="email" name="email" placeholder="Email Address" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Password" required />
        <span class="underline"></span>
      </div>
      <div class="input-group">
        <input type="password" name="confirm" placeholder="Confirm Password" required />
        <span class="underline"></span>
      </div>
      <button type="submit">Sign Up</button>
    </form>

    <div class="auth-links">
      <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
  </div>
</body>
</html>
