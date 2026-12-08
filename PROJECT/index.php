<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CareConnect</title>
  <!--
  TemplateMo 622 Clearwave
  https://templatemo.com/tm-622-clearwave
  Free for personal and commercial use
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,300&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="Assets/Templates/Main/templatemo-622-clearwave.css" />
  <style>
    .care-card-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 22px;
      margin-top: 44px;
    }

    .care-card {
      padding: 30px;
      border: 1px solid rgba(26, 122, 110, 0.14);
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.74);
      box-shadow: 0 18px 50px rgba(13, 30, 28, 0.08);
    }

    .care-card-icon {
      width: 46px;
      height: 46px;
      border-radius: 14px;
      display: grid;
      place-items: center;
      margin-bottom: 18px;
      color: #fff;
      font-weight: 700;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
    }

    .care-card h3 {
      margin: 0 0 12px;
      color: var(--dark);
      font-size: 1.35rem;
    }

    .care-card p {
      margin: 0 0 22px;
      color: var(--text-muted);
      line-height: 1.7;
    }

    .care-link {
      color: var(--accent);
      font-weight: 700;
      text-decoration: none;
    }

    .care-dashboard-list {
      display: grid;
      gap: 12px;
      margin-top: 20px;
    }

    .care-dashboard-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 14px 16px;
      border-radius: 14px;
      background: rgba(248, 252, 251, 0.9);
      border: 1px solid rgba(26, 122, 110, 0.12);
      color: var(--dark);
      font-weight: 600;
    }

    .care-status {
      color: var(--accent);
      font-size: 0.85rem;
      white-space: nowrap;
    }

    .care-steps {
      counter-reset: care-step;
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
      margin-top: 44px;
    }

    .care-step {
      position: relative;
      padding: 28px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.78);
      border: 1px solid rgba(26, 122, 110, 0.12);
    }

    .care-step::before {
      counter-increment: care-step;
      content: "0" counter(care-step);
      display: block;
      margin-bottom: 16px;
      color: var(--accent);
      font-weight: 800;
      letter-spacing: 0.08em;
    }

    .care-step h3 {
      margin: 0 0 10px;
      color: var(--dark);
      font-size: 1.05rem;
    }

    .care-step p {
      margin: 0;
      color: var(--text-muted);
      line-height: 1.65;
      font-size: 0.95rem;
    }

    .register-dropdown {
      position: relative;
      display: inline-block;
    }

    .register-toggle {
      cursor: pointer;
      border: 0;
      font-family: inherit;
    }

    .register-menu {
      position: absolute;
      right: 0;
      top: calc(100% + 10px);
      width: 230px;
      padding: 10px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.96);
      border: 1px solid rgba(26, 122, 110, 0.16);
      box-shadow: 0 18px 45px rgba(13, 30, 28, 0.16);
      opacity: 0;
      visibility: hidden;
      transform: translateY(8px);
      transition: all 0.2s ease;
      z-index: 20;
    }

    .register-dropdown:hover .register-menu,
    .register-dropdown:focus-within .register-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .register-menu a {
      display: block;
      padding: 12px 14px;
      border-radius: 12px;
      color: var(--dark);
      text-decoration: none;
      font-weight: 700;
    }

    .register-menu a span {
      display: block;
      margin-top: 3px;
      color: var(--text-muted);
      font-size: 0.84rem;
      font-weight: 500;
    }

    .register-menu a:hover {
      background: rgba(26, 122, 110, 0.08);
      color: var(--accent);
    }

    .hero-actions .register-menu,
    .cta-actions .register-menu {
      left: 0;
      right: auto;
    }

    @media (max-width: 900px) {
      .care-card-grid,
      .care-steps {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation">
    <a href="#services">Services</a>
    <a href="#users">For Users</a>
    <a href="#process">How It Works</a>
    <a href="#faq">FAQ</a>
    <a href="Guest/Login.php" class="mobile-cta btn-primary">Login</a>
    <a href="Guest/Userreg.php">Register as Patient</a>
    <a href="Guest/Homenursereg.php">Register as Home Nurse</a>
    <a href="Guest/Pharmacyreg.php">Register as Pharmacy</a>
  </div>

  <nav class="nav" id="mainNav" role="navigation" aria-label="Main navigation">
    <div class="nav-inner">
      <a href="#" class="nav-logo">Care<span>Connect</span></a>
      <ul class="nav-links" role="list">
        <li><a href="#services">Services</a></li>
        <li><a href="#users">Users</a></li>
        <li><a href="#process">How It Works</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ul>
      <div class="nav-cta">
        <a href="Guest/Login.php" class="btn-ghost">Sign in</a>
        <div class="register-dropdown">
          <button type="button" class="btn-primary register-toggle">Register As</button>
          <div class="register-menu">
            <a href="Guest/Userreg.php">Patient <span>Create a patient account</span></a>
            <a href="Guest/Homenursereg.php">Home Nurse <span>Apply as a care provider</span></a>
            <a href="Guest/Pharmacyreg.php">Pharmacy <span>Register a pharmacy account</span></a>
          </div>
        </div>
      </div>
      <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-content">
          <div class="hero-badge reveal">
            <div class="hero-badge-dot">+</div>
            <span>Home nursing, medicine support, and health records in one place</span>
          </div>
          <h1 class="hero-title reveal reveal-delay-1">
            Care at home,<br><em>made simple.</em>
          </h1>
          <p class="hero-sub reveal reveal-delay-2">
            CareConnect helps patients find trusted home nurses, send prescriptions to pharmacies, manage bookings, payments, complaints, and feedback in one place.
          </p>
          <div class="hero-actions reveal reveal-delay-3">
            <div class="register-dropdown">
              <button type="button" class="btn-primary-lg register-toggle">
                Register As
                <span class="btn-arrow">-></span>
              </button>
              <div class="register-menu">
                <a href="Guest/Userreg.php">Patient <span>Book nurses and send prescriptions</span></a>
                <a href="Guest/Homenursereg.php">Home Nurse <span>Manage services and bookings</span></a>
                <a href="Guest/Pharmacyreg.php">Pharmacy <span>Handle medicine requests</span></a>
              </div>
            </div>
            <a href="Guest/Login.php" class="btn-outline-lg">
              <span>+</span> Login
            </a>
          </div>
          <div class="hero-trust reveal reveal-delay-4">
            <div class="trust-item">Home Nurse Booking</div>
            <div class="trust-divider"></div>
            <div class="trust-item">Pharmacy Requests</div>
            <div class="trust-divider"></div>
            <div class="trust-item">Delivery Tracking</div>
          </div>
        </div>
        <div class="hero-visual reveal reveal-delay-2">
          <div class="hero-dashboard">
            <div class="dashboard-bar">
              <div class="db-dot"></div><div class="db-dot"></div><div class="db-dot"></div>
            </div>
            <div class="dashboard-body">
              <div class="db-header">
                <div class="db-title">CareConnect Dashboard</div>
                <div class="db-tag">Live</div>
              </div>
              <div class="care-dashboard-list">
                <div class="care-dashboard-item"><span>Book a home nurse</span><span class="care-status">Available</span></div>
                <div class="care-dashboard-item"><span>Send prescription</span><span class="care-status">Fast request</span></div>
                <div class="care-dashboard-item"><span>Track medicine orders</span><span class="care-status">Updated</span></div>
                <div class="care-dashboard-item"><span>Complete payments</span><span class="care-status">Simple</span></div>
              </div>
              <div class="db-stats">
                <div class="db-stat">
                  <div class="db-stat-val">24<span style="font-size:.9rem;color:var(--accent)">/7</span></div>
                  <div class="db-stat-label">Care Access</div>
                  <div class="db-stat-change">Online</div>
                </div>
                <div class="db-stat">
                  <div class="db-stat-val">3<span style="font-size:.9rem;color:var(--accent)">+</span></div>
                  <div class="db-stat-label">User Roles</div>
                  <div class="db-stat-change">Connected</div>
                </div>
                <div class="db-stat">
                  <div class="db-stat-val">1<span style="font-size:.9rem;color:var(--accent)"> place</span></div>
                  <div class="db-stat-label">Care Records</div>
                  <div class="db-stat-change">Managed</div>
                </div>
              </div>
            </div>
          </div>
          <div class="hero-float-badge">
            <div class="float-badge-icon">+</div>
            <div class="float-badge-text">
              <strong>Nurse booking</strong>
              <span>Request and payment tracking</span>
            </div>
          </div>
          <div class="hero-float-badge-2">
            <div class="float-badge-2-val">Rx</div>
            <div class="float-badge-2-label">Pharmacy support</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="ticker-section">
    <div class="ticker-label">Designed for the CareConnect workflow</div>
    <div class="ticker-track-wrap">
      <div class="ticker-track">
        <div class="ticker-item">Patients</div><div class="ticker-dot"></div>
        <div class="ticker-item">Home Nurses</div><div class="ticker-dot"></div>
        <div class="ticker-item">Pharmacies</div><div class="ticker-dot"></div>
        <div class="ticker-item">Bookings</div><div class="ticker-dot"></div>
        <div class="ticker-item">Prescriptions</div><div class="ticker-dot"></div>
        <div class="ticker-item">Delivery OTP</div><div class="ticker-dot"></div>
        <div class="ticker-item">Payments</div><div class="ticker-dot"></div>
        <div class="ticker-item">Feedback</div><div class="ticker-dot"></div>
        <div class="ticker-item">Patients</div><div class="ticker-dot"></div>
        <div class="ticker-item">Home Nurses</div><div class="ticker-dot"></div>
        <div class="ticker-item">Pharmacies</div><div class="ticker-dot"></div>
        <div class="ticker-item">Bookings</div><div class="ticker-dot"></div>
        <div class="ticker-item">Prescriptions</div><div class="ticker-dot"></div>
        <div class="ticker-item">Delivery OTP</div><div class="ticker-dot"></div>
        <div class="ticker-item">Payments</div><div class="ticker-dot"></div>
        <div class="ticker-item">Feedback</div><div class="ticker-dot"></div>
      </div>
    </div>
  </div>

  <section class="features-section" id="services">
    <div class="container">
      <div class="features-header">
        <div class="section-label reveal">CareConnect Services</div>
        <h2 class="section-title reveal reveal-delay-1">Essential care tools<br><em>for everyday needs</em></h2>
        <p class="section-sub reveal reveal-delay-2">A simple front door for the main services already built into your project.</p>
      </div>

      <div class="care-card-grid">
        <div class="care-card reveal">
          <div class="care-card-icon">01</div>
          <h3>Home nurse booking</h3>
          <p>Users can search nurses, select services, book care dates, track booking status, and complete payments.</p>
          <a class="care-link" href="Guest/Userreg.php">Register as user</a>
        </div>
        <div class="care-card reveal reveal-delay-1">
          <div class="care-card-icon">02</div>
          <h3>Medicine requests</h3>
          <p>Users can choose an approved pharmacy, upload or send prescription details, and follow medicine request updates.</p>
          <a class="care-link" href="Guest/Pharmacyreg.php">Register pharmacy</a>
        </div>
        <div class="care-card reveal reveal-delay-2">
          <div class="care-card-icon">03</div>
          <h3>Payments and delivery</h3>
          <p>Users can pay advance and final amounts, while pharmacies confirm medicine delivery using OTP verification.</p>
          <a class="care-link" href="Guest/Login.php">Open account</a>
        </div>
      </div>
    </div>
  </section>

  <section class="features-section" id="users">
    <div class="container">
      <div class="feature-row">
        <div class="feature-content reveal">
          <div class="feature-number">For Patients</div>
          <h3 class="feature-title">Find support without confusion</h3>
          <p class="feature-desc">CareConnect gives users one place to book nurses, manage medicine requests, raise complaints, complete payments, and add feedback.</p>
          <div class="feature-checklist">
            <div class="feature-check"><div class="check-icon">+</div><span>View available home nurses</span></div>
            <div class="feature-check"><div class="check-icon">+</div><span>Track booking and payment status</span></div>
            <div class="feature-check"><div class="check-icon">+</div><span>Send prescriptions to pharmacies</span></div>
          </div>
          <div class="hero-actions" style="margin-top:28px">
            <a href="Guest/Userreg.php" class="btn-primary">User Registration</a>
            <a href="Guest/Login.php" class="btn-ghost">Login</a>
          </div>
        </div>
        <div class="feature-visual reveal reveal-delay-1">
          <div class="feature-visual-inner">
            <div class="fv-card">
              <div class="fv-card-label">User Care Flow</div>
              <div class="fv-list" style="margin-top:8px">
                <div class="fv-list-item"><span class="fv-list-name">Search nurse</span><span class="fv-pill green">Ready</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Book service</span><span class="fv-pill blue">Online</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Send prescription</span><span class="fv-pill dim">Simple</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Submit feedback</span><span class="fv-pill green">Ready</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="feature-row reverse">
        <div class="feature-content reveal">
          <div class="feature-number">For Providers</div>
          <h3 class="feature-title">Nurses and pharmacies stay connected</h3>
          <p class="feature-desc">Home nurses can manage services and bookings. Pharmacies can view medicine requests, update order amounts, and handle delivery progress.</p>
          <div class="feature-checklist">
            <div class="feature-check"><div class="check-icon">+</div><span>Home nurse service selection</span></div>
            <div class="feature-check"><div class="check-icon">+</div><span>Booking acceptance and updates</span></div>
            <div class="feature-check"><div class="check-icon">+</div><span>Pharmacy medicine request management</span></div>
          </div>
          <div class="hero-actions" style="margin-top:28px">
            <a href="Guest/Homenursereg.php" class="btn-primary">Nurse Registration</a>
            <a href="Guest/Pharmacyreg.php" class="btn-ghost">Pharmacy Registration</a>
          </div>
        </div>
        <div class="feature-visual reveal reveal-delay-1">
          <div class="feature-visual-inner">
            <div class="fv-row">
              <div class="fv-card">
                <div class="fv-card-label">Nurse Portal</div>
                <div class="fv-card-val">Bookings</div>
                <div class="fv-card-bar"><div class="fv-card-bar-fill" style="width:82%"></div></div>
              </div>
              <div class="fv-card">
                <div class="fv-card-label">Pharmacy Portal</div>
                <div class="fv-card-val">Orders</div>
                <div class="fv-card-bar"><div class="fv-card-bar-fill" style="width:74%"></div></div>
              </div>
            </div>
            <div class="fv-card">
              <div class="fv-card-label">Admin Controls</div>
              <div class="fv-list" style="margin-top:8px">
                <div class="fv-list-item"><span class="fv-list-name">Approve pharmacies</span><span class="fv-pill green">Managed</span></div>
                <div class="fv-list-item"><span class="fv-list-name">View complaints</span><span class="fv-pill blue">Tracked</span></div>
                <div class="fv-list-item"><span class="fv-list-name">Set service charges</span><span class="fv-pill dim">Updated</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="features-section" id="process">
    <div class="container">
      <div class="features-header">
        <div class="section-label reveal">How It Works</div>
        <h2 class="section-title reveal reveal-delay-1">From registration<br><em>to care completion</em></h2>
      </div>
      <div class="care-steps">
        <div class="care-step reveal">
          <h3>Create an account</h3>
          <p>Users, home nurses, and pharmacies register through their dedicated pages.</p>
        </div>
        <div class="care-step reveal reveal-delay-1">
          <h3>Login safely</h3>
          <p>The login page redirects each role to the correct dashboard.</p>
        </div>
        <div class="care-step reveal reveal-delay-2">
          <h3>Request service</h3>
          <p>Users book nurses, send prescriptions, complete payments, and view progress.</p>
        </div>
        <div class="care-step reveal reveal-delay-3">
          <h3>Track updates</h3>
          <p>Bookings, medicine requests, payments, complaints, and feedback remain visible.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="faq-section" id="faq">
    <div class="container">
      <div class="faq-inner">
        <div class="faq-sidebar reveal">
          <div class="section-label">FAQ</div>
          <h2 class="section-title">Questions,<br><em>answered</em></h2>
          <p class="section-sub">Quick answers for the main CareConnect users and providers.</p>
        </div>
        <div class="faq-list reveal reveal-delay-1">
          <div class="faq-item open">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="true">
              Who can use CareConnect?
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">CareConnect supports users, home nurses, pharmacies, and admins through separate dashboards.</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              Can users book home nurses?
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">Yes. Users can view available nurses, choose service dates, book care, and track payment and booking status.</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              Can pharmacies register?
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">Yes. Pharmacies can register and login after admin approval to manage medicine requests.</div></div>
          </div>
          <div class="faq-item">
            <div class="faq-question" tabindex="0" role="button" aria-expanded="false">
              Where do I login?
              <div class="faq-icon">+</div>
            </div>
            <div class="faq-answer"><div class="faq-answer-inner">Use the Login button on this page. CareConnect will route users, nurses, pharmacies, and admins to their matching home page.</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container">
      <div class="cta-inner reveal">
        <div class="cta-content">
          <div class="cta-label">Get Started Today</div>
          <h2 class="cta-title">Start your<br><em>CareConnect journey</em></h2>
          <p class="cta-sub">Choose the right registration path and connect with care services from one clean homepage.</p>
        </div>
        <div class="cta-actions">
          <div class="register-dropdown">
            <button type="button" class="btn-cta-primary register-toggle">
              Register As
              <span>-></span>
            </button>
            <div class="register-menu">
              <a href="Guest/Userreg.php">Patient <span>Start using CareConnect</span></a>
              <a href="Guest/Homenursereg.php">Home Nurse <span>Join as a provider</span></a>
              <a href="Guest/Pharmacyreg.php">Pharmacy <span>Join medicine support</span></a>
            </div>
          </div>
          <a href="Guest/Login.php" class="btn-cta-ghost">Login</a>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="#" class="nav-logo">Care<span style="color:var(--accent-light)">Connect</span></a>
          <p class="footer-brand-desc">A simple care management platform for patients, home nurses, pharmacies, and admins.</p>
        </div>
        <div>
          <div class="footer-col-label">Access</div>
          <div class="footer-links">
            <a href="Guest/Login.php">Login</a>
            <a href="Guest/Userreg.php">User Registration</a>
            <a href="Guest/Homenursereg.php">Home Nurse Registration</a>
            <a href="Guest/Pharmacyreg.php">Pharmacy Registration</a>
          </div>
        </div>
        <div>
          <div class="footer-col-label">Services</div>
          <div class="footer-links">
            <a href="#services">Home Nurse Booking</a>
            <a href="#services">Medicine Requests</a>
            <a href="#services">Payments and Delivery</a>
            <a href="#process">How It Works</a>
          </div>
        </div>
        <div>
          <div class="footer-col-label">Project</div>
          <div class="footer-links">
            <a href="#users">For Users</a>
            <a href="#users">For Providers</a>
            <a href="#faq">FAQ</a>
            <a href="#">Back to Top</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="footer-copy">
          &copy; 2026 CareConnect. Design based on <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>.
        </div>
        <div class="footer-legal">
          <a href="Guest/Login.php">Login</a>
          <a href="Guest/Userreg.php">Register</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
      link.addEventListener('click', function(e) {
        var href = link.getAttribute('href');
        if (href === '#') {
          e.preventDefault();
          window.scrollTo({ top: 0, behavior: 'smooth' });
          return;
        }
        var target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    var nav = document.getElementById('mainNav');
    var hamburger = document.getElementById('hamburger');
    var mobileMenu = document.getElementById('mobileMenu');

    window.addEventListener('scroll', function() {
      nav.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    function closeMobileMenu() {
      hamburger.classList.remove('open');
      mobileMenu.classList.remove('open');
      hamburger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', function() {
      var open = mobileMenu.classList.toggle('open');
      hamburger.classList.toggle('open', open);
      hamburger.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    });

    mobileMenu.querySelectorAll('a').forEach(function(link) {
      link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeMobileMenu();
      }
    });

    var revealObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal').forEach(function(el) {
      revealObserver.observe(el);
    });

    document.querySelectorAll('.faq-question').forEach(function(question) {
      question.addEventListener('click', function() {
        var item = question.closest('.faq-item');
        var isOpen = item.classList.toggle('open');
        question.setAttribute('aria-expanded', String(isOpen));
      });
    });
  </script>
</body>
</html>
