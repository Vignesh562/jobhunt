<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>
<?php
include 'config.php';

if (isset($_GET['id'])) {
    $job_id = intval($_GET['id']);
    $sql = "SELECT * FROM jobs WHERE id = $job_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $job = $result->fetch_assoc();
    } else {
        echo "<p>Job not found.</p>";
        exit;
    }
} else {
    echo "<p>No job selected.</p>";
    exit;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $job['title']; ?> - Job Details | JobHunt</title>
  <style>
    :root {
      --primary: #6a38c2;
      --secondary: #fa6021;
      --text-dark: #222;
      --text-light: #666;
      --bg: #f7f7fa;
      --white: #fff;
    }

    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: var(--bg);
      color: var(--text-dark);
    }

    .container {
      max-width: 1000px;
      margin: 60px auto;
      padding: 20px;
      background: var(--white);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .job-header {
      display: flex;
      gap: 20px;
      align-items: center;
      border-bottom: 1px solid #eee;
      padding-bottom: 20px;
    }

    .job-header img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      border-radius: 12px;
      background: #f1f1f1;
      padding: 10px;
    }

    .job-header .info h1 {
      font-size: 1.8rem;
      margin: 0;
    }

    .job-header .info h2 {
      font-size: 1rem;
      font-weight: 500;
      color: var(--text-light);
      margin-top: 5px;
    }

    .job-details {
      margin-top: 30px;
    }

    .job-details h3 {
      font-size: 1.4rem;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .job-details p {
      font-size: 1rem;
      line-height: 1.7;
      color: var(--text-dark);
      margin-bottom: 25px;
    }

    .meta-info {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 30px;
    }

    .meta-info div {
      background: #f1f5ff;
      padding: 10px 16px;
      border-radius: 10px;
      color: #2a4d9b;
      font-weight: 500;
      font-size: 0.95rem;
    }

    .skills-section {
      margin-top: 30px;
    }

    .skills-section h3 {
      font-size: 1.3rem;
      margin-bottom: 10px;
      color: var(--primary);
    }

    .skills-section span {
      display: inline-block;
      background: #f3f3f3;
      color: #333;
      padding: 8px 14px;
      margin: 6px 8px 6px 0;
      border-radius: 10px;
      font-size: 0.9rem;
    }

    .rating-section {
      margin-top: 30px;
    }

    .rating-stars {
      font-size: 1.2rem;
      color: #ffc107;
      margin-top: 5px;
    }

    .apply-btn {
      display: inline-block;
      margin-top: 40px;
      background: var(--primary);
      color: #fff;
      padding: 14px 26px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .apply-btn:hover {
      background: #5029a0;
    }

    @media screen and (max-width: 600px) {
      .job-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .job-header img {
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="job-header">
      <img src="<?php echo $job['company_logo']; ?>" alt="Company Logo">
      <div class="info">
        <h1><?php echo $job['company_name']; ?></h1>
        <h2><?php echo $job['location']; ?></h2>
      </div>
    </div>

    <div class="job-details">
      <h3><?php echo $job['title']; ?></h3>
      <p><?php echo nl2br($job['description']); ?></p>
    </div>

    <div class="meta-info">
      <div><?php echo $job['positions']; ?> Positions</div>
      <div><?php echo $job['job_type']; ?></div>
      <div>₹<?php echo $job['salary']; ?></div>
    </div>

    <!-- Skills Section -->
    <?php if (!empty($job['skills'])): ?>
      <div class="skills-section">
        <h3>Required Skills</h3>
        <?php 
          $skills = explode(',', $job['skills']);
          foreach ($skills as $skill) {
            echo "<span>" . htmlspecialchars(trim($skill)) . "</span>";
          }
        ?>
      </div>
    <?php endif; ?>

    <!-- Rating Section -->
    <?php if (!empty($job['rating'])): ?>
      <div class="rating-section">
        <h3>Company Rating</h3>
        <div class="rating-stars">
          <?php 
            $rating = floatval($job['rating']);
            $fullStars = floor($rating);
            $halfStar = ($rating - $fullStars >= 0.5) ? 1 : 0;

            for ($i = 0; $i < $fullStars; $i++) echo "★";
            if ($halfStar) echo "½";
            for ($i = $fullStars + $halfStar; $i < 5; $i++) echo "☆";
          ?>
        </div>
      </div>
    <?php endif; ?>

    <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="apply-btn">Apply Now</a>
  </div>

  <?php include 'sections/steps.php'; ?>
  <?php include 'footer.php'; ?>
</body>
</html>
