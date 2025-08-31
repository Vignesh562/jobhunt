<section class="section__container explore__container">
  <h2 class="section__header">
    <span>Countless Career Options</span> Are Waiting For You To Explore
  </h2>
  <p class="section__description">
    Discover a World of Exciting Opportunities and Endless Possibilities,
    and Find the Perfect Career Path to Shape Your Future.
  </p>
  <div class="explore__grid">
    <?php
    include 'config.php';
    $sql = "SELECT * FROM categories LIMIT 8"; 
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo '
        <div class="explore__card">
          <span><i class="'.$row["icon"].'"></i></span>
          <h4>'.$row["name"].'</h4>
          <p>'.$row["openings"].'+ jobs openings</p>
        </div>';
      }
    } else {
      echo "<p>No categories found.</p>";
    }
    $conn->close();
    ?>
  </div>
</section>
