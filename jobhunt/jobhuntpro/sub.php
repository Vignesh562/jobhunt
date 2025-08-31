

<?php
session_start();
include 'navbar.php';

// Razorpay test keys - replace with your keys from Razorpay Dashboard
$razorpay_key_id = "rzp_test_your_test_key_id";
$razorpay_key_secret = "your_test_key_secret";

$error = "";
$success = "";

// Plans array
$plans = [
    [
        "name" => "Basic",
        "price" => 19900, // ₹199.00 in paise
        "duration" => "Monthly",
        "description" => "Ideal for individuals starting their job search.",
        "services" => [
            "Access to 50 job listings",
            "Email alerts",
            "Basic support"
        ]
    ],
    [
        "name" => "Standard",
        "price" => 49900, // ₹499.00
        "duration" => "Quarterly",
        "description" => "Perfect for frequent job seekers with added perks.",
        "services" => [
            "Access to 200 job listings",
            "Priority email alerts",
            "Resume review",
            "Chat support"
        ]
    ],
    [
        "name" => "Premium",
        "price" => 99900, // ₹999.00
        "duration" => "Yearly",
        "description" => "Best for professionals aiming for career growth.",
        "services" => [
            "Unlimited job listings",
            "Personalized job recommendations",
            "Resume & interview coaching",
            "24/7 dedicated support"
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Subscribe | JobHunt</title>
  <link rel="stylesheet" href="./assets/style.css" />
  

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
      margin: 0;
      background: #f9f9f9;
      font-family: 'Poppins', sans-serif;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 0 15px;
    }

    main {
      padding: 60px 0; /* Space between navbar and content */
      flex-grow: 1;
      width: 100%;
      max-width: 1200px;
      box-sizing: border-box;
    }

    h1 {
      font-weight: 700;
      margin-bottom: 30px;
      font-size: 2.2rem;
      color: #222;
      text-align: center;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 28px;
      max-width: 1100px;
      width: 100%;
    }

    .plan-card {
      flex: 1 1 280px;
      max-width: 320px;
      background: #fff;
      border-radius: 16px;
      padding: 28px 24px 32px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.07);
      transition: box-shadow 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      border: 2px solid transparent;
      box-sizing: border-box;
      user-select: none;
      position: relative;
      outline-offset: 4px;
      outline-color: transparent;
      outline-style: solid;
      outline-width: 2px;
    }

    /* Hover/focus effect: single colored border with shadow & slight lift */
    .plan-card:hover,
    .plan-card:focus-within {
      box-shadow: 0 12px 25px rgba(106, 56, 194, 0.25);
      border-color: #fa6021; /* single orange border */
      transform: translateY(-6px);
      outline-color: #fa6021;
    }

    .plan-header {
      font-weight: 700;
      font-size: 1.3rem;
      margin-bottom: 8px;
      color: #6a38c2;
      letter-spacing: 0.04em;
      text-align: center;
      text-transform: uppercase;
    }

    .price {
      font-weight: 700;
      font-size: 2rem;
      color: #fa6021;
      text-align: center;
      margin-bottom: 4px;
    }

    .duration {
      font-weight: 600;
      font-size: 0.9rem;
      color: #555;
      margin-bottom: 16px;
      text-align: center;
    }

    .description {
      font-size: 0.95rem;
      color: #444;
      margin-bottom: 20px;
      text-align: center;
      min-height: 48px;
      line-height: 1.3;
    }

    ul.services {
      list-style: none;
      padding: 0;
      margin: 0 0 26px 0;
      flex-grow: 1;
    }

    ul.services li {
      font-size: 0.9rem;
      padding-left: 20px;
      margin-bottom: 12px;
      position: relative;
      color: #333;
    }

    ul.services li::before {
      content: '✓';
      color: #6a38c2;
      position: absolute;
      left: 0;
      top: 0;
      font-weight: 700;
    }

    /* Hide radio input */
    input[type="radio"] {
      display: none;
    }

    /* Highlight selected plan with single border and shadow */
    input[type="radio"]:checked + .plan-card {
      border-color: #fa6021;
      box-shadow: 0 14px 30px rgba(250, 96, 33, 0.4);
      transform: translateY(-8px);
      outline-color: #fa6021;
    }

    /* Subscribe button container to align horizontally under cards */
    .btn-container {
      width: 100%;
      max-width: 1100px;
      margin-top: 30px;
      display: flex;
      justify-content: center;
    }

    button.subscribe-btn {
      background: linear-gradient(45deg, #6a38c2, #fa6021);
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: 700;
      font-size: 1.1rem;
      padding: 12px 40px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
      box-shadow: 0 5px 12px rgba(250, 96, 33, 0.3);
      user-select: none;
      outline-offset: 3px;
      outline-color: transparent;
      outline-style: solid;
      outline-width: 2px;
    }

    button.subscribe-btn:hover,
    button.subscribe-btn:focus {
      background: linear-gradient(45deg, #fa6021, #6a38c2);
      outline-color: #fa6021;
      outline-style: solid;
      outline-width: 2px;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(106, 56, 194, 0.5);
    }

    /* Footer spacing */
    footer {
      margin-top: 60px;
      width: 100%;
      max-width: 1200px;
      padding: 20px 15px;
      box-sizing: border-box;
      text-align: center;
      font-size: 0.9rem;
      color: #666;
      border-top: 1px solid #ddd;
    }

    /* Responsive tweaks */
    @media (max-width: 400px) {
      .plan-card {
        flex: 1 1 100%;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>

  <main>
    <h1>Choose Your Subscription Plan</h1>

    <form id="subscriptionForm" method="POST" action="#" aria-label="Subscription Plans" novalidate>
      <?php foreach ($plans as $idx => $plan): ?>
        <input type="radio" id="plan<?= $idx ?>" name="plan" value="<?= htmlspecialchars($plan['name']) ?>" required>
        <label for="plan<?= $idx ?>" class="plan-card" tabindex="0">
          <div class="plan-header"><?= htmlspecialchars($plan['name']) ?></div>
          <div class="price">₹<?= number_format($plan['price'] / 100, 2) ?></div>
          <div class="duration"><?= htmlspecialchars($plan['duration']) ?></div>
          <div class="description"><?= htmlspecialchars($plan['description']) ?></div>
          <ul class="services">
            <?php foreach ($plan['services'] as $service): ?>
              <li><?= htmlspecialchars($service) ?></li>
            <?php endforeach; ?>
          </ul>
        </label>
      <?php endforeach; ?>

      <div class="btn-container">
        <button type="submit" class="subscribe-btn" aria-label="Subscribe to selected plan">Subscribe Now</button>
      </div>
    </form>
  </main>

  <?php include 'footer.php'; ?>

  <!-- Razorpay Checkout script -->
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    const razorpayKey = "<?= $razorpay_key_id ?>";
    const plans = <?= json_encode($plans) ?>;

    document.getElementById('subscriptionForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const selectedPlanRadio = document.querySelector('input[name="plan"]:checked');
      if (!selectedPlanRadio) {
        alert('Please select a subscription plan.');
        return;
      }

      const planName = selectedPlanRadio.value;
      const plan = plans.find(p => p.name === planName);
      if (!plan) {
        alert('Selected plan not found.');
        return;
      }

      const options = {
        "key": razorpayKey,
        "amount": plan.price,
        "currency": "INR",
        "name": "JobHunt",
        "description": plan.name + " Plan Subscription",
        "image": "https://yourdomain.com/logo.png", // Optional - replace with your logo URL
        "handler": function (response){
          alert("Payment successful. Razorpay Payment ID: " + response.razorpay_payment_id);

          // TODO: Send payment id and plan info to backend for verification and subscription activation
        },
        "prefill": {
          "name": "<?php echo isset($_SESSION['user']['username']) ? htmlspecialchars($_SESSION['user']['username']) : ''; ?>",
          "email": "<?php echo isset($_SESSION['user']['email']) ? htmlspecialchars($_SESSION['user']['email']) : ''; ?>"
        },
        "theme": {
          "color": "#6a38c2"
        }
      };

      const rzp = new Razorpay(options);
      rzp.open();
    });
  </script>

</body>
</html>
