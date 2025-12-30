<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coming Soon</title>
  <style>
    /* General Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: radial-gradient(circle, #0d0d0d, #1a1a1a, #262626);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
      overflow: hidden;
    }

    .coming-soon-container {
      max-width: 600px;
      padding: 40px;
      background: rgba(255, 0, 0, 0.1);
      border: 2px solid rgba(255, 0, 0, 0.5);
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(255, 0, 0, 0.5);
      opacity: 0; /* Start hidden for animation */
      transform: scale(0.8); /* Start smaller for animation */
    }

    .coming-soon-container h1 {
      font-size: 48px;
      font-weight: 700;
      margin-bottom: 15px;
      color: #ff0000;
      text-transform: uppercase;
      letter-spacing: 3px;
      text-shadow: 0 0 10px rgba(255, 0, 0, 0.8);
      opacity: 0; /* Start hidden for animation */
    }

    .coming-soon-container p {
      font-size: 18px;
      margin-bottom: 20px;
      color: #ddd;
      line-height: 1.6;
      opacity: 0; /* Start hidden for animation */
    }

    .coming-soon-container .countdown {
      font-size: 20px;
      font-weight: 500;
      margin-bottom: 20px;
      color: #ff4500;
      text-shadow: 0 0 8px rgba(255, 69, 0, 0.8);
      opacity: 0; /* Start hidden for animation */
    }

    .coming-soon-container .btn {
      display: inline-block;
      padding: 12px 25px;
      font-size: 16px;
      font-weight: 500;
      color: #fff;
      background: linear-gradient(90deg, #ff0000, #ff4500);
      border: none;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
      opacity: 0; /* Start hidden for animation */
    }

    .coming-soon-container .btn:hover {
      background: linear-gradient(90deg, #ff4500, #ff0000);
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.8);
      transform: scale(1.05);
    }

    @media (max-width: 480px) {
      .coming-soon-container h1 {
        font-size: 32px;
      }

      .coming-soon-container p {
        font-size: 14px;
      }

      .coming-soon-container .countdown {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>
  <div class="coming-soon-container">
    <h1>Coming Soon</h1>
    <p>Heroes are assembling to bring you this feature. Stay tuned for updates!</p>
    <div class="countdown" id="countdown">Launching in: 10 days</div>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
  </div>

  <!-- GSAP Library -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script>
    // GSAP Animations
    const container = document.querySelector('.coming-soon-container');
    const title = document.querySelector('.coming-soon-container h1');
    const description = document.querySelector('.coming-soon-container p');
    const countdown = document.querySelector('.countdown');
    const button = document.querySelector('.btn');

    // Timeline for animations
    gsap.timeline()
      .to(container, { opacity: 1, scale: 1, duration: 1, ease: "power2.out" })
      .to(title, { opacity: 1, y: 0, duration: 0.8, ease: "power2.out" }, "-=0.5")
      .to(description, { opacity: 1, y: 0, duration: 0.8, ease: "power2.out" }, "-=0.4")
      .to(countdown, { opacity: 1, y: 0, duration: 0.8, ease: "power2.out" }, "-=0.3")
      .to(button, { opacity: 1, y: 0, duration: 0.8, ease: "power2.out" }, "-=0.2");

    // Countdown Timer
    const countdownElement = document.getElementById('countdown');
    const launchDate = new Date();
    launchDate.setDate(launchDate.getDate() + 10); // Set launch date to 10 days from now

    function updateCountdown() {
      const now = new Date();
      const timeLeft = launchDate - now;

      if (timeLeft <= 0) {
        countdownElement.textContent = "We're live!";
        return;
      }

      const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
      const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

      countdownElement.textContent = `Launching in: ${days}d ${hours}h ${minutes}m ${seconds}s`;
    }

    setInterval(updateCountdown, 1000);
  </script>
</body>
</html>