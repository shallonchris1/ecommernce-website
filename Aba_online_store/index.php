<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DON STAN & CO. – Luxury Look, Affordable Price</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    /* ---------- RESET & BASE ---------- */
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f6f3;
      color: #1a1a1a;
      overflow-x: hidden;
    }
    .brand-logo {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      letter-spacing: 2px;
    }
    /* ---------- CUSTOM LOGO (D & S, S shifted 40px right) ---------- */
    .logo-container {
      display: inline-flex;
      align-items: center;
      position: relative;
      margin-right: 10px;
    }
    .logo-ds {
      position: relative;
      display: inline-block;
      width: 100px;
      height: 55px;
      font-family: 'Playfair Display', serif;
      font-weight: 900;
      line-height: 1;
    }
    .logo-ds .letter-d {
      position: absolute;
      top: 0;
      left: 0;
      font-size: 55px;
      color: #5C0000;
      z-index: 2;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    .logo-ds .letter-s {
      position: absolute;
      top: 0;
      left: 40px;
      font-size: 55px;
      color: #C9A84C;
      z-index: 3;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }
    .hero-logo {
      display: grid;
      grid-template-rows: 48px 90px;
      align-items: start;
      justify-items: center;
      position: relative;
      width: 150px;
      height: 138px;
      margin: 0 auto 18px;
      text-align: center;
    }
    .hero-logo .hero-ds {
      --d-left: 27px;
      --s-left: 67px;
      position: relative;
      grid-row: 2;
      left: auto;
      bottom: auto;
      transform: none;
      display: block;
      width: 150px;
      height: 90px;
      font-family: 'Playfair Display', serif;
      font-weight: 900;
      line-height: 1;
    }
    .hero-logo .hero-ds .letter-d {
      position: absolute;
      top: 0;
      left: var(--d-left);
      font-size: 90px;
      color: #5C0000;
      z-index: 2;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.15);
    }
    .hero-logo .hero-ds .letter-s {
      position: absolute;
      top: 0;
      left: var(--s-left);
      font-size: 90px;
      color: #C9A84C;
      z-index: 3;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
    }
    .hero-logo .crown {
      position: relative;
      grid-row: 1;
      top: auto;
      left: auto;
      justify-self: center;
      transform: none;
      font-size: 44px;
      color: #C9A84C;
      z-index: 4;
      text-shadow: 0 2px 8px rgba(201,168,76,0.4);
      filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
      line-height: 1;
      pointer-events: none;
    }
    .navbar .brand-crown {
      color: #C9A84C;
      font-size: 1.2rem;
      margin-right: 6px;
      display: inline-block;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }
    /* ---------- COLOR VARIABLES ---------- */
    :root {
      --dark-red: #5C0000;
      --dark-red-hover: #3d0000;
      --gold: #C9A84C;
      --gold-hover: #b8963a;
      --light-bg: #f8f6f3;
    }
    .bg-dark-red { background-color: var(--dark-red) !important; }
    .text-dark-red { color: var(--dark-red) !important; }
    .text-gold { color: var(--gold) !important; }
    .bg-gold { background-color: var(--gold) !important; }

    /* buttons */
    .btn-dark-red {
      background-color: var(--dark-red);
      border: 2px solid var(--dark-red);
      color: #fff;
      font-weight: 600;
      padding: 16px 45px;
      border-radius: 0;
      text-transform: uppercase;
      letter-spacing: 2px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    .btn-dark-red::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }
    .btn-dark-red:hover::after { left: 100%; }
    .btn-dark-red:hover {
      background-color: var(--dark-red-hover);
      border-color: var(--dark-red-hover);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(92, 0, 0, 0.4);
    }
    .btn-gold {
      background-color: var(--gold);
      border: 2px solid var(--gold);
      color: #fff;
      font-weight: 600;
      padding: 16px 45px;
      border-radius: 0;
      text-transform: uppercase;
      letter-spacing: 2px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    .btn-gold::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: 0.5s;
    }
    .btn-gold:hover::after { left: 100%; }
    .btn-gold:hover {
      background-color: var(--gold-hover);
      border-color: var(--gold-hover);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(201, 168, 76, 0.4);
    }
    .btn-outline-dark-red {
      background: transparent;
      border: 2px solid var(--dark-red);
      color: var(--dark-red);
      font-weight: 600;
      padding: 10px 25px;
      border-radius: 0;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      font-size: 0.85rem;
    }
    .btn-outline-dark-red:hover { background: var(--dark-red); color: #fff; }

    /* ---------- NAVBAR ---------- */
    .navbar {
      background: linear-gradient(90deg, #4b0000 0%, var(--dark-red) 55%, #650000 100%) !important;
      min-height: 72px;
      padding: 8px 0;
      box-shadow: 0 4px 30px rgba(92, 0, 0, 0.3);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
      border-bottom: 1px solid rgba(201,168,76,0.28);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }
    .navbar .container { min-height: 56px; }
    .navbar .nav-link {
      color: #fff !important;
      font-weight: 500;
      font-size: 13px;
      letter-spacing: 1.5px;
      height: 44px;
      display: flex;
      align-items: center;
      gap: 2px;
      margin: 0 2px;
      padding: 8px 16px !important;
      transition: all 0.3s ease;
      text-transform: uppercase;
      cursor: pointer;
      position: relative;
    }
    .navbar .nav-link i { margin-right: 8px; }
    .navbar .nav-link::after {
      content: '';
      position: absolute;
      left: 16px;
      right: 16px;
      bottom: 2px;
      height: 2px;
      background: var(--gold);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    .navbar .nav-link:hover,
    .navbar .nav-link.active {
      color: var(--gold) !important;
      background: rgba(255, 255, 255, 0.07);
      border-radius: 6px;
    }
    .navbar .nav-link:hover::after,
    .navbar .nav-link.active::after { transform: scaleX(1); }
    .navbar .navbar-brand {
      display: flex;
      align-items: center;
      padding: 0;
      margin-right: 24px;
    }
    .navbar .navbar-brand .brand-text {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1.45rem;
      letter-spacing: 1.4px;
      color: #fff;
    }
    .navbar .navbar-brand .brand-text .text-gold { color: var(--gold); }
    .navbar .navbar-toggler {
      border: 1px solid rgba(255,255,255,0.55);
      border-radius: 8px;
      width: 44px;
      height: 44px;
      padding: 7px;
      position: relative;
    }
    .navbar .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    /* cart badge */
    .cart-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--gold);
      color: #0f0f0f;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 50%;
      min-width: 20px;
      text-align: center;
      border: 2px solid var(--dark-red);
      display: none !important;
      line-height: 1.4;
    }
    .cart-badge.show { display: block !important; }
    .cart-badge.pulse { animation: cartPulse 0.4s ease; }
    .cart-badge-toggle {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--gold);
      color: #0f0f0f;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 50%;
      min-width: 20px;
      text-align: center;
      border: 2px solid var(--dark-red);
      display: none !important;
      line-height: 1.4;
    }
    .cart-badge-toggle.show { display: block !important; }
    .cart-badge-toggle.pulse { animation: cartPulse 0.4s ease; }
    @keyframes cartPulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.5); }
      100% { transform: scale(1); }
    }

    /* cart dropdown */
    .cart-dropdown {
      position: absolute;
      top: 100%;
      left: 50%;
      transform: translateX(-50%);
      width: min(420px, calc(100vw - 32px));
      max-height: min(450px, calc(100vh - 100px));
      background: #fff;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      border-radius: 12px;
      overflow: hidden;
      display: none;
      z-index: 1001;
      padding: 0;
      margin-top: 10px;
    }
    .cart-dropdown.show { display: flex; flex-direction: column; }
    .cart-dropdown .cart-header {
      padding: 15px 20px;
      background: var(--dark-red);
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid var(--gold);
      flex: 0 0 auto;
    }
    .cart-dropdown .cart-header h6 { margin:0; font-weight:700; text-transform:uppercase; letter-spacing:1px; }
    .cart-dropdown .cart-header .close-cart { color:#fff; cursor:pointer; font-size:1.2rem; transition:0.3s; }
    .cart-dropdown .cart-header .close-cart:hover { color:var(--gold); }
    .cart-dropdown #cartItems { flex:1 1 auto; min-height:0; overflow-y:auto; overscroll-behavior:contain; }
    .cart-dropdown .cart-item { padding:12px 20px; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between; }
    .cart-dropdown .cart-item .item-info { display:flex; align-items:center; gap:12px; flex:1; min-width:0; }
    .cart-dropdown .cart-item .item-info img { width:40px; height:40px; object-fit:cover; flex-shrink:0; border-radius:6px; }
    .cart-dropdown .cart-item .item-info .item-details { flex:1; min-width:0; }
    .cart-dropdown .cart-item .item-info .item-name { font-size:0.85rem; font-weight:600; color:#1a1a1a; overflow-wrap:anywhere; }
    .cart-dropdown .cart-item .item-info .item-qty { font-size:0.75rem; color:#888; }
    .cart-dropdown .cart-item .item-actions { display:flex; align-items:center; gap:8px; flex-shrink:0; margin-left:8px; }
    .cart-dropdown .cart-item .item-actions .item-price { font-weight:700; color:var(--dark-red); font-size:0.85rem; min-width:50px; text-align:right; white-space:nowrap; }
    .cart-dropdown .cart-item .item-actions .qty-btn { background:#dc3545; color:#fff; border:none; width:32px; height:32px; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:0.3s; font-size:0.85rem; border-radius:0; }
    .cart-dropdown .cart-item .item-actions .qty-btn:hover { background:#b02a37; transform:scale(1.05); }
    .cart-dropdown .cart-footer { padding:15px 20px; background:#f8f6f3; border-top:2px solid var(--gold); display:flex; flex-wrap:wrap; gap:10px; justify-content:space-between; align-items:center; flex:0 0 auto; }
    .cart-dropdown .cart-footer .total-label { font-weight:600; color:#1a1a1a; }
    .cart-dropdown .cart-footer .total-amount { font-weight:700; color:var(--dark-red); font-size:1.2rem; }
    .cart-dropdown .cart-footer .order-btn { background:var(--gold); color:#ffffff !important; border:none; padding:10px 25px; font-weight:700; text-transform:uppercase; letter-spacing:1px; font-size:0.8rem; transition:0.3s; cursor:pointer; width:100%; margin-top:5px; border-radius:0; }
    .cart-dropdown .cart-footer .order-btn:hover { background:var(--gold-hover); transform:scale(1.02); }
    .cart-dropdown .empty-cart { padding:40px 20px; text-align:center; color:#888; }
    .cart-dropdown .empty-cart i { font-size:3rem; color:#ddd; margin-bottom:15px; }

    /* hero */
    .hero {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #f8f6f3 0%, #ede8e0 100%);
      overflow: hidden;
      padding-top: 80px;
    }
    .hero-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.55;
      z-index: 1;
    }
    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(248,246,243,0.6) 0%, rgba(237,232,224,0.4) 50%, rgba(248,246,243,0.5) 100%);
      z-index: 2;
    }
    .hero-content {
      position: relative;
      z-index: 3;
      text-align: center;
      color: #1a1a1a;
      padding: 30px 20px;
      max-width: 950px;
    }
    .hero-content .gold-line { width:80px; height:3px; background:var(--gold); margin:15px auto 20px; }
    .hero-content .tagline { font-size:1rem; font-weight:500; letter-spacing:8px; color:var(--dark-red); text-transform:uppercase; margin-bottom:15px; }
    .hero-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 4.5rem;
      font-weight: 900;
      line-height: 1.05;
      margin-bottom: 10px;
      color: #1a1a1a;
    }
    .hero-content h1 .text-gold {
      color: var(--gold);
      display: inline-block;
      animation: goldAmpersandReveal 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.72s both;
    }
    .hero-content .sub-text { font-size:1.2rem; font-weight:300; color:#444; letter-spacing:4px; margin-bottom:15px; }
    .hero-content .description { font-size:1.05rem; color:#666; max-width:600px; margin:0 auto 35px; line-height:1.8; }
    .hero-content .btn-group { display:flex; gap:18px; justify-content:center; flex-wrap:wrap; }
    .hero-content .btn-group > .btn { border-radius: 12px !important; }
    .hero-stats {
      position: relative;
      z-index: 3;
      margin-top: 60px;
      display: flex;
      justify-content: center;
      gap: 60px;
      flex-wrap: wrap;
      border-top: 2px solid var(--gold);
      padding-top: 40px;
    }
    .hero-stats .stat-item { text-align:center; }
    .hero-stats .stat-item .number { font-family:'Playfair Display',serif; font-size:2.2rem; font-weight:700; color:var(--dark-red); display:block; }
    .hero-stats .stat-item .label { font-size:0.8rem; text-transform:uppercase; letter-spacing:2px; color:#888; margin-top:5px; }

    /* ---------- WEBFLOW-STYLE ANIMATION ---------- */
    .hero-bg { animation: heroScale 16s ease-out both; transform-origin: center; }
    .hero-logo,
    .hero-content .gold-line,
    .hero-content .tagline,
    .hero-content h1,
    .hero-content .sub-text,
    .hero-content .description,
    .hero-content .btn-group,
    .hero-stats {
      opacity: 0;
      will-change: transform, opacity;
      animation: heroReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .hero-logo { animation-delay: 0.12s; }
    .hero-content .gold-line { animation-name: lineReveal; animation-delay: 0.28s; }
    .hero-content .tagline { animation: heroTaglineReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s forwards, heroTextFloat 3.8s ease-in-out 1.5s infinite; }
    .hero-content h1 { animation: heroTitleReveal 1s cubic-bezier(0.22, 1, 0.36, 1) 0.48s forwards, heroTitlePulse 4.2s ease-in-out 1.7s infinite; }
    .hero-content .sub-text { animation: heroSubtextReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.58s forwards, heroTextFloat 4.2s ease-in-out 1.7s infinite reverse; }
    .hero-content .description { animation: heroCopyReveal 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.68s forwards, heroCopyFloat 4.8s ease-in-out 1.9s infinite; }
    .hero-content .btn-group { animation-delay: 0.78s; }
    .hero-stats { animation-delay: 0.92s; }
    .hero-logo .crown { animation: crownFloat 2.8s ease-in-out 1.1s infinite; }

    [data-reveal] {
      opacity: 0;
      transform: translateY(36px);
      transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-reveal="left"] { transform: translateX(-36px); }
    [data-reveal="right"] { transform: translateX(36px); }
    [data-reveal].is-visible { opacity: 1; transform: translate(0, 0); }
    [data-stagger] > * {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
      transition-delay: calc(var(--reveal-index, 0) * 75ms);
    }
    [data-stagger].is-visible > * { opacity: 1; transform: translateY(0); }
    [data-card-reveal] {
      opacity: 0;
      transform: translateY(32px) scale(0.985);
      transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
      transition-delay: var(--card-delay, 0ms);
    }
    [data-card-reveal].is-visible { opacity: 1; transform: translateY(0) scale(1); }
    [data-copy-reveal] {
      opacity: 0;
      transform: translateY(22px);
      transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
      transition-delay: var(--copy-delay, 0ms);
    }
    [data-copy-reveal].is-visible { opacity: 1; transform: translateY(0); }

    @keyframes heroReveal { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes lineReveal { from { opacity: 0; transform: scaleX(0); } to { opacity: 1; transform: scaleX(1); } }
    @keyframes heroTaglineReveal { from { opacity: 0; transform: translateY(16px); letter-spacing: 16px; } to { opacity: 1; transform: translateY(0); } }
    @keyframes heroTitleReveal { from { opacity: 0; transform: translateY(42px) scale(0.96); filter: blur(7px); } to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); } }
    @keyframes heroSubtextReveal { from { opacity: 0; transform: translateX(-24px); letter-spacing: 10px; } to { opacity: 1; transform: translateX(0); } }
    @keyframes heroCopyReveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes heroTextFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @keyframes heroTitlePulse { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-3px) scale(1.012); } }
    @keyframes heroCopyFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
    @keyframes goldAmpersandReveal { from { opacity: 0; transform: translateY(18px) rotate(-8deg) scale(0.7); } to { opacity: 1; transform: translateY(0) rotate(0) scale(1); } }
    @keyframes heroScale { from { transform: scale(1.08); } to { transform: scale(1); } }
    @keyframes crownFloat { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    /* feature box */
    .feature-box {
      min-height:108px;
      display:flex;
      align-items:center;
      gap:16px;
      padding:20px 24px;
      text-align:left;
      background:#fff;
      border:0;
      border-right:1px solid #d6cbb8;
      border-radius:0;
      box-shadow:none;
      position:relative;
      transition:background 0.35s ease;
    }
    .feature-box:last-child { border-right:0; }
    .feature-box:nth-child(1)::after,
    .feature-box:nth-child(2)::after,
    .feature-box:nth-child(3)::after {
      content:'';
      position:absolute;
      top:22px;
      bottom:22px;
      right:-1px;
      width:1px;
      background:linear-gradient(180deg,transparent,#c9b99e 18%,#c9b99e 82%,transparent);
    }
    .feature-box i {
      width:48px;
      height:48px;
      flex:0 0 48px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border:0;
      border-radius:50%;
      background:#f4f0ea;
      color:var(--dark-red);
      font-size:1.2rem;
      margin:0;
      transition:0.35s ease;
    }
    .feature-box h6 {
      margin:0 0 5px;
      font-size:0.88rem;
      font-weight:800;
      text-transform:uppercase;
      letter-spacing:0.7px;
      color:#171717;
    }
    .feature-box p {
      max-width:210px;
      font-size:0.78rem;
      color:#777;
      line-height:1.45;
      margin:0;
    }
    .feature-box:hover { background:#fdfaf4; }
    .feature-box:hover i {
      background:var(--dark-red);
      color:#fff;
      transform:scale(1.05);
    }

    /* section */
    .section-title { font-family:'Playfair Display',serif; font-weight:700; font-size:2.8rem; margin-bottom:10px; }
    .section-title .text-gold { color:var(--gold); }
    .section-divider { width:80px; height:4px; background:var(--gold); margin:12px auto 35px; }

    /* contact form */
    .form-control, .form-select { border-radius:12px; border:2px solid #e8e4de; padding:14px 18px; font-size:0.95rem; transition:0.3s; background:#faf8f5; }
    .form-control:focus, .form-select:focus { border-color:var(--dark-red); box-shadow:0 0 0 0.25rem rgba(92,0,0,0.1); background:#fff; }
    textarea.form-control { resize:none; }
    .form-label { font-weight:600; color:#0f0f0f; font-size:0.9rem; letter-spacing:0.5px; }
    .contact-info-card { background:#fff; padding:32px 26px; text-align:center; border:1px solid #e8e4de; transition:0.4s ease; height:100%; border-radius:12px; box-shadow:0 8px 24px rgba(92,0,0,0.055); }
    .contact-info-card:hover { border-color:var(--gold); transform:translateY(-6px); box-shadow:0 16px 38px rgba(92,0,0,0.11); }
    .contact-info-card i { font-size:2.8rem; color:var(--dark-red); margin-bottom:15px; }
    .contact-info-card h5 { font-weight:700; color:#0f0f0f; margin-bottom:8px; }
    .contact-info-card p { color:#555; font-size:1.1rem; margin-bottom:5px; }
    .contact-info-card a { color:var(--dark-red); text-decoration:none; font-weight:600; transition:0.3s; }
    .contact-info-card a:hover { color:var(--gold); }

    /* clothing carousel */
    .clothing-carousel {
      max-width: 760px;
      margin: 10px auto 36px;
      overflow: hidden;
      border: 1px solid #eee8df;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 8px 24px rgba(92,0,0,0.055);
    }
    .clothing-carousel-track {
      display: flex;
      width: max-content;
      animation: clothingMarquee 22s linear infinite;
    }
    .clothing-carousel:hover .clothing-carousel-track {
      animation-play-state: paused;
    }
    .clothing-slide {
      width: 170px;
      height: 220px;
      flex: 0 0 170px;
      margin: 12px 8px;
      overflow: hidden;
      border-radius: 10px;
      background: #f1ede6;
    }
    .clothing-slide img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
      object-position: center top;
      transition: transform 0.5s ease;
    }
    .clothing-slide:hover img { transform: scale(1.06); }
    @keyframes clothingMarquee {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }
    @media (max-width:576px) {
      .clothing-slide { width: 135px; flex-basis: 135px; height: 175px; }
    }

    /* product card */
    .product-card, .card { border-radius: 12px; }
    .product-card { background:#fff; border:1px solid #eee8df; transition:all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow:0 8px 26px rgba(92,0,0,0.06); overflow:hidden; height:100%; position:relative; }
    .product-card::before { content:''; position:absolute; top:0; left:0; width:100%; height:4px; background:var(--gold); transform:scaleX(0); transition:0.4s ease; z-index:2; }
    .product-card:hover::before { transform:scaleX(1); }
    .product-card:hover { transform:translateY(-8px); border-color:rgba(201,168,76,0.55); box-shadow:0 18px 44px rgba(92,0,0,0.13); }
    .product-card .card-img-top { height:280px; object-fit:cover; transition:0.6s ease; }
    .product-card:hover .card-img-top { transform:scale(1.04); }
    .product-card .card-body { padding:24px 22px 22px; border-top:1px solid #f2e7d8; }
    .product-card h5 { font-weight:700; text-transform:uppercase; letter-spacing:1.2px; color:#0f0f0f; font-size:1.02rem; margin-bottom:8px; }
    .product-card .card-text { color:#7b7b7b; font-size:0.93rem; line-height:1.6; }
    .product-card .product-price { font-weight:700; color:var(--dark-red); font-size:1.12rem; margin:10px 0 14px; }
    .product-card .add-to-cart-btn { background:linear-gradient(135deg, var(--dark-red), #7a0000); color:#fff; border:none; padding:10px 20px; width:100%; text-transform:uppercase; letter-spacing:1px; font-weight:600; transition:0.3s; cursor:pointer; border-radius:10px; box-shadow:0 6px 16px rgba(92,0,0,0.12); }
    .product-card .add-to-cart-btn:hover { background:linear-gradient(135deg, var(--gold), #e3bf5f); color:#0f0f0f; transform:translateY(-2px); box-shadow:0 8px 18px rgba(201,168,76,0.22); }
    .product-card .add-to-cart-btn.added { background:#28a745; }

    /* footer */
    footer { background-color:#0f0f0f; color:#aaa; padding:60px 0 25px; }
    footer h5 { color:#fff; font-weight:600; letter-spacing:1.5px; margin-bottom:20px; }
    footer a { color:#aaa; text-decoration:none; transition:0.3s; }
    footer a:hover { color:var(--gold); }
    .footer-social i { font-size:1.6rem; margin-right:18px; color:#fff; transition:0.3s; }
    .footer-social i:hover { color:var(--gold); transform:translateY(-4px); }

    /* whatsapp float */
    .whatsapp-float {
      position:fixed; bottom:30px; right:30px; background:#25d366; color:#fff; width:62px; height:62px;
      border-radius:50%; text-align:center; font-size:2.6rem; line-height:62px;
      box-shadow:0 4px 25px rgba(37,211,102,0.4); z-index:999; transition:0.3s; animation:pulse 2s infinite;
    }
    .whatsapp-float:hover { transform:scale(1.1); color:#fff; }
    @keyframes pulse {
      0% { box-shadow:0 4px 25px rgba(37,211,102,0.4); }
      50% { box-shadow:0 4px 40px rgba(37,211,102,0.7); }
      100% { box-shadow:0 4px 25px rgba(37,211,102,0.4); }
    }

    /* responsive */
    @media (max-width:992px) {
      .hero-content h1 { font-size:4rem; }
      .cart-dropdown { width:min(380px, calc(100vw - 32px)); }
      .hero-logo .hero-ds { --d-left:24px; --s-left:64px; width:130px; height:70px; }
      .hero-logo .hero-ds .letter-d { font-size:70px; }
      .hero-logo .hero-ds .letter-s { font-size:70px; }
      .hero-logo { width:130px; height:112px; grid-template-rows:42px 70px; }
      .hero-logo .crown { font-size:38px; }
      .logo-ds { width:90px; height:46px; }
      .logo-ds .letter-d { font-size:46px; }
      .logo-ds .letter-s { font-size:46px; left:40px; }
    }
    @media (max-width:992px) {
      .navbar .navbar-collapse {
        margin-top: 8px;
        padding: 10px;
        border: 1px solid rgba(201,168,76,0.22);
        border-radius: 10px;
        background: rgba(75,0,0,0.96);
        box-shadow: 0 12px 30px rgba(0,0,0,0.18);
      }
      .navbar .nav-link { width: 100%; margin: 2px 0; }
    }
    @media (max-width:768px) {
      .hero-content h1 { font-size:2.8rem; }
      .hero-content .sub-text { font-size:1rem; letter-spacing:2px; }
      .hero-content .description { font-size:0.95rem; }
      .hero-stats { gap:30px; padding-top:30px; margin-top:40px; }
      .hero-stats .stat-item .number { font-size:1.8rem; }
      .feature-box { min-height:108px; border-right:none; border-bottom:1px solid #eee; padding:18px 16px; }
      .feature-box:last-child { border-bottom:none; }
      .section-title { font-size:2.2rem; }
      .navbar .navbar-brand { margin-right: 8px; }
      .navbar .navbar-brand .brand-text { font-size:1.05rem; letter-spacing:1px; }
      .navbar .brand-crown { font-size:1rem; }
      .hero-content .btn-group { flex-direction:column; align-items:center; }
      .hero-content .btn-group .btn { width:100%; max-width:300px; }
      .hero-bg { opacity:0.5; }
      .cart-dropdown { width:min(340px, calc(100vw - 32px)); left:50%; transform:translateX(-50%); }
      .cart-dropdown .cart-item { padding:10px 15px; }
      .cart-dropdown .cart-item .item-info img { width:35px; height:35px; }
      .cart-dropdown .cart-item .item-info { gap:8px; }
      .cart-dropdown .cart-item .item-actions { gap:6px; margin-left:6px; }
      .cart-dropdown .cart-item .item-actions .item-price { font-size:0.8rem; min-width:0; }
      .cart-dropdown .cart-item .item-actions .qty-btn { width:30px; height:30px; font-size:0.8rem; }
      .logo-container { margin-right:5px; }
      .logo-ds { width:80px; height:40px; }
      .logo-ds .letter-d { font-size:40px; }
      .logo-ds .letter-s { font-size:40px; left:40px; }
      .hero-logo .hero-ds { --d-left:22px; --s-left:62px; width:120px; height:58px; }
      .hero-logo .hero-ds .letter-d { font-size:58px; }
      .hero-logo .hero-ds .letter-s { font-size:58px; }
      .hero-logo { width:120px; height:94px; grid-template-rows:36px 58px; }
      .hero-logo .crown { font-size:32px; }
    }
    @media (max-width:576px) {
      .feature-box.col-6 { width:100%; min-height:96px; }
      .feature-box { align-items:center; padding:18px 20px; }
      .feature-box i { width:44px; height:44px; flex-basis:44px; }
      .hero-content h1 { font-size:2.2rem; }
      .hero-content .tagline { font-size:0.75rem; letter-spacing:4px; }
      .hero-stats { flex-direction:column; gap:15px; text-align:center; }
      .whatsapp-float { width:50px; height:50px; font-size:2rem; line-height:50px; bottom:20px; right:20px; }
      .cart-dropdown { width:min(340px, calc(100vw - 24px)); left:50%; transform:translateX(-50%); max-height:min(420px, calc(100vh - 90px)); }
      .cart-dropdown .cart-item { padding:8px 12px; }
      .cart-dropdown .cart-item .item-info img { width:30px; height:30px; }
      .cart-dropdown .cart-item .item-info .item-name { font-size:0.75rem; }
      .cart-dropdown .cart-item .item-info { gap:8px; }
      .cart-dropdown .cart-item .item-actions { gap:6px; margin-left:4px; }
      .cart-dropdown .cart-item .item-actions .item-price { font-size:0.7rem; min-width:0; }
      .cart-dropdown .cart-item .item-actions .qty-btn { width:28px; height:28px; font-size:0.7rem; }
      .cart-dropdown .cart-footer .order-btn { font-size:0.7rem; padding:8px 15px; }
      .cart-dropdown .cart-header h6 { font-size:0.9rem; }
      .cart-dropdown .cart-footer .total-amount { font-size:1rem; }
      .hero-logo .hero-ds { --d-left:16px; --s-left:56px; width:100px; height:48px; }
      .hero-logo .hero-ds .letter-d { font-size:48px; }
      .hero-logo .hero-ds .letter-s { font-size:48px; }
      .hero-logo { width:100px; height:80px; grid-template-rows:32px 48px; }
      .hero-logo .crown { font-size:28px; }
    }
    @media (prefers-reduced-motion: reduce) {
      [data-card-reveal], [data-copy-reveal] { opacity: 1; transform: none; transition: none; }
      .hero-bg, .hero-logo, .hero-content .gold-line, .hero-content .tagline, .hero-content h1,
      .hero-content .sub-text, .hero-content .description, .hero-content .btn-group, .hero-stats,
      .hero-logo .crown { animation: none !important; opacity: 1; transform: none; }
      [data-reveal] { opacity: 1; transform: none; transition: none; }
    }
    @media (max-width:400px) {
      .cart-dropdown { width:calc(100vw - 24px); left:50%; transform:translateX(-50%); }
      .cart-dropdown .cart-item .item-actions .item-price { font-size:0.65rem; min-width:0; }
      .cart-dropdown .cart-item .item-actions .qty-btn { width:24px; height:24px; font-size:0.6rem; }
      .cart-dropdown .cart-item .item-info .item-name { font-size:0.7rem; }
      .hero-logo .hero-ds { --d-left:13px; --s-left:53px; width:90px; height:40px; }
      .hero-logo .hero-ds .letter-d { font-size:40px; }
      .hero-logo .hero-ds .letter-s { font-size:40px; }
      .hero-logo { width:90px; height:68px; grid-template-rows:28px 40px; }
      .hero-logo .crown { font-size:24px; }
      .logo-ds { width:70px; height:34px; }
      .logo-ds .letter-d { font-size:34px; }
      .logo-ds .letter-s { font-size:34px; left:40px; }
    }
    @media (max-width:768px) {
      .cart-dropdown {
        position:absolute;
        top:12px;
        right:12px;
        bottom:auto;
        left:12px;
        width:auto;
        max-height:calc(100vh - 24px);
        transform:none;
        margin-top:0;
        z-index:1100;
      }
    }
  </style>
</head>
<body>

<!-- ======== NAVBAR ======== -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <span class="brand-crown"><i class="fas fa-crown"></i></span>
      <span class="brand-text">
        <span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" id="navbarToggler">
      <span class="navbar-toggler-icon"></span>
      <span class="cart-badge-toggle" id="cartBadgeToggle">0</span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="collection.php"><i class="fas fa-tshirt"></i> Collection</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-phone"></i> Contact</a></li>
        <li class="nav-item">
          <a class="nav-link" href="#" id="cartToggle" style="position:relative;">
            <i class="fas fa-shopping-cart"></i> Cart
            <span class="cart-badge" id="cartBadge">0</span>
          </a>
          <div class="cart-dropdown" id="cartDropdown">
            <div class="cart-header">
              <h6><i class="fas fa-shopping-cart"></i> Your Cart</h6>
              <span class="close-cart" id="closeCart"><i class="fas fa-times"></i></span>
            </div>
            <div id="cartItems"></div>
            <div class="cart-footer" id="cartFooter">
              <div style="display:flex; justify-content:space-between; width:100%; align-items:center; flex-wrap:wrap; gap:8px;">
                <span class="total-label">Total:</span>
                <span class="total-amount" id="cartTotal">₦0.00</span>
              </div>
              <button class="order-btn" id="orderNowBtn" style="display:none;">
                <i class="fas fa-check-circle me-2"></i>Place Order
              </button>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ======== HERO ======== -->
<section class="hero">
  <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1920&h=1080&fit=crop&q=80" alt="Luxury Fashion" class="hero-bg">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-logo">
      <span class="crown"><i class="fas fa-crown"></i></span>
      <div class="hero-ds">
        <span class="letter-d">D</span>
        <span class="letter-s">S</span>
      </div>
    </div>
    <div class="gold-line"></div>
    <p class="tagline">Since 2026</p>
    <h1>DON STAN <br><span class="text-gold">&</span> CO.</h1>
    <p class="sub-text">Luxury Look • Affordable Price</p>
    <p class="description">Dress Well. Feel Powerful. — Look Good. Live Bold. Premium fashion for the modern man and woman.</p>
    <div class="btn-group">
      <a href="collection.php" class="btn btn-dark-red"><i class="fas fa-shopping-bag me-2"></i>Explore Collection</a>
      <a href="#contact" class="btn btn-gold"><i class="fas fa-envelope me-2"></i>Contact Us</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item"><span class="number">500+</span><span class="label">Happy Customers</span></div>
      <div class="stat-item"><span class="number">50+</span><span class="label">Premium Brands</span></div>
      <div class="stat-item"><span class="number">100%</span><span class="label">Satisfaction</span></div>
    </div>
  </div>
</section>

<!-- ======== FEATURES ======== -->
<section class="bg-white py-4 border-bottom">
  <div class="container">
    <div class="row text-center" data-reveal data-stagger>
      <div class="col-md-3 col-6 feature-box" style="--reveal-index:0"><i class="fas fa-tshirt"></i><h6>Premium Quality</h6><p>Finest fabrics, perfect finish</p></div>
      <div class="col-md-3 col-6 feature-box" style="--reveal-index:1"><i class="fas fa-coins"></i><h6>Affordable Price</h6><p>Luxury look at a fair price</p></div>
      <div class="col-md-3 col-6 feature-box" style="--reveal-index:2"><i class="fas fa-palette"></i><h6>Stylish Designs</h6><p>Trendy, timeless & versatile</p></div>
      <div class="col-md-3 col-6 feature-box" style="--reveal-index:3"><i class="fas fa-smile"></i><h6>Comfort & Confidence</h6><p>Feel good in every outfit</p></div>
    </div>
  </div>
</section>

<!-- ======== CONTACT ======== -->
<section id="contact" class="py-5" style="background-color:#f8f6f3;">
  <div class="container">
    <h2 class="section-title text-center" data-reveal>Get In <span class="text-gold">Touch</span></h2>
    <div class="section-divider" data-reveal></div>
    <p class="text-center text-muted mb-5" data-reveal style="font-size:1.1rem;">Reach out to us directly via phone, email, or WhatsApp</p>
    <div class="row g-4" data-reveal data-stagger>
      <div class="col-md-4">
        <div class="contact-info-card"><i class="fas fa-phone-alt"></i><h5>Call Us</h5><p><a href="tel:+6287811559905">+62878-1155-9905</a></p><p class="small text-muted">Mon - Sat, 9AM - 9PM</p></div>
      </div>
      <div class="col-md-4">
        <div class="contact-info-card"><i class="fas fa-envelope"></i><h5>Email Us</h5><p><a href="mailto:info@donstanco.com">info@donstanco.com</a></p><p class="small text-muted">We reply within 24 hours</p></div>
      </div>
      <div class="col-md-4">
        <div class="contact-info-card"><i class="fab fa-whatsapp" style="color:#25d366;"></i><h5>WhatsApp</h5><p><a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">+62878-1155-9905</a></p><p class="small text-muted">Fastest response time</p></div>
      </div>
    </div>
    <div class="clothing-carousel" aria-label="Featured clothing slider">
      <div class="clothing-carousel-track">
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=400&h=500&fit=crop&q=82" alt="Light blue shirt"></div>
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=500&fit=crop&q=82" alt="Denim jacket"></div>
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=500&fit=crop&q=82" alt="Leather jacket"></div>
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=400&h=500&fit=crop&q=82" alt="Casual knitwear"></div>
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=400&h=500&fit=crop&q=82" alt="Evening dress"></div>
        <div class="clothing-slide"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=500&fit=crop&q=82" alt="Fashion sneakers"></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=400&h=500&fit=crop&q=82" alt=""></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=500&fit=crop&q=82" alt=""></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=500&fit=crop&q=82" alt=""></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=400&h=500&fit=crop&q=82" alt=""></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=400&h=500&fit=crop&q=82" alt=""></div>
        <div class="clothing-slide" aria-hidden="true"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=500&fit=crop&q=82" alt=""></div>
      </div>
    </div>
    <div class="row mt-5">
      <div class="col-lg-6 mx-auto">
        <div class="card border-0 shadow-lg" style="border-radius: 12px;">
          <div class="card-body p-5">
            <h3 class="text-center mb-2" style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:700;">Send Us a <span class="text-gold">Message</span></h3>
            <div class="section-divider" style="margin-bottom:25px;"></div>
            <p class="text-center text-muted small">Fill the form and we'll get back to you</p>
            <form action="#" method="POST">
              <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required></div>
              <div class="mb-3"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" placeholder="you@example.com" required></div>
              <div class="mb-3"><label class="form-label">Phone Number</label><input type="tel" name="phone" class="form-control" placeholder="e.g. +234 800 000 0000" required></div>
              <div class="mb-3"><label class="form-label">Item Interested In</label>
                <select name="item" class="form-select">
                  <option>Men's Casual Wear</option><option>Men's Formal Wear</option><option>Men's Outer Wear</option>
                  <option>Women's Luxury Dresses</option><option>Women's Footwear</option><option>Women's Hand Bags</option>
                  <option>Accessories - Watches</option><option>Accessories - Chains</option><option>Accessories - Sunglasses</option>
                  <option>Other (specify in message)</option>
                </select>
              </div>
              <div class="mb-3"><label class="form-label">Additional Details</label><textarea name="message" class="form-control" rows="3" placeholder="Size, color, quantity, etc..."></textarea></div>
              <button type="submit" class="btn btn-dark-red w-100" style="border-radius:12px;"><i class="fas fa-paper-plane me-2"></i>Send Inquiry</button>
            </form>
            <hr class="my-4">
            <div class="text-center">
              <p class="mb-2 fw-bold">Or order faster via:</p>
              <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="btn btn-gold px-5" style="border-radius:12px;"><i class="fab fa-whatsapp me-2"></i>WhatsApp / Viber: +62878-1155-9905</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======== FOOTER ======== -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="brand-logo"><span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.</h5>
        <p class="small">Luxury Look. Affordable Price.<br>Dress Well. Feel Powerful.</p>
        <div class="footer-social"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook"></i></a><a href="#"><i class="fab fa-tiktok"></i></a></div>
      </div>
      <div class="col-md-4 mb-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled small"><li><a href="index.php">Home</a></li><li><a href="collection.php">Collection</a></li><li><a href="#contact">Contact Us</a></li><li><a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">Order on WhatsApp</a></li></ul>
      </div>
      <div class="col-md-4 mb-4">
        <h5>Contact Info</h5>
        <ul class="list-unstyled small">
          <li><i class="fas fa-phone text-gold me-2"></i> <a href="tel:+6287811559905">+62878-1155-9905</a></li>
          <li><i class="fas fa-envelope text-gold me-2"></i> <a href="mailto:info@donstanco.com">info@donstanco.com</a></li>
          <li><i class="fab fa-whatsapp text-gold me-2"></i> <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">WhatsApp</a></li>
          <li><i class="fas fa-clock text-gold me-2"></i> Fast Response</li>
          <li><i class="fas fa-shield-alt text-gold me-2"></i> 100% Safe & Secure</li>
        </ul>
        <p class="small mt-2"><a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="text-gold"><i class="fas fa-qrcode me-1"></i> Scan to Chat on WhatsApp</a></p>
      </div>
    </div>
    <hr class="bg-secondary">
    <p class="text-center small mb-0">&copy; 2026 DON STAN & CO. All rights reserved.</p>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="whatsapp-float"><i class="fab fa-whatsapp"></i></a>

<!-- ======== CART JS ======== -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    let cart = JSON.parse(localStorage.getItem('donstan_cart')) || [];
    const cartToggle = document.getElementById('cartToggle');
    const cartDropdown = document.getElementById('cartDropdown');
    const closeCart = document.getElementById('closeCart');
    const cartItemsContainer = document.getElementById('cartItems');
    const cartBadge = document.getElementById('cartBadge');
    const cartBadgeToggle = document.getElementById('cartBadgeToggle');
    const cartTotal = document.getElementById('cartTotal');
    const orderNowBtn = document.getElementById('orderNowBtn');
    let isDeleting = false;

    const revealElements = document.querySelectorAll('[data-reveal]');
    revealElements.forEach((element, elementIndex) => {
      if (element.hasAttribute('data-stagger')) {
        element.querySelectorAll(':scope > *').forEach((child, childIndex) => {
          child.style.setProperty('--reveal-index', childIndex);
        });
      }
      if (!element.hasAttribute('data-reveal-delay')) {
        element.style.setProperty('--reveal-index', elementIndex % 4);
      }
    });

    const cardElements = document.querySelectorAll('.feature-box, .product-card, .contact-info-card');
    cardElements.forEach((card, index) => {
      card.setAttribute('data-card-reveal', '');
      card.style.setProperty('--card-delay', `${(index % 4) * 90}ms`);
    });

    const copyElements = document.querySelectorAll('h2, h3, h5, h6, p, li, .nav-link, .navbar-brand, .section-title, .feature-box h6, .feature-box p, .product-card h5, .product-card .card-text, .product-price, .contact-info-card h5, .contact-info-card p, footer a');
    copyElements.forEach((copy, index) => {
      if (copy.closest('.navbar')) return;
      if (copy.closest('.hero')) return;
      if (copy.closest('[data-card-reveal]')) return;
      copy.setAttribute('data-copy-reveal', '');
      copy.style.setProperty('--copy-delay', `${(index % 5) * 55}ms`);
    });

    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { entry.target.classList.toggle('is-visible', entry.isIntersecting); });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      revealElements.forEach(element => revealObserver.observe(element));

      const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { entry.target.classList.toggle('is-visible', entry.isIntersecting); });
      }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
      document.querySelectorAll('[data-card-reveal]').forEach(card => cardObserver.observe(card));

      const copyObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { entry.target.classList.toggle('is-visible', entry.isIntersecting); });
      }, { threshold: 0.08, rootMargin: '0px 0px -25px 0px' });
      document.querySelectorAll('[data-copy-reveal]').forEach(copy => copyObserver.observe(copy));
    } else {
      revealElements.forEach(element => element.classList.add('is-visible'));
      document.querySelectorAll('[data-card-reveal]').forEach(card => card.classList.add('is-visible'));
      document.querySelectorAll('[data-copy-reveal]').forEach(copy => copy.classList.add('is-visible'));
    }

    function updateBadges() {
      const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
      if (totalItems > 0) {
        cartBadge.textContent = totalItems;
        cartBadge.classList.add('show');
      } else {
        cartBadge.classList.remove('show');
        cartBadge.textContent = '0';
      }
      if (totalItems > 0 && !cartDropdown.classList.contains('show')) {
        cartBadgeToggle.textContent = totalItems;
        cartBadgeToggle.classList.add('show');
        cartBadgeToggle.classList.add('pulse');
        setTimeout(() => cartBadgeToggle.classList.remove('pulse'), 400);
      } else {
        cartBadgeToggle.classList.remove('show');
        cartBadgeToggle.textContent = '0';
      }
    }

    function renderCart() {
      if (cart.length === 0) {
        cartItemsContainer.innerHTML = `<div class="empty-cart"><i class="fas fa-shopping-cart"></i><p>Your cart is empty</p><small>Browse our collection and add items</small></div>`;
        cartTotal.textContent = '₦0.00';
        orderNowBtn.style.display = 'none';
        updateBadges();
        return;
      }
      let html = '', total = 0;
      cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `<div class="cart-item" id="cart-item-${index}">
          <div class="item-info"><img src="${item.image}" alt="${item.name}" onerror="this.style.display='none'"><div class="item-details"><div class="item-name">${item.name}</div><div class="item-qty">Qty: ${item.quantity}</div></div></div>
          <div class="item-actions"><span class="item-price">₦${itemTotal.toLocaleString()}</span><button class="qty-btn remove-item" onclick="removeItem(${index})" aria-label="Remove ${item.name} from cart"><i class="fas fa-trash"></i></button></div>
        </div>`;
      });
      cartItemsContainer.innerHTML = html;
      cartTotal.textContent = `₦${total.toLocaleString()}`;
      orderNowBtn.style.display = 'block';
      updateBadges();
    }

    window.removeItem = function(index) {
      isDeleting = true;
      cart.splice(index, 1);
      localStorage.setItem('donstan_cart', JSON.stringify(cart));
      renderCart();
      updateBadges();
      if (cart.length === 0) { orderNowBtn.style.display = 'none'; cartTotal.textContent = '₦0.00'; }
      setTimeout(() => isDeleting = false, 300);
    };

    cartToggle.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); cartDropdown.classList.toggle('show'); updateBadges(); renderCart(); });
    closeCart.addEventListener('click', function(e) { e.stopPropagation(); cartDropdown.classList.remove('show'); updateBadges(); });
    document.addEventListener('click', function(e) { if (isDeleting) { isDeleting = false; return; } if (!cartToggle.contains(e.target) && !cartDropdown.contains(e.target)) { if (cartDropdown.classList.contains('show')) { cartDropdown.classList.remove('show'); updateBadges(); } } });
    orderNowBtn.addEventListener('click', function(e) { e.stopPropagation(); if (cart.length === 0) { alert('Your cart is empty.'); return; } cartDropdown.classList.remove('show'); window.location.href = 'place-order.php'; });

    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
      button.addEventListener('click', function(e) {
        e.stopPropagation();
        const name = this.getAttribute('data-name');
        const price = parseInt(this.getAttribute('data-price'));
        const image = this.getAttribute('data-image');
        const existing = cart.find(item => item.name === name);
        if (existing) existing.quantity += 1;
        else cart.push({ name, price, image, quantity: 1 });
        localStorage.setItem('donstan_cart', JSON.stringify(cart));
        updateBadges();
        renderCart();
        this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
        this.classList.add('added');
        setTimeout(() => { this.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Add to Cart'; this.classList.remove('added'); }, 1500);
        cartDropdown.classList.add('show');
        updateBadges();
      });
    });

    renderCart();
    updateBadges();
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>