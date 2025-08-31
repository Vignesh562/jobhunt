<?php
session_start();
include '../config.php';

$section = $_GET['section'] ?? 'jobs';

/* --- Handle Accept / Reject Actions --- */
if (isset($_GET['update_app'])) {
    $appId     = intval($_GET['update_app']);
    $newStatus = ($_GET['status'] === 'accept') ? 'accepted' : 'rejected';
    $conn->query("UPDATE applications SET status='$newStatus' WHERE id=$appId");
    header("Location: dashboard.php?section=applications");
    exit;
}

/* --- Jobs CRUD --- */
if (isset($_GET['delete_job'])) {
    $conn->query("DELETE FROM jobs WHERE id=".intval($_GET['delete_job']));
    header("Location: dashboard.php?section=jobs&msg=Job+Deleted");
    exit;
}

$editJob = null;
if (isset($_GET['edit_job'])) {
    $res = $conn->query("SELECT * FROM jobs WHERE id=".intval($_GET['edit_job']));
    $editJob = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_form'])) {
    $id          = intval($_POST['id']);
    $title       = $conn->real_escape_string($_POST['title']);
    $company     = $conn->real_escape_string($_POST['company_name']);
    $location    = $conn->real_escape_string($_POST['location']);
    $job_type    = $conn->real_escape_string($_POST['job_type']);
    $salary      = $conn->real_escape_string($_POST['salary']);
    $positions   = intval($_POST['positions']);
    $description = $conn->real_escape_string($_POST['description']);
    $skills      = $conn->real_escape_string($_POST['skills']);
    $rating      = floatval($_POST['rating']);

    $logo = $editJob['company_logo'] ?? '';
    if (!empty($_FILES['company_logo']['name'])) {
        $uploadDir = "../uploads/logos/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . "_" . basename($_FILES['company_logo']['name']);
        $target   = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['company_logo']['tmp_name'], $target)) {
            $logo = $filename;
        }
    }

    if ($id) {
        $conn->query("UPDATE jobs SET
            title='$title', company_name='$company', company_logo='$logo',
            location='$location', job_type='$job_type', salary='$salary',
            positions='$positions', description='$description',
            skills='$skills', rating=$rating
          WHERE id=$id");
    } else {
        $conn->query("INSERT INTO jobs
          (title, company_name, company_logo, location, job_type, salary, positions, description, skills, rating)
          VALUES ('$title','$company','$logo','$location','$job_type','$salary','$positions','$description','$skills',$rating)");
    }
    header("Location: dashboard.php?section=jobs&msg=Job+Saved");
    exit;
}

if (isset($_GET['delete_category'])) {
    $conn->query("DELETE FROM categories WHERE id=".intval($_GET['delete_category']));
    header("Location: dashboard.php?section=categories&msg=Category+Deleted");
    exit;
}

$editCategory = null;
if (isset($_GET['edit_category'])) {
    $res = $conn->query("SELECT * FROM categories WHERE id=".intval($_GET['edit_category']));
    $editCategory = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_form'])) {
    $id       = intval($_POST['id']);
    $name     = $conn->real_escape_string($_POST['name']);
    $icon     = $conn->real_escape_string($_POST['icon']);
    $openings = intval($_POST['openings']);

    if ($id) {
        $conn->query("UPDATE categories SET name='$name', icon='$icon', openings=$openings WHERE id=$id");
    } else {
        $conn->query("INSERT INTO categories (name, icon, openings) VALUES ('$name', '$icon', $openings)");
    }
    header("Location: dashboard.php?section=categories&msg=Category+Saved");
    exit;
}

/* --- Default Data Fetching --- */
$applications = $conn->query("SELECT * FROM applications ORDER BY id DESC");
$jobs         = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
$categories   = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | JobHunt</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", sans-serif;
      background: #f7f9fc;
    }
    header {
      background: #0077cc;
      color: white;
      padding: 15px 25px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 { font-size: 20px; margin: 0; }
    header a { color: white; text-decoration: none; font-weight: 600; margin-right: 50px; }

    .sidebar {
      position: fixed;
      top: 60px;
      bottom: 0;
      left: 0;
      width: 200px;
      background: white;
      border-right: 1px solid #ddd;
      padding-top: 20px;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #333;
      text-decoration: none;
      font-weight: 500;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #0077cc;
      color: white;
    }

    .container {
      margin: 80px 0 20px 200px;
      padding: 20px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }
    th {
      background: #0077cc;
      color: white;
    }
    tr:nth-child(even) {
      background: #f4f8fc;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin: 6px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button, .btn {
      background: #0077cc;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      font-size: 0.95rem;
    }
    button:hover, .btn:hover {
      background: #005fa3;
    }

    .status-btn {
      padding: 5px 10px;
      border: none;
      border-radius: 4px;
      font-size: 0.9rem;
      cursor: pointer;
      color: white;
    }
    .accept {
      background: #28a745;
    }
    .reject {
      background: #dc3545;
    }
  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
    <a href="logout.php">Logout</a>
  </header>
  <div class="sidebar">
    <a href="?section=jobs" class="<?= $section=='jobs' ? 'active' : '' ?>">Jobs</a>
    <a href="?section=categories" class="<?= $section=='categories' ? 'active' : '' ?>">Categories</a>
    <a href="?section=applications" class="<?= $section=='applications' ? 'active' : '' ?>">Applications</a>
  </div>
  <div class="container">
    <?php if (!empty($_GET['msg'])): ?>
      <p style="color: green; font-weight: 600;"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <!--  Jobs Section  -->
    <?php if ($section === 'jobs'): ?>
      <div class="card">
        <h2><?= $editJob ? "Edit Job" : "Add Job" ?></h2>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $editJob['id'] ?? '' ?>">
          <input type="text" name="title" placeholder="Job Title" value="<?= $editJob['title'] ?? '' ?>" required>
          <input type="text" name="company_name" placeholder="Company Name" value="<?= $editJob['company_name'] ?? '' ?>" required>
          <label>Company Logo:</label>
          <?php if (!empty($editJob['company_logo'])): ?>
            <p><img src="../uploads/logos/<?= htmlspecialchars($editJob['company_logo']) ?>" width="80" alt="Logo"></p>
          <?php endif; ?>
          <input type="file" name="company_logo">
          <input type="text" name="location" placeholder="Location" value="<?= $editJob['location'] ?? '' ?>" required>
          <select name="job_type">
            <option <?= isset($editJob['job_type']) && $editJob['job_type']=='Full-Time' ? 'selected' : '' ?>>Full-Time</option>
            <option <?= isset($editJob['job_type']) && $editJob['job_type']=='Part-Time' ? 'selected' : '' ?>>Part-Time</option>
            <option <?= isset($editJob['job_type']) && $editJob['job_type']=='Internship' ? 'selected' : '' ?>>Internship</option>
          </select>
          <input type="text" name="salary" placeholder="Salary" value="<?= $editJob['salary'] ?? '' ?>">
          <input type="number" name="positions" placeholder="Positions" value="<?= $editJob['positions'] ?? '' ?>" required>
          <textarea name="description" placeholder="Job Description"><?= $editJob['description'] ?? '' ?></textarea>
          <input type="text" name="skills" placeholder="Skills (comma-separated)" value="<?= $editJob['skills'] ?? '' ?>">
          <input type="number" step="0.1" min="0" max="5" name="rating" placeholder="Rating (0‑5)" value="<?= $editJob['rating'] ?? '' ?>">
          <input type="hidden" name="job_form" value="1">
          <button type="submit"><?= $editJob ? "Update" : "Save" ?> Job</button>
        </form>
      </div>
      <div class="card">
        <h2>Jobs List</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Company</th>
              <th>Skills</th>
              <th>Rating</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($job = $jobs->fetch_assoc()): ?>
              <tr>
                <td><?= $job['id'] ?></td>
                <td><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['company_name']) ?></td>
                <td><?= htmlspecialchars(implode(', ', array_map('trim', explode(',', $job['skills'] ?? '')))) ?></td>
                <td><?= htmlspecialchars($job['rating']) ?></td>
                <td>
                  <a href="?edit_job=<?= $job['id'] ?>&section=jobs" class="btn">Edit</a>
                  <a href="?delete_job=<?= $job['id'] ?>&section=jobs" class="btn" onclick="return confirm('Delete this job?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <!--  Applications Section  -->
    <?php if ($section === 'applications'): ?>
      <div class="card">
        <h2>Applications</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Job ID</th>
              <th>Status</th>
              <th>Resume</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($app = $applications->fetch_assoc()): ?>
              <tr>
                <td><?= $app['id'] ?></td>
                <td><?= htmlspecialchars($app['name']) ?></td>
                <td><?= htmlspecialchars($app['email']) ?></td>
                <td><?= $app['job_id'] ?></td>
                <td><?= ucfirst(htmlspecialchars($app['status'])) ?></td>
                <td>
                  <?php if (!empty($app['resume'])): ?>
                    <a href="../uploads/resume/<?= htmlspecialchars($app['resume']) ?>" download>Download</a>
                  <?php else: ?>
                    No Resume
                  <?php endif; ?>
                </td>
                <td>
                  <a href="?update_app=<?= $app['id'] ?>&status=accept&section=applications" class="status-btn accept">Accept</a>
                  <a href="?update_app=<?= $app['id'] ?>&status=reject&section=applications" class="status-btn reject">Reject</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

      <!-- CATEGORIES SECTION -->
    <?php if ($section === 'categories'): ?>
      <div class="card">
        <h2><?= $editCategory ? "Edit Category" : "Add Category" ?></h2>
        <form method="post">
          <input type="hidden" name="id" value="<?= $editCategory['id'] ?? '' ?>">
          <input type="text" name="name" placeholder="Category Name" value="<?= $editCategory['name'] ?? '' ?>" required>
          <input type="text" name="icon" placeholder="Icon URL or class" value="<?= $editCategory['icon'] ?? '' ?>">
          <input type="number" name="openings" placeholder="Number of Openings" value="<?= $editCategory['openings'] ?? 0 ?>">
          <input type="hidden" name="category_form" value="1">
          <button type="submit"><?= $editCategory ? "Update" : "Save" ?> Category</button>
        </form>
      </div>
      <div class="card">
        <h2>Categories List</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Icon</th>
              <th>Openings</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($cat = $categories->fetch_assoc()): ?>
              <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td><?= htmlspecialchars($cat['icon']) ?></td>
                <td><?= $cat['openings'] ?></td>
                <td>
                  <a href="?edit_category=<?= $cat['id'] ?>&section=categories" class="btn">Edit</a>
                  <a href="?delete_category=<?= $cat['id'] ?>&section=categories" class="btn" onclick="return confirm('Delete this category?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <!-- End Categories -->

  </div>
</body>
</html>
