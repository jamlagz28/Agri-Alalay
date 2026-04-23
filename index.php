<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Agri-Alalay — Agricultural Support Platform</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>

  <style>
    /* ─── CSS Variables ─────────────────────────────────── */
    :root {
      --green-900: #0d3320;
      --green-800: #155233;
      --green-700: #1a6640;
      --green-600: #228b55;
      --green-500: #2da865;
      --green-400: #4ec882;
      --green-300: #85dcaa;
      --green-100: #e8f7ef;
      --amber:     #e8a020;
      --cream:     #fdf9f2;
      --text-dark: #0d2418;
      --text-mid:  #3a5a47;
      --text-light:#7a9e8a;
      --white:     #ffffff;
    }

    /* ─── Base ──────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cream);
      color: var(--text-dark);
      overflow-x: hidden;
    }

    h1, h2, h3 { font-family: 'DM Serif Display', serif; }

    /* ─── Navbar ────────────────────────────────────────── */
    .navbar {
      background: var(--green-900);
      padding: 0.9rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 24px rgba(13,51,32,.35);
    }

    .navbar-brand {
      font-family: 'DM Serif Display', serif;
      font-size: 1.55rem;
      color: var(--white) !important;
      display: flex;
      align-items: center;
      gap: .55rem;
    }

    .brand-icon {
      width: 36px; height: 36px;
      background: var(--green-500);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
    }

    .navbar-toggler { border-color: rgba(255,255,255,.35); }
    .navbar-toggler-icon { filter: invert(1); }

    .nav-link {
      color: rgba(255,255,255,.78) !important;
      font-size: .92rem;
      font-weight: 500;
      letter-spacing: .3px;
      padding: .4rem .85rem !important;
      transition: color .2s;
    }
    .nav-link:hover { color: var(--green-300) !important; }

    .btn-nav-login {
      background: transparent;
      border: 1.5px solid var(--green-400);
      color: var(--green-300) !important;
      border-radius: 8px;
      padding: .38rem 1.1rem !important;
      font-weight: 600;
      transition: all .22s;
    }
    .btn-nav-login:hover {
      background: var(--green-500);
      border-color: var(--green-500);
      color: #fff !important;
    }

    /* ─── Hero ──────────────────────────────────────────── */
    .hero {
      min-height: 92vh;
      background:
        linear-gradient(150deg, var(--green-900) 0%, var(--green-700) 55%, var(--green-500) 100%);
      position: relative;
      display: flex;
      align-items: center;
      overflow: hidden;
    }

    /* decorative grain overlay */
    .hero::before {
      content: '';
      position: absolute; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.07'/%3E%3C/svg%3E");
      opacity: .45;
      pointer-events: none;
    }

    /* large leaf shapes */
    .hero-blob {
      position: absolute;
      border-radius: 50%;
      opacity: .12;
      background: var(--green-300);
      pointer-events: none;
    }
    .hero-blob-1 { width: 520px; height: 520px; top: -160px; right: -80px; }
    .hero-blob-2 { width: 300px; height: 300px; bottom: -80px; left: -60px; opacity: .08; }

    .hero-content { position: relative; z-index: 2; }

    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: .5rem;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.18);
      color: var(--green-300);
      font-size: .82rem;
      font-weight: 600;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      padding: .35rem .9rem;
      border-radius: 50px;
      margin-bottom: 1.4rem;
      backdrop-filter: blur(6px);
    }

    .hero h1 {
      font-size: clamp(2.6rem, 6vw, 4.4rem);
      color: var(--white);
      line-height: 1.1;
      margin-bottom: 1.3rem;
    }

    .hero h1 em {
      color: var(--green-300);
      font-style: italic;
    }

    .hero-desc {
      color: rgba(255,255,255,.75);
      font-size: 1.12rem;
      max-width: 520px;
      line-height: 1.7;
      margin-bottom: 2.2rem;
    }

    .btn-hero-primary {
      background: var(--amber);
      color: var(--green-900);
      border: none;
      border-radius: 10px;
      padding: .85rem 2rem;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: .3px;
      transition: transform .2s, box-shadow .2s;
      box-shadow: 0 6px 24px rgba(232,160,32,.4);
    }
    .btn-hero-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 32px rgba(232,160,32,.55);
      color: var(--green-900);
    }

    .btn-hero-outline {
      background: transparent;
      color: var(--white);
      border: 2px solid rgba(255,255,255,.35);
      border-radius: 10px;
      padding: .8rem 2rem;
      font-size: 1rem;
      font-weight: 600;
      transition: all .2s;
    }
    .btn-hero-outline:hover {
      border-color: var(--white);
      background: rgba(255,255,255,.08);
      color: var(--white);
    }

    /* stats pills */
    .hero-stats {
      display: flex; gap: 1.5rem;
      flex-wrap: wrap;
      margin-top: 3rem;
    }
    .stat-pill {
      background: rgba(255,255,255,.08);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 12px;
      padding: .7rem 1.2rem;
      backdrop-filter: blur(8px);
      color: #fff;
    }
    .stat-pill strong { display: block; font-size: 1.45rem; font-family: 'DM Serif Display', serif; color: var(--green-300); }
    .stat-pill span   { font-size: .78rem; opacity: .75; }

    /* hero illustration card */
    .hero-visual {
      position: relative; z-index: 2;
    }
    .hero-card {
      background: rgba(255,255,255,.07);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 20px;
      padding: 2rem;
      backdrop-filter: blur(14px);
      animation: float 5s ease-in-out infinite;
    }
    @keyframes float {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-14px); }
    }
    .hero-card-row {
      display: flex; align-items: center; gap: .9rem;
      padding: .75rem .9rem;
      background: rgba(255,255,255,.06);
      border-radius: 12px;
      margin-bottom: .7rem;
      border: 1px solid rgba(255,255,255,.1);
    }
    .hero-card-row:last-child { margin-bottom: 0; }
    .hcr-icon {
      width: 40px; height: 40px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.15rem; flex-shrink: 0;
    }
    .hcr-text strong { display: block; color: #fff; font-size: .9rem; }
    .hcr-text span   { color: rgba(255,255,255,.6); font-size: .78rem; }
    .hcr-badge {
      margin-left: auto;
      font-size: .7rem; font-weight: 700;
      padding: .25rem .65rem; border-radius: 50px;
    }

    /* ─── Section Shared ────────────────────────────────── */
    section { padding: 90px 0; }

    .section-label {
      display: inline-block;
      font-size: .78rem; font-weight: 700;
      letter-spacing: 1.8px; text-transform: uppercase;
      color: var(--green-600);
      margin-bottom: .7rem;
    }

    .section-title {
      font-size: clamp(1.9rem, 4vw, 2.8rem);
      color: var(--text-dark);
      margin-bottom: 1rem;
      line-height: 1.15;
    }

    .section-subtitle {
      color: var(--text-mid);
      font-size: 1.05rem;
      max-width: 580px;
      line-height: 1.7;
    }

    /* ─── Services / Features ───────────────────────────── */
    #services { background: var(--white); }

    .service-card {
      background: var(--cream);
      border: 1.5px solid rgba(34,139,85,.12);
      border-radius: 18px;
      padding: 2rem 1.8rem;
      height: 100%;
      transition: transform .25s, box-shadow .25s, border-color .25s;
      position: relative;
      overflow: hidden;
    }
    .service-card::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: var(--green-500);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform .3s ease;
    }
    .service-card:hover { transform: translateY(-6px); box-shadow: 0 16px 48px rgba(34,139,85,.13); border-color: var(--green-400); }
    .service-card:hover::after { transform: scaleX(1); }

    .service-icon {
      width: 58px; height: 58px;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 1.2rem;
    }

    .service-card h3 { font-size: 1.25rem; margin-bottom: .6rem; color: var(--text-dark); }
    .service-card p  { font-size: .92rem; color: var(--text-mid); line-height: 1.65; margin-bottom: 1rem; }

    .service-tag {
      display: inline-flex; align-items: center; gap: .3rem;
      font-size: .75rem; font-weight: 600;
      color: var(--green-700);
      background: var(--green-100);
      padding: .25rem .7rem; border-radius: 50px;
    }

    /* ─── About ─────────────────────────────────────────── */
    #about { background: var(--cream); }

    .about-visual {
      background: var(--green-900);
      border-radius: 24px;
      padding: 2.5rem;
      position: relative;
      overflow: hidden;
      min-height: 380px;
      display: flex; flex-direction: column; justify-content: flex-end;
    }
    .about-visual::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, var(--green-800) 0%, var(--green-600) 100%);
      opacity: .7;
    }
    .about-visual-icon {
      position: absolute; top: 2rem; right: 2rem;
      font-size: 7rem; opacity: .12; line-height: 1;
    }
    .about-visual-content { position: relative; z-index: 2; }
    .about-quote {
      font-family: 'DM Serif Display', serif;
      font-size: 1.5rem; color: #fff;
      line-height: 1.4; margin-bottom: 1rem;
      font-style: italic;
    }
    .about-quote-author { color: var(--green-300); font-size: .88rem; font-weight: 600; }

    .about-text h2 { margin-bottom: 1rem; }

    .about-point {
      display: flex; align-items: flex-start; gap: .9rem;
      margin-bottom: 1.2rem;
    }
    .about-point-icon {
      width: 38px; height: 38px; flex-shrink: 0;
      background: var(--green-100);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      color: var(--green-700); font-size: 1rem;
    }
    .about-point-text strong { display: block; font-size: .95rem; color: var(--text-dark); margin-bottom: .2rem; }
    .about-point-text span  { font-size: .87rem; color: var(--text-mid); line-height: 1.5; }

    /* ─── How It Works ──────────────────────────────────── */
    #how { background: var(--green-900); }

    #how .section-label { color: var(--green-300); }
    #how .section-title { color: #fff; }
    #how .section-subtitle { color: rgba(255,255,255,.65); }

    .step-card {
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 18px;
      padding: 2rem 1.6rem;
      text-align: center;
      height: 100%;
      transition: background .25s;
    }
    .step-card:hover { background: rgba(255,255,255,.1); }

    .step-num {
      font-family: 'DM Serif Display', serif;
      font-size: 3rem; color: var(--green-500); line-height: 1;
      margin-bottom: .5rem;
    }
    .step-card h4 { color: #fff; margin-bottom: .6rem; font-size: 1.1rem; }
    .step-card p  { color: rgba(255,255,255,.6); font-size: .88rem; line-height: 1.6; }

    /* ─── Contact / CTA ─────────────────────────────────── */
    #contact { background: var(--white); }

    .cta-box {
      background: linear-gradient(135deg, var(--green-800) 0%, var(--green-600) 100%);
      border-radius: 24px;
      padding: 4rem 3rem;
      position: relative;
      overflow: hidden;
      text-align: center;
    }
    .cta-box::before {
      content: '';
      position: absolute; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.07'/%3E%3C/svg%3E");
      opacity: .4;
    }
    .cta-box > * { position: relative; z-index: 2; }
    .cta-box h2   { color: #fff; font-size: clamp(1.8rem, 4vw, 2.6rem); margin-bottom: 1rem; }
    .cta-box p    { color: rgba(255,255,255,.75); margin-bottom: 2rem; font-size: 1.05rem; }

    .contact-info-card {
      background: var(--green-100);
      border-radius: 14px;
      padding: 1.4rem;
      display: flex; align-items: center; gap: 1rem;
      margin-bottom: 1rem;
      border: 1px solid rgba(34,139,85,.15);
    }
    .contact-info-card i  { font-size: 1.3rem; color: var(--green-600); }
    .contact-info-card div strong { display: block; font-size: .85rem; color: var(--text-dark); }
    .contact-info-card div span  { font-size: .82rem; color: var(--text-mid); }

    /* ─── Footer ────────────────────────────────────────── */
    footer {
      background: var(--green-900);
      color: rgba(255,255,255,.65);
      padding: 60px 0 28px;
    }

    .footer-brand {
      font-family: 'DM Serif Display', serif;
      font-size: 1.5rem;
      color: #fff;
      display: flex; align-items: center; gap: .5rem;
      margin-bottom: .8rem;
    }

    footer p.footer-tagline {
      font-size: .88rem; line-height: 1.6; max-width: 280px;
      margin-bottom: 1.4rem;
    }

    .social-links a {
      width: 36px; height: 36px;
      background: rgba(255,255,255,.08);
      border-radius: 8px;
      display: inline-flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,.65);
      text-decoration: none;
      margin-right: .5rem;
      transition: background .2s, color .2s;
      font-size: 1rem;
    }
    .social-links a:hover { background: var(--green-500); color: #fff; }

    .footer-heading {
      font-size: .8rem; font-weight: 700;
      letter-spacing: 1.4px; text-transform: uppercase;
      color: rgba(255,255,255,.4);
      margin-bottom: 1rem;
    }

    .footer-links a {
      display: block;
      color: rgba(255,255,255,.62);
      text-decoration: none;
      font-size: .88rem;
      margin-bottom: .55rem;
      transition: color .2s;
    }
    .footer-links a:hover { color: var(--green-300); }

    .footer-divider {
      border-color: rgba(255,255,255,.08);
      margin: 2.5rem 0 1.2rem;
    }

    .footer-bottom {
      display: flex; justify-content: space-between; align-items: center;
      flex-wrap: wrap; gap: .5rem;
      font-size: .8rem;
    }

    /* ─── Utility ───────────────────────────────────────── */
    .text-green  { color: var(--green-500); }
    .bg-g100     { background: var(--green-100); }
    .bg-g500     { background: var(--green-500); }
    .bg-amber    { background: var(--amber); }

    /* ─── Scroll fade-in ────────────────────────────────── */
    .fade-up {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity .55s ease, transform .55s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }

    /* ─── Responsive tweaks ─────────────────────────────── */
    @media (max-width: 768px) {
      .hero { min-height: auto; padding: 5rem 0 4rem; }
      .hero-stats { gap: .8rem; }
      .hero-visual { margin-top: 3rem; }
      .cta-box { padding: 2.5rem 1.5rem; }
      section { padding: 60px 0; }
    }
  </style>
</head>
<body>

<!-- ═══════════════════════ NAVBAR ═══════════════════════════ -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">
      <span class="brand-icon">🌾</span>
      Agri-Alalay
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
      <div class="d-flex gap-2 mt-2 mt-lg-0">
        <a href="#" class="nav-link btn-nav-login">
          <i class="bi bi-box-arrow-in-right me-1"></i>Login
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ═══════════════════════ HERO ═════════════════════════════ -->
<section id="hero" class="hero">
  <div class="hero-blob hero-blob-1"></div>
  <div class="hero-blob hero-blob-2"></div>

  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left copy -->
      <div class="col-lg-6 hero-content">
        <div class="hero-eyebrow">
          <i class="bi bi-patch-check-fill"></i>
          Agricultural Support Platform
        </div>

        <h1>
          Connecting<br>
          <em>Farmers, Buyers,</em><br>
          and Truckers
        </h1>

        <p class="hero-desc">
          Agri-Alalay bridges the gap between local farmers and the market —
          making it easier to list produce, place orders, and coordinate
          deliveries all in one place.
        </p>

        <div class="d-flex gap-3 flex-wrap">
          <a href="#services" class="btn btn-hero-primary">
            Get Started <i class="bi bi-arrow-right ms-1"></i>
          </a>
          <a href="#about" class="btn btn-hero-outline">
            Learn More
          </a>
        </div>

        <div class="hero-stats">
          <div class="stat-pill">
            <strong>500+</strong>
            <span>Farmers</span>
          </div>
          <div class="stat-pill">
            <strong>1,200+</strong>
            <span>Products Listed</span>
          </div>
          <div class="stat-pill">
            <strong>80+</strong>
            <span>Truckers Active</span>
          </div>
        </div>
      </div>

      <!-- Right visual -->
      <div class="col-lg-5 offset-lg-1 hero-visual">
        <div class="hero-card">
          <p style="color:rgba(255,255,255,.5); font-size:.78rem; font-weight:600; letter-spacing:1px; text-transform:uppercase; margin-bottom:1rem;">
            Live Activity
          </p>

          <div class="hero-card-row">
            <div class="hcr-icon" style="background:rgba(78,200,130,.18); color:var(--green-300);">
              <i class="bi bi-person-fill"></i>
            </div>
            <div class="hcr-text">
              <strong>Juan dela Cruz</strong>
              <span>Listed 50 kg of Rice</span>
            </div>
            <span class="hcr-badge" style="background:rgba(78,200,130,.2); color:var(--green-300);">Farmer</span>
          </div>

          <div class="hero-card-row">
            <div class="hcr-icon" style="background:rgba(232,160,32,.18); color:#f5c35a;">
              <i class="bi bi-bag-fill"></i>
            </div>
            <div class="hcr-text">
              <strong>Maria Santos</strong>
              <span>Ordered 30 kg of Corn</span>
            </div>
            <span class="hcr-badge" style="background:rgba(232,160,32,.2); color:#f5c35a;">Buyer</span>
          </div>

          <div class="hero-card-row">
            <div class="hcr-icon" style="background:rgba(100,160,255,.18); color:#93bcff;">
              <i class="bi bi-truck-fill"></i>
            </div>
            <div class="hcr-text">
              <strong>Pedro Bautista</strong>
              <span>Delivering to Cagayan de Oro</span>
            </div>
            <span class="hcr-badge" style="background:rgba(100,160,255,.2); color:#93bcff;">Trucker</span>
          </div>

          <div style="margin-top:1.2rem; padding:.7rem .9rem; background:rgba(78,200,130,.1); border-radius:10px; border:1px solid rgba(78,200,130,.2);">
            <p style="color:var(--green-300); font-size:.78rem; font-weight:600; margin:0;">
              <i class="bi bi-lightning-charge-fill me-1"></i>
              System is running smoothly — all services active.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════ SERVICES ════════════════════════ -->
<section id="services">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <span class="section-label">What We Offer</span>
      <h2 class="section-title">Built for Everyone<br>in Agriculture</h2>
      <p class="section-subtitle mx-auto">
        Agri-Alalay provides dedicated portals for every stakeholder —
        making the agricultural supply chain smoother and fairer.
      </p>
    </div>

    <div class="row g-4">

      <!-- Farmer -->
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon bg-g100" style="color:var(--green-700);">
            <i class="bi bi-flower2"></i>
          </div>
          <h3>Farmer</h3>
          <p>
            Register your farm, list your produce with pricing and availability, and
            manage orders directly from buyers with no middlemen.
          </p>
          <span class="service-tag"><i class="bi bi-check-circle-fill"></i> Produce Listings</span>
        </div>
      </div>

      <!-- Buyer -->
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:#fff8e8; color:var(--amber);">
            <i class="bi bi-cart3"></i>
          </div>
          <h3>Buyer</h3>
          <p>
            Browse fresh agricultural products, compare prices, place orders, and
            track delivery status — all from your device.
          </p>
          <span class="service-tag"><i class="bi bi-check-circle-fill"></i> Browse & Order</span>
        </div>
      </div>

      <!-- Trucker -->
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:#eaf0ff; color:#4a76e8;">
            <i class="bi bi-truck"></i>
          </div>
          <h3>Trucker</h3>
          <p>
            Accept delivery jobs, view route assignments, and update delivery status
            in real-time to keep buyers and farmers informed.
          </p>
          <span class="service-tag"><i class="bi bi-check-circle-fill"></i> Handle Deliveries</span>
        </div>
      </div>

      <!-- Admin -->
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:#f0eaff; color:#7a4ae8;">
            <i class="bi bi-shield-check"></i>
          </div>
          <h3>Admin</h3>
          <p>
            Monitor platform activity, manage users, verify listings, resolve disputes,
            and generate reports to keep the system running smoothly.
          </p>
          <span class="service-tag"><i class="bi bi-check-circle-fill"></i> Monitor & Manage</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════ ABOUT ════════════════════════════ -->
<section id="about">
  <div class="container">
    <div class="row align-items-center g-5">

      <div class="col-lg-5 fade-up">
        <div class="about-visual">
          <div class="about-visual-icon">🌾</div>
          <div class="about-visual-content">
            <p class="about-quote">
              "Empowering every Filipino farmer to connect, sell, and grow."
            </p>
            <span class="about-quote-author">— Agri-Alalay Mission</span>
          </div>
        </div>
      </div>

      <div class="col-lg-7 about-text fade-up">
        <span class="section-label">About the Platform</span>
        <h2 class="section-title">What is Agri-Alalay?</h2>
        <p class="text-muted mb-4" style="line-height:1.75; font-size:1rem;">
          Agri-Alalay (meaning <em>Agricultural Support</em> in Filipino) is a digital platform
          designed to strengthen the agricultural supply chain in the Philippines. It gives
          farmers a voice in the market, provides buyers direct access to fresh produce,
          and helps truckers manage logistics efficiently.
        </p>

        <div class="about-point">
          <div class="about-point-icon"><i class="bi bi-link-45deg"></i></div>
          <div class="about-point-text">
            <strong>Direct Market Access</strong>
            <span>Farmers sell directly to buyers, eliminating unnecessary middlemen and increasing income.</span>
          </div>
        </div>

        <div class="about-point">
          <div class="about-point-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div class="about-point-text">
            <strong>Logistics Made Simple</strong>
            <span>Integrated trucker network ensures timely delivery of produce from farm to doorstep.</span>
          </div>
        </div>

        <div class="about-point">
          <div class="about-point-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
          <div class="about-point-text">
            <strong>Data-Driven Management</strong>
            <span>Administrators gain real-time insights to monitor supply, demand, and platform health.</span>
          </div>
        </div>

        <a href="#services" class="btn btn-hero-primary mt-2">
          Explore Services <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════ HOW IT WORKS ═════════════════════ -->
<section id="how">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <span class="section-label">How It Works</span>
      <h2 class="section-title">Simple Steps to Get Started</h2>
      <p class="section-subtitle mx-auto" style="color:rgba(255,255,255,.6);">
        Getting onboard Agri-Alalay takes just a few minutes.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="step-card">
          <div class="step-num">01</div>
          <h4>Create an Account</h4>
          <p>Sign up as a Farmer, Buyer, or Trucker and complete your profile in minutes.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="step-card">
          <div class="step-num">02</div>
          <h4>List or Browse</h4>
          <p>Farmers list their produce; Buyers browse available items from local farms.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="step-card">
          <div class="step-num">03</div>
          <h4>Place an Order</h4>
          <p>Buyers select products, confirm quantities, and submit orders directly.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="step-card">
          <div class="step-num">04</div>
          <h4>Deliver & Track</h4>
          <p>Truckers handle pickup and delivery while everyone tracks the status live.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════ CONTACT ══════════════════════════ -->
<section id="contact">
  <div class="container">

    <div class="row g-5 align-items-start">
      <div class="col-lg-6 fade-up">
        <span class="section-label">Get in Touch</span>
        <h2 class="section-title">Have Questions?<br>We're Here to Help.</h2>
        <p class="section-subtitle mb-4">
          Whether you're a farmer wanting to sign up or a buyer looking for fresh produce,
          reach out and our team will assist you.
        </p>

        <div class="contact-info-card">
          <i class="bi bi-envelope-fill"></i>
          <div>
            <strong>Email Us</strong>
            <span>support@agrialalay.ph</span>
          </div>
        </div>
        <div class="contact-info-card">
          <i class="bi bi-telephone-fill"></i>
          <div>
            <strong>Call Us</strong>
            <span>+63 912 345 6789</span>
          </div>
        </div>
        <div class="contact-info-card">
          <i class="bi bi-geo-alt-fill"></i>
          <div>
            <strong>Office</strong>
            <span>Cagayan de Oro City, Misamis Oriental</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6 fade-up">
        <div class="cta-box">
          <h2>Ready to Join Agri-Alalay?</h2>
          <p>Start connecting with farmers, buyers, and truckers across the region today.</p>
          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="#" class="btn btn-hero-primary">
              <i class="bi bi-person-plus-fill me-1"></i> Register Now
            </a>
            <a href="#" class="btn btn-hero-outline">
              <i class="bi bi-box-arrow-in-right me-1"></i> Log In
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════ FOOTER ═══════════════════════════ -->
<footer>
  <div class="container">
    <div class="row g-4">

      <!-- Brand col -->
      <div class="col-lg-4">
        <div class="footer-brand">
          <span class="brand-icon" style="width:30px;height:30px;font-size:.9rem;">🌾</span>
          Agri-Alalay
        </div>
        <p class="footer-tagline">
          Bridging farmers, buyers, and truckers across the Philippines through
          a smarter agricultural support platform.
        </p>
        <div class="social-links">
          <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" title="Twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <!-- Quick links -->
      <div class="col-sm-4 col-lg-2 offset-lg-1">
        <p class="footer-heading">Platform</p>
        <div class="footer-links">
          <a href="#hero">Home</a>
          <a href="#about">About</a>
          <a href="#services">Services</a>
          <a href="#how">How It Works</a>
        </div>
      </div>

      <!-- User links -->
      <div class="col-sm-4 col-lg-2">
        <p class="footer-heading">For Users</p>
        <div class="footer-links">
          <a href="#">Farmer Portal</a>
          <a href="#">Buyer Portal</a>
          <a href="#">Trucker Portal</a>
          <a href="#">Admin Login</a>
        </div>
      </div>

      <!-- Support -->
      <div class="col-sm-4 col-lg-2">
        <p class="footer-heading">Support</p>
        <div class="footer-links">
          <a href="#">Help Center</a>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Use</a>
          <a href="#contact">Contact Us</a>
        </div>
      </div>

    </div>

    <hr class="footer-divider"/>

    <div class="footer-bottom">
      <span>&copy; 2025 Agri-Alalay. All rights reserved.</span>
      <span>Made with <span style="color:var(--green-400);">♥</span> for Filipino Farmers</span>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scroll fade-in observer -->
<script>
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Smooth active nav highlight
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-link');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => {
      if (window.scrollY >= s.offsetTop - 80) current = s.id;
    });
    navLinks.forEach(a => {
      a.style.color = a.getAttribute('href') === '#'+current
        ? 'var(--green-300)' : '';
    });
  });
</script>

</body>
</html>