

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Services | JobHunt</title>
  <link rel="stylesheet" href="./assets/style.css" />
  <style>
    :root {
      --primary: #6a38c2;
      --secondary: #fa6021;
      --text-dark: #222;
      --text-light: #666;
      --white: #fff;
      --bg: #f7f7fa;
      --card-bg: #ffffffee;
      --shadow: 0 6px 30px rgba(0, 0, 0, 0.08);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text-dark);
      line-height: 1.6;
    }

    header {
      background: linear-gradient(to right, var(--primary), var(--secondary));
      padding: 100px 20px 60px;
      text-align: center;
      color: var(--white);
      position: relative;
    }

    header::after {
      content: '';
      background: url('https://www.transparenttextures.com/patterns/cubes.png');
      opacity: 0.2;
      position: absolute;
      inset: 0;
      z-index: 0;
    }

    header h1 {
      font-size: 3rem;
      margin-bottom: 10px;
      position: relative;
      z-index: 1;
    }

    header p {
      font-size: 1.1rem;
      opacity: 0.9;
      position: relative;
      z-index: 1;
    }

    .services-section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .service-card {
      background: var(--card-bg);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
      backdrop-filter: blur(4px);
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 35px rgba(106, 56, 194, 0.2);
    }

    .service-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .service-content {
      padding: 20px;
    }

    .service-content h3 {
      color: var(--primary);
      font-size: 1.25rem;
      margin-bottom: 10px;
    }

    .service-content p {
      color: var(--text-light);
      font-size: 0.95rem;
    }

    footer {
      text-align: center;
      margin-top: 80px;
      font-size: 0.9rem;
      padding: 20px;
      color: var(--text-light);
      background: #fff;
      border-top: 1px solid #eee;
    }

    @media screen and (max-width: 500px) {
      header h1 {
        font-size: 2.2rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Our Services</h1>
    <p>Explore the benefits and solutions we provide to accelerate your career success</p>
  </header>

  <section class="services-section">
    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80" alt="Job Recommendation">
      <div class="service-content">
        <h3>Job Recommendation</h3>
        <p>AI-powered personalized job matches tailored to your skills, experience, and aspirations.</p>
      </div>
    </div>

    <div class="service-card">
      <img src="assets/offer-2.jpg" alt="Portfolio Building">
      <div class="service-content">
        <h3>Create & Build Portfolio</h3>
        <p>Showcase your expertise with professional portfolio design and gain employer attention.</p>
      </div>
    </div>

    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80" alt="Career Consultation">
      <div class="service-content">
        <h3>Career Consultation</h3>
        <p>One-on-one expert guidance to help you navigate your career path and opportunities.</p>
      </div>
    </div>

    <div class="service-card">
      <img src="assets/offer-3.jpg" alt="Resume Builder">
      <div class="service-content">
        <h3>Smart Resume Builder</h3>
        <p>Create industry-ready resumes with our intelligent builder that increases your chances of selection.</p>
      </div>
    </div>

    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80" alt="Skill Development">
      <div class="service-content">
        <h3>Skill Development</h3>
        <p>Access exclusive learning resources to upskill yourself and stay ahead in the competition.</p>
      </div>
    </div>

    <div class="service-card">
      <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80" alt="Interview Prep">
      <div class="service-content">
        <h3>Interview Preparation</h3>
        <p>Get mock interviews, expert tips, and insights to boost your confidence and performance.</p>
      </div>
    </div>
  </section>

  
  
</body>
</html>
<?php include 'footer.php'; ?>