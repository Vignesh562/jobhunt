

<?php
session_start();

include 'config.php';
include 'navbar.php';
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$sql = "
    SELECT a.id, a.status, j.title, j.company_name 
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    WHERE a.user_id = ?
    ORDER BY a.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Application Tracking | JobHunt</title>
  <link rel="stylesheet" href="./assets/style.css" />
  <style>
  :root {
    --primary-gradient: linear-gradient(90deg, #6a38c2, #fa6021);
    --primary-color: #6a38c2;
    --accent-color: #fa6021;
    --accepted-color: #28a745;
    --rejected-color: #dc3545;
    --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    --border-radius: 10px;
    --box-shadow: 0 3px 12px rgba(106, 56, 194, 0.15);
  }

  html, body {
    margin: 0;
    padding: 0;
    font-family: var(--font-family);
    background: #fff;
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  body {
    padding: 40px 20px;
  }

  .container {
    max-width: 800px;
    width: 100%;
    background: #fff;
    padding: 40px 40px;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    box-sizing: border-box;
    margin: 0 auto;
    flex-grow: 1;
  }

  h2 {
    font-weight: 700;
    font-size: 2.4rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 40px;
    user-select: none;
    text-align: center;
    letter-spacing: 0.1em;
  }

  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 20px;
    font-size: 1rem;
  }

  th, td {
    text-align: left;
    padding: 18px 25px;
    vertical-align: middle;
  }

  th {
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    border-bottom: 2px solid #eee;
    user-select: none;
  }

  tbody tr {
    background: #faf9fb;
    border-radius: var(--border-radius);
    transition: box-shadow 0.25s ease;
    box-shadow: 0 0 0 transparent;
  }

  tbody tr:hover {
    box-shadow: 0 8px 20px rgba(106, 56, 194, 0.15);
    cursor: default;
  }

  /* New simple status label styles */
  .status-label {
    font-weight: 700;
    font-size: 1.1rem;
    padding: 8px 15px;
    border-radius: var(--border-radius);
    display: inline-block;
    user-select: none;
  }

  .status-label.submitted {
    background: var(--primary-gradient);
    color: white;
  }

  .status-label.accepted {
    background: var(--accepted-color);
    color: white;
  }

  .status-label.rejected {
    background: var(--rejected-color);
    color: white;
  }

  .no-app {
    font-size: 1.3rem;
    color: #d23e3e;
    border: 2px solid #d23e3e;
    background: #fff0f0;
    padding: 30px;
    border-radius: var(--border-radius);
    user-select: none;
    text-align: center;
    max-width: 480px;
    margin: 0 auto;
  }

  </style>
</head>
<body>

<div class="container">
  <h2>Application Tracking</h2>

  <?php if (empty($applications)): ?>
    <div class="no-app" role="alert">
      You haven't submitted any application yet.
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Job Title</th>
          <th>Company Name</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applications as $app):
          $status = $app['status'];
        ?>
        <tr>
          <td><?= htmlspecialchars($app['title']) ?></td>
          <td><?= htmlspecialchars($app['company_name']) ?></td>
          <td>
            <?php if ($status === 'submitted'): ?>
              <div class="status-label submitted">Submitted</div>
            <?php elseif ($status === 'accepted'): ?>
              <div class="status-label accepted">Accepted</div>
            <?php elseif ($status === 'rejected'): ?>
              <div class="status-label rejected">Rejected</div>
            <?php else: ?>
              <div class="status-label"><?= ucfirst(htmlspecialchars($status)) ?></div>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
