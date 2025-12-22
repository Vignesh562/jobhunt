

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us | JobHunt</title>
  <link rel="stylesheet" href="./assets/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
  <i class="ri-menu-line"></i>


  <style>
    :root {
      --primary-color: #6a38c2;
      --accent-color: #fa6021;
      --text-dark: #222;
      --text-light: #666;
      --background: #f7f7f9;
      --white: #ffffff;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    body {              
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: var(--background);
      color: var(--text-dark);
    }

    header {
      background: linear-gradient(90deg, #6a38c2, #fa6021);
      color: var(--white);
      text-align: center;
      padding: 80px 20px 60px;
    }

    header h1 {
      margin: 0;
      font-size: 3rem;
      font-weight: 700;
    }

    .section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .section h2 {
      text-align: center;
      font-size: 2rem;
      color: var(--primary-color);
      margin-bottom: 20px;
    }

    .section p {
      text-align: center;
      max-width: 800px;
      margin: 0 auto 40px;
      font-size: 1.1rem;
      color: var(--text-light);
    }

    .team {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .team-member {
      background: var(--white);
      border-radius: 12px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: var(--shadow);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .team-member:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 30px rgba(106, 56, 194, 0.2);
    }

    .team-member img {
      display: block;
      margin: 0 auto 15px; /* centers horizontally and gives bottom margin */
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid var(--primary-color);
}

    .team-member h3 {
      margin: 10px 0 5px;
      font-size: 1.2rem;
      color: var(--primary-color);
    }

    .team-member p {
      margin: 0;
      font-size: 0.95rem;
      color: var(--text-light);
    }

    footer {
      background: #fff;
      color: #888;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      border-top: 1px solid #eee;
      margin-top: 80px;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<header>
  <h1>About Us</h1>
</header>

<div class="section">
  <h2>Who We Are</h2>
  <p>
    <strong>JobHunt</strong> is your career companion. We're passionate about connecting talent with the right opportunities through innovation, technology, and trust. Whether you're a job seeker or recruiter, we’re here to simplify the hiring journey.
  </p>

  <h2>Our Mission</h2>
  <p>
    We aim to empower professionals by giving them access to great opportunities and helping businesses build their dream teams. Our tools are crafted to streamline the recruitment process and make career growth more accessible.
  </p>

  <h2>Meet the Team</h2>
  <div class="team">
    <div class="team-member">
      <img src="./assets/client-3.jpg" alt="Vignesh Kumar" />
      <h3>Vignesh Kumar</h3>
      <p>Founder & CEO</p>
    </div>
     <div class="team-member">
      <img src="./assets/client-2.jpg" alt="Ravi Patel" />
      <h3>Pankaj Kumar</h3>
      <p>CO-Founder</p>
    </div>
    <div class="team-member">
      <img src="./assets/client-5.jpg" alt="Priya Sharma" />
      <h3>Harshil Kumar</h3>
      <p>cheif Security Architect</p>
    </div>
    <div class="team-member">
      <img src="./assets/client-4.jpg" alt="Anjali Mehta" />
      <h3>Anjali Mehta</h3>
      <p>Lead HR</p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>

