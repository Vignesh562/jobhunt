<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav>
  <div class="nav__header">
    <div class="nav__logo">
      <a href="index.php" class="logo">Job<span>Hunt</span></a>
    </div>

    <!-- Toggle Button (Visible on small screens) -->
    <button class="nav__menu__btn" id="menu-btn" aria-label="Toggle navigation">
      <i class="ri-menu-line"></i>
    </button>
  </div>

  <!-- Navigation Links -->
  <ul class="nav__links" id="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="aboutus.php">About</a></li>
    <li><a href="job-categories.php">Jobs</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="sub.php">Subscription</a></li>
    <li><a href="track.php">Tracking</a></li>

    <?php if (isset($_SESSION['user'])): ?>
      <li style="display: flex; align-items: center; gap: 8px;">
        <!-- User Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             viewBox="0 0 24 24"
             style="flex-shrink: 0; color: #6a38c2;"
             aria-hidden="true" focusable="false">
          <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
          <path d="M4 21v-2a4 4 0 0 1 3-3.87" />
          <circle cx="12" cy="7" r="4" />
        </svg>

        <!-- Username -->
        <span>
          <?= htmlspecialchars($_SESSION['user']['username']) ?>
        </span>
      </li>
      <li><a href="logout.php" class="btn  "style="color: white;">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php" class="btn" style="color: white;">Login</a></li>
      <li><a href="signup.php" class="btn" style="color: white;">Signup</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- Script to toggle nav menu -->
<script>
  const menuBtn = document.getElementById('menu-btn');
  const navLinks = document.getElementById('nav-links');

  menuBtn.addEventListener('click', function () {
    navLinks.classList.toggle('show');
  });
</script>
