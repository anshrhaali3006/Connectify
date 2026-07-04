<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connectify | Chat & Connect Instantly</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="landing.css">
<style>
 

</style>
</head>


<body>
    <nav class="navbar navbar-expand-lg neon-nav">
      <div class="container-fluid px-4 p-3">
        <a class="navbar-brand logo" href="#">Connectify</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
          <span><i class="fas fa-bars"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link" href="#hero">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#features">Features</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#how">How it Works</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#faq">FAQ</a>
            </li>
            <li class="nav-item">
              <a href="login.php" class="btn signin-btn ms-lg-3 mt-3 mt-lg-0">Sign In</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

  <section class="hero" id="hero">
    <div class="particles"></div> <!-- Subtle dot grid -->
    <svg class="neon-shape" viewBox="0 0 600 600">
      <defs>
        <radialGradient id="grad" cx="50%" cy="50%" r="50%">
          <stop offset="0%" stop-color="#00ffee" />
          <stop offset="100%" stop-color="#a000ff" stop-opacity="0" />
        </radialGradient>
      </defs>
      <circle cx="300" cy="300" r="150" fill="url(#grad)">
        <animate attributeName="r" values="100;150;100" dur="8s" repeatCount="indefinite" />
      </circle>
    </svg>

    <div class="hero-content">
      <div class="hero-text">
        <div class="hero-icon">
          <i class="fas fa-paper-plane"></i>
        </div>
        <h1 id="typewriter"></h1>
        <p>Stay <span class="highlight">private</span>, stay <span class="highlight">stylish</span> — your world of
          messaging, reimagined in neon.</p>
        <a href="signup.php" class="cta-btn2">Get Started</a>
      </div>
    </div>
  </section>

  <section class="section features" id="features">
    <div class="feature-card" data-aos="fade-right">
      <i class="fas fa-user-shield"></i>
      <h4>Private & Secure</h4>
      <p>End-to-end encrypted chats to protect your conversations.</p>
    </div>
    <div class="feature-card" data-aos="fade-up">
      <i class="fas fa-globe"></i>
      <h4>Real-Time Sync</h4>
      <p>Stay updated across all devices instantly and seamlessly.</p>
    </div>
    <div class="feature-card" data-aos="fade-left">
      <i class="fas fa-bolt"></i>
      <h4>Fast & Minimal</h4>
      <p>Designed for speed with a clean and minimal UI experience.</p>
    </div>
  </section>

  <section class="section how-it-works" id="how">
    <div class="step-card" data-aos="fade-right">
      <i class="fas fa-user-plus"></i>
      <h4>Create Account</h4>
      <p>Quick signup in just seconds — no clutter, no spam.</p>
    </div>
    <div class="step-card" data-aos="fade-up">
      <i class="fas fa-users"></i>
      <h4>Add Friends</h4>
      <p>Connect with friends and build your private chat circles.</p>
    </div>
    <div class="step-card" data-aos="fade-left">
      <i class="fas fa-comments"></i>
      <h4>Start Chatting</h4>
      <p>Enjoy secure, real-time conversations that glow.</p>
    </div>
  </section>

  <section class="section chat-preview" data-aos="zoom-in">
    <h2 style="font-family: Orbitron; color: var(--cyan); margin-bottom: 30px;">Live Chat Preview</h2>
    <img src="chat.jpeg" alt="Chat UI Preview" />
    <p style="margin-top: 15px; color: #ccc;">Experience Connectify’s cyber chatroom in action.</p>
  </section>

  <section class="section faq-section" id="faq">
    <h2 style="font-family: Orbitron; color: var(--cyan); text-align: center; margin-bottom: 30px;">Frequently Asked
      Questions</h2>

    <div class="faq" data-aos="fade-up">
      <div class="faq-header">
        <i class="fas fa-question-circle"></i>
        <h4>Is Connectify free to use?</h4>
        <i class="fas fa-chevron-down toggle-icon"></i>
      </div>
      <div class="faq-body">
        <p>Yes! Connectify is completely free for personal use.</p>
      </div>
    </div>

    <div class="faq" data-aos="fade-up">
      <div class="faq-header">
        <i class="fas fa-mobile-alt"></i>
        <h4>Does it work on mobile?</h4>
        <i class="fas fa-chevron-down toggle-icon"></i>
      </div>
      <div class="faq-body">
        <p>Absolutely — our design is fully responsive across devices.</p>
      </div>
    </div>

    <div class="faq" data-aos="fade-up">
      <div class="faq-header">
        <i class="fas fa-lock"></i>
        <h4>How secure is my data?</h4>
        <i class="fas fa-chevron-down toggle-icon"></i>
      </div>
      <div class="faq-body">
        <p>We use top-tier encryption and never store your messages permanently.</p>
      </div>
    </div>
  </section>

  <section class="final-cta">
    <h2>Ready to chat your way?</h2>
    <a href="signup.php"><button class="cta-btn2">Create Account Now</button></a>
  </section>

  <footer>
    <div class="container">
      <div class="row justify-content-between text-center text-md-start">
        <div class="col-md-4 mb-3 mx-auto">
          <h5>Connectify</h5>
          <p>Secure. Stylish. Seamless chatting reimagined in neon.</p>
        </div>
        <div class="col-md-4 mb-3 mx-auto">
          <h6>Quick Links</h6>
          <ul class="list-unstyled">
            <li><a href="#features">Features</a></li>
            <li><a href="#how">How it Works</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="login.php">Login</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-3 mx-auto tex">
          <h6>Follow Us</h6>
          <div class="d-flex gap-3 justify-content-center justify-content-md-start">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
          </div>
        </div>
      </div>
      <hr style="border-color: #2c2c54;" />
      <p class="text-center" style="color: #aaa;">&copy; 2025 Connectify.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
    $(document).ready(function () {
      $(".faq-header").click(function () {
        const faq = $(this).parent();
        $(".faq").not(faq).removeClass("open").find(".faq-body").slideUp();
        $(".faq").not(faq).find(".toggle-icon").removeClass("rotate");
        faq.toggleClass("open");
        faq.find(".faq-body").slideToggle();
      });
    });
    window.addEventListener('DOMContentLoaded', () => {
      const target = document.getElementById('typewriter');
      target.textContent = 'Chat. Connect. Conquer.';
    });



  </script>
</body>

</html>