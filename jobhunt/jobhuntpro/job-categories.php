<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<?php
include 'config.php';

// Get selected title
$selectedTitle = isset($_GET['title']) ? $_GET['title'] : '';

// Fetch distinct job titles for sidebar
$titlesQuery = "SELECT DISTINCT title FROM jobs ORDER BY title ASC";
$titlesResult = $conn->query($titlesQuery);

// Fetch jobs based on selected title
$jobsQuery = "SELECT * FROM jobs";
if ($selectedTitle != '' && $selectedTitle != 'all') {
    $jobsQuery .= " WHERE title = '" . $conn->real_escape_string($selectedTitle) . "'";
}
$jobsResult = $conn->query($jobsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Categories</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f9fafc;
      color: #333;
    }
    .category-container {
      display: flex;
      width: 90%;
      margin: 2rem auto;
      min-height: 80vh;
      gap: 2rem;
    }
    /* Sidebar */
    .sidebar {
      width: 250px;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      height: fit-content;
    }
    .sidebar h3 {
      margin-bottom: 1rem;
      font-size: 1.2rem;
      color: #2a4d9b;
    }
    .sidebar a {
      display: block;
      padding: 10px;
      margin-bottom: 8px;
      text-decoration: none;
      color: #333;
      border-radius: 8px;
      transition: 0.3s;
      font-size: 0.95rem;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: #2a4d9b;
      color: #fff;
    }
    /* Content */
    .content {
      flex: 1;
    }
    .content h2 {
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
      color: #222;
    }
    /* Job Grid */
    .job__grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 2rem;
    }
    /* Job Card */
    .job__card {
      background: #fff;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0px 8px 24px rgba(0,0,0,0.08);
      transition: transform 0.2s ease;
      text-decoration: none;
      color: inherit;
      display: block;
    }
    .job__card:hover {
      transform: translateY(-5px);
    }
    .job__card__header {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 15px;
    }
    .job__card__header img {
      width: 60px;
      height: 60px;
      object-fit: contain;
      border-radius: 10px;
      background: #f1f1f1;
      padding: 6px;
    }
    .job__card__header h5 {
      font-size: 1.1rem;
      font-weight: 600;
      color: #222;
    }
    .job__card__header h6 {
      font-size: 0.9rem;
      color: #666;
      margin-top: 3px;
    }
    .job__card h4 {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 10px;
      color: #2a4d9b;
    }
    .job__card p {
      font-size: 0.95rem;
      line-height: 1.5;
      margin-bottom: 15px;
      color: #444;
    }
    .job__card__footer {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .job__card__footer span {
      background: #f1f5ff;
      color: #2a4d9b;
      font-size: 0.85rem;
      padding: 6px 12px;
      border-radius: 10px;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="category-container">
  <!-- Sidebar -->
  <div class="sidebar">
    <h3>Job Titles</h3>
    
    <!-- All Jobs Option -->
    <a href="job-categories.php?title=all" 
       class="<?php echo ($selectedTitle == '' || $selectedTitle == 'all') ? 'active' : ''; ?>">
       All Jobs
    </a>

    <?php while ($row = $titlesResult->fetch_assoc()): ?>
      <a href="job-categories.php?title=<?php echo urlencode($row['title']); ?>"
         class="<?php echo ($row['title'] == $selectedTitle) ? 'active' : ''; ?>">
        <?php echo htmlspecialchars($row['title']); ?>
      </a>
    <?php endwhile; ?>
  </div>

  <!-- Jobs Grid -->
  <div class="content">
    <h2>
      <?php 
        if ($selectedTitle == '' || $selectedTitle == 'all') {
            echo "All Jobs";
        } else {
            echo "Jobs for: " . htmlspecialchars($selectedTitle);
        }
      ?>
    </h2>

    <div class="job__grid">
      <?php if ($jobsResult->num_rows > 0): ?>
        <?php while ($job = $jobsResult->fetch_assoc()): ?>
          <a href="job-details.php?id=<?php echo $job['id']; ?>" class="job__card">
            <div class="job__card__header">
              <!-- <img src="<?php echo $job['company_logo']; ?>" alt="job logo"> -->
               <img src="<?php echo $row['company_logo']; ?>" alt="<?php echo $row['company_name']; ?>" 
                onerror="this.style.display='none';">

              <div>
                <h5><?php echo htmlspecialchars($job['company_name']); ?></h5>
                <h6><?php echo htmlspecialchars($job['location']); ?></h6>
              </div>
            </div>
            <h4><?php echo htmlspecialchars($job['title']); ?></h4>
            <p><?php echo htmlspecialchars(substr($job['description'], 0, 120)); ?>...</p>
            <div class="job__card__footer">
              <span><?php echo $job['positions']; ?> Positions</span>
              <span><?php echo htmlspecialchars($job['job_type']); ?></span>
              <span><?php echo htmlspecialchars($job['salary']); ?></span>
            </div>
          </a>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No jobs found.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>

<?php include 'footer.php'; ?>
