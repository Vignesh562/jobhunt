<section class="section__container job__container" id="job">
  <h2 class="section__header"><span>Latest & Top</span> Job Openings</h2>
  <p class="section__description">
    Discover Exciting New Opportunities and High-Demand Positions Available
    Now in Top Industries and Companies
  </p>
  <div class="job__grid">
    <?php
    include 'config.php';
    $sql = "SELECT * FROM jobs LIMIT 6";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo '
        <!-- send title instead of category -->
        <a href="job-categories.php?title='.urlencode($row["title"]).'" class="job__card" style="text-decoration:none; color:inherit;">
          <div class="job__card__header">
            <img src="'.$row["company_logo"].'" alt="job" />
            <div>
              <h5>'.$row["company_name"].'</h5>
              <h6>'.$row["location"].'</h6>
            </div>
          </div>
          <h4>'.$row["title"].'</h4>
          <p>'.$row["description"].'</p>
          <div class="job__card__footer">
            <span>'.$row["positions"].' Positions</span>
            <span>'.$row["job_type"].'</span>
            <span>'.$row["salary"].'</span>
          </div>
        </a>';
      }
    } else {
      echo "<p>No jobs available.</p>";
    }
    $conn->close();
    ?>
  </div>
</section>
