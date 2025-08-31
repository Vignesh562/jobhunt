<?php
// admin/login.php
session_start();
include '../config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $res = $stmt->get_result();
  $admin = $res->fetch_assoc();

  if ($admin) {
    $_SESSION['admin'] = $admin['username'];
    header("Location: dashboard.php");
    exit;
  } else {
    $error = " Invalid username or password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login - JobHunt</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --primary: #2a4d9b;
      --primary-dark: #1e3673;
      --bg-light: #f9fbff;
      --error: #e53e3e;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(145deg, #ffffff, #f4f6fc);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      animation: fadeInPage 1.2s ease;
    }

    @keyframes fadeInPage {
      from { opacity: 0; transform: scale(0.98); }
      to { opacity: 1; transform: scale(1); }
    }

    .login-box {
      background: #fff;
      padding: 50px 40px;
      border-radius: 18px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 420px;
      animation: slideUp 0.9s ease;
    }

    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    h2 {
      text-align: center;
      margin-bottom: 28px;
      color: var(--primary);
      font-size: 26px;
    }

    form input {
      width: 100%;
      padding: 14px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 18px;
      font-size: 15px;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    form input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(42, 77, 155, 0.1);
      outline: none;
    }

    button {
      width: 100%;
      padding: 14px;
      background: var(--primary);
      border: none;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: var(--primary-dark);
    }

    .error {
      background: #ffeaea;
      color: var(--error);
      font-size: 14px;
      padding: 10px 12px;
      border-radius: 8px;
      margin-top: 14px;
      text-align: center;
    }

    @media (max-width: 480px) {
      .login-box {
        padding: 30px 25px;
      }

      h2 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="post" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
    <?php if (!empty($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
