<?php
// collection.php - Collection page with cart functionality
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DON STAN & CO. - Our Collection</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ---------- CUSTOM STYLES ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f6f3;
            color: #1a1a1a;
            overflow-x: hidden;
            padding-top: 80px;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 2px;
        }

        :root {
            --dark-red: #5C0000;
            --dark-red-hover: #3d0000;
            --gold: #C9A84C;
            --gold-hover: #b8963a;
        }

        .bg-dark-red { background-color: var(--dark-red) !important; }
        .text-dark-red { color: var(--dark-red) !important; }
        .text-gold { color: var(--gold) !important; }
        .bg-gold { background-color: var(--gold) !important; }

        .btn-dark-red {
            background-color: var(--dark-red);
            border: 2px solid var(--dark-red);
            color: #fff;
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            font-size: 0.85rem;
        }
        .btn-dark-red:hover {
            background-color: var(--dark-red-hover);
            border-color: var(--dark-red-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(92, 0, 0, 0.3);
        }

        .btn-gold {
            background-color: var(--gold);
            border: 2px solid var(--gold);
            color: #fff;
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            font-size: 0.85rem;
        }
        .btn-gold:hover {
            background-color: var(--gold-hover);
            border-color: var(--gold-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(201, 168, 76, 0.3);
        }

        .btn-outline-dark-red {
            background: transparent;
            border: 2px solid var(--dark-red);
            color: var(--dark-red);
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            font-size: 0.75rem;
        }
        .btn-outline-dark-red:hover {
            background: var(--dark-red);
            color: #fff;
        }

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
            background: rgba(255,255,255,0.07);
            border-radius: 6px;
        }
        .navbar .nav-link:hover::after,
        .navbar .nav-link.active::after { transform: scaleX(1); }
        .navbar .navbar-brand { padding: 0; margin-right: 24px; }
        .navbar .navbar-brand img { max-height: 45px; width: auto; }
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

        .navbar-toggler .cart-badge-toggle {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: #0f0f0f;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50%;
            min-width: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid var(--dark-red);
            display: none !important;
            line-height: 1.4;
        }
        .navbar-toggler .cart-badge-toggle.show { display: block !important; }
        .navbar-toggler .cart-badge-toggle.pulse { animation: cartPulse 0.4s ease; }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: #0f0f0f;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50%;
            min-width: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid var(--dark-red);
            display: none !important;
            line-height: 1.4;
        }
        .cart-badge.show { display: block !important; }
        .cart-badge.pulse { animation: cartPulse 0.4s ease; }

        @keyframes cartPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.5); }
            100% { transform: scale(1); }
        }

        /* ---------- CART DROPDOWN ---------- */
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
        .cart-dropdown.show {
            display: flex;
            flex-direction: column;
        }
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
        .cart-dropdown .cart-header h6 {
            margin: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .cart-dropdown .cart-header .close-cart {
            color: #fff;
            cursor: pointer;
            font-size: 1.2rem;
            transition: 0.3s;
        }
        .cart-dropdown .cart-header .close-cart:hover { color: var(--gold); }
        .cart-dropdown #cartItems {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }
        .cart-dropdown .cart-item {
            padding: 12px 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s;
        }
        .cart-dropdown .cart-item:hover { background: #faf8f5; }
        .cart-dropdown .cart-item .item-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }
        .cart-dropdown .cart-item .item-info img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            flex-shrink: 0;
            border-radius: 6px;
        }
        .cart-dropdown .cart-item .item-info .item-details { flex: 1; min-width: 0; }
        .cart-dropdown .cart-item .item-info .item-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a1a1a;
            overflow-wrap: anywhere;
        }
        .cart-dropdown .cart-item .item-info .item-qty {
            font-size: 0.75rem;
            color: #888;
        }
        .cart-dropdown .cart-item .item-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            margin-left: 8px;
        }
        .cart-dropdown .cart-item .item-actions .item-price {
            font-weight: 700;
            color: var(--dark-red);
            font-size: 0.85rem;
            min-width: 50px;
            text-align: right;
            white-space: nowrap;
        }
        .cart-dropdown .cart-item .item-actions .qty-btn {
            background: #dc3545;
            color: #fff;
            border: none;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.85rem;
            border-radius: 0;
        }
        .cart-dropdown .cart-item .item-actions .qty-btn:hover {
            background: #b02a37;
            transform: scale(1.05);
        }
        .cart-dropdown .cart-footer {
            padding: 15px 20px;
            background: #f8f6f3;
            border-top: 2px solid var(--gold);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            flex: 0 0 auto;
        }
        .cart-dropdown .cart-footer .total-label {
            font-weight: 600;
            color: #1a1a1a;
        }
        .cart-dropdown .cart-footer .total-amount {
            font-weight: 700;
            color: var(--dark-red);
            font-size: 1.2rem;
        }
        .cart-dropdown .cart-footer .order-btn {
            background: var(--gold);
            color: #ffffff !important;
            border: none;
            padding: 10px 25px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
            transition: 0.3s;
            cursor: pointer;
            width: 100%;
            margin-top: 5px;
            border-radius: 0;
        }
        .cart-dropdown .cart-footer .order-btn:hover {
            background: var(--gold-hover);
            transform: scale(1.02);
        }
        .cart-dropdown .empty-cart {
            padding: 40px 20px;
            text-align: center;
            color: #888;
        }
        .cart-dropdown .empty-cart i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 15px;
        }

        /* ---------- COLLECTION PAGE HEADER ---------- */
        .collection-header {
            background:
                linear-gradient(90deg, rgba(92,0,0,0.92) 0%, rgba(61,0,0,0.76) 55%, rgba(61,0,0,0.68) 100%),
                url('https://images.unsplash.com/photo-1445205170230-053b83016050?w=1920&h=700&fit=crop&q=85') center 42% / cover no-repeat;
            min-height: 310px;
            height: auto;
            display: flex;
            align-items: center;
            padding: 28px 0 24px;
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .collection-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(255,255,255,0.10) 48%, transparent 66%);
            transform: translateX(-130%);
            animation: collectionHeaderShimmer 5.5s ease-in-out 1.2s infinite;
            pointer-events: none;
        }
        .collection-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold);
        }
        .collection-header .container {
            position: relative;
            z-index: 1;
            animation: collectionHeaderRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .collection-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 900;
            margin: 12px 0 8px;
            animation: collectionTextReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }
        .collection-header h1 .text-gold { color: var(--gold); }
        .collection-header p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 2px;
            animation: collectionTextReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both;
        }
        .collection-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0 auto 4px;
            justify-content: center;
            animation: collectionTextReveal 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }
        .collection-header .breadcrumb-item a {
            color: var(--gold);
            text-decoration: none;
        }
        .collection-header .breadcrumb-item.active {
            color: rgba(255,255,255,0.6);
        }
        .collection-header .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,0.4);
        }
        .collection-header .search-container {
            margin: 18px auto 0;
            animation: collectionTextReveal 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes collectionHeaderRise {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes collectionTextReveal {
            from { opacity: 0; transform: translateY(18px); filter: blur(5px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        @keyframes collectionHeaderShimmer {
            0%, 35% { transform: translateX(-130%); }
            70%, 100% { transform: translateX(130%); }
        }

        /* ---------- SEARCH BAR ---------- */
        .search-container {
            max-width: 720px;
            width: 100%;
            margin: 20px auto 30px;
            position: relative;
        }
        .search-container .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-red);
            font-size: 1.1rem;
            z-index: 10;
        }
        .search-container .search-input {
            width: 100%;
            padding: 13px 20px 13px 50px;
            border: 1px solid #e8ddd0;
            border-radius: 999px;
            background: #faf7f2;
            color: #333;
            font-size: 0.95rem;
            transition: all 0.4s ease;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.03);
        }
        .search-container .search-input::placeholder {
            color: #8f8275;
        }
        .search-container .search-input:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.16);
        }
        .search-container .search-clear {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9a8f82;
            cursor: pointer;
            display: none;
            font-size: 1rem;
            transition: 0.3s;
        }
        .search-container .search-clear:hover { color: var(--gold); }
        .search-container .search-clear.visible { display: block; }

        /* ---------- SIDEBAR ---------- */
        .sidebar {
            background: #fff;
            padding: 20px 0;
            border: 1px solid #e8e4de;
        }
        .sidebar .sidebar-title {
            font-weight: 700;
            color: var(--dark-red);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 20px 15px 20px;
            border-bottom: 2px solid var(--gold);
            margin-bottom: 15px;
            font-size: 1rem;
        }
        .sidebar .category-group { margin-bottom: 15px; }
        .sidebar .category-group .category-header {
            font-weight: 700;
            color: #1a1a1a;
            padding: 10px 20px;
            background: #f8f6f3;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 3px solid var(--gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sidebar .category-group .category-header:hover { background: #f0ebe3; }
        .sidebar .category-group .category-header i { transition: 0.3s; }
        .sidebar .category-group .category-header.active i { transform: rotate(180deg); }
        .sidebar .category-group .sub-categories {
            display: none;
            padding: 5px 0;
        }
        .sidebar .category-group .sub-categories.show { display: block; }
        .sidebar .category-group .sub-categories a {
            display: block;
            padding: 8px 20px 8px 40px;
            color: #555;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
            border-left: 2px solid transparent;
            cursor: pointer;
        }
        .sidebar .category-group .sub-categories a:hover {
            color: var(--dark-red);
            background: #f8f6f3;
            border-left-color: var(--gold);
        }
        .sidebar .category-group .sub-categories a i {
            margin-right: 10px;
            color: var(--gold);
            width: 16px;
        }
        .sidebar .category-group .sub-categories a.active-filter {
            color: var(--dark-red);
            background: #f0ebe3;
            border-left-color: var(--dark-red);
            font-weight: 600;
        }

        /* ---------- CARD SHAPES ---------- */
        .card,
        .category-card {
            border-radius: 12px;
        }

        /* ---------- PRODUCT CARDS ---------- */
        .category-section > h3.collection-reveal {
            opacity: 0;
            transform: translateX(-24px);
            transition: opacity 0.7s ease, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .category-section > h3.collection-reveal.is-visible {
            opacity: 1;
            transform: translateX(0);
        }
        .category-item.collection-reveal {
            opacity: 0;
            transform: translateY(32px) scale(0.98);
            transition:
                opacity 0.65s ease,
                transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: calc(var(--collection-delay, 0) * 70ms);
        }
        .category-item.collection-reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .category-card {
            background: #fff;
            border: 1px solid #e5dfd5;
            border-radius: 12px;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 7px 22px rgba(43,35,28,0.06);
            overflow: hidden;
            height: 100%;
            position: relative;
        }
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold);
            transform: scaleX(0);
            transition: 0.4s ease;
            z-index: 2;
        }
        .category-card:hover::before { transform: scaleX(1); }
        .category-card:hover {
            transform: translateY(-6px);
            border-color: rgba(201,168,76,0.70);
            box-shadow: 0 16px 38px rgba(92, 0, 0, 0.11);
        }
        .category-card .card-img-top {
            height: 300px;
            object-fit: cover;
            object-position: center top;
            transition: 0.6s ease;
        }
        .category-card:hover .card-img-top { transform: scale(1.06); }
        .category-card .card-body {
            min-height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 20px 20px 20px;
            border-top: 1px solid #eee8df;
            background: #fff;
        }
        .category-card .discount-tag {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #fff5c9, var(--gold));
            color: var(--dark-red);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(92, 0, 0, 0.12);
            box-shadow: 0 6px 14px rgba(92, 0, 0, 0.12);
            backdrop-filter: blur(4px);
            z-index: 3;
        }
        .category-card h5 {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #0f0f0f;
            font-size: 1rem;
            margin-bottom: 6px;
        }
        .category-card .product-category {
            font-size: 0.7rem;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .category-card .product-price {
            font-weight: 700;
            color: var(--dark-red);
            font-size: 1.18rem;
            margin-bottom: 10px;
        }
        .category-card .star-rating {
            color: var(--gold);
            font-size: 0.85rem;
            margin-bottom: 12px;
        }
        .category-card .star-rating .star-empty { color: #ddd; }
        .category-card .star-rating .rating-text {
            color: #999;
            font-size: 0.75rem;
            margin-left: 5px;
        }
        .category-card .add-to-cart-btn {
            background: var(--dark-red);
            color: #fff;
            border: none;
            min-height: 42px;
            padding: 10px 16px;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            font-size: 0.7rem;
            transition: 0.3s;
            cursor: pointer;
            border-radius: 8px;
        }
        .category-card .add-to-cart-btn:hover {
            background: #7a0000;
            color: #fff;
            box-shadow: 0 8px 18px rgba(92,0,0,0.16);
        }
        .category-card .add-to-cart-btn.added {
            background: #28a745;
            color: #fff;
        }

        .category-section { transition: all 0.3s ease; }
        .no-results {
            display: none;
            text-align: center;
            padding: 60px 20px;
            color: #888;
        }
        .no-results i {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .no-results h4 { color: #333; margin-bottom: 10px; }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .section-title .text-gold { color: var(--gold); }
        .section-divider {
            width: 80px;
            height: 4px;
            background: var(--gold);
            margin: 12px auto 35px;
        }

        /* ---------- FOOTER ---------- */
        footer {
            background-color: #0f0f0f;
            color: #aaa;
            padding: 60px 0 25px;
        }
        footer h5 {
            color: #fff;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }
        footer a {
            color: #aaa;
            text-decoration: none;
            transition: 0.3s;
        }
        footer a:hover { color: var(--gold); }
        .footer-social i {
            font-size: 1.6rem;
            margin-right: 18px;
            color: #fff;
            transition: 0.3s;
        }
        .footer-social i:hover {
            color: var(--gold);
            transform: translateY(-4px);
        }

        /* ---------- WHATSAPP FLOAT ---------- */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25d366;
            color: #fff;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            text-align: center;
            font-size: 2.6rem;
            line-height: 62px;
            box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4);
            z-index: 999;
            transition: 0.3s;
            animation: pulse 2s infinite;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: #fff;
        }

        @keyframes pulse {
            0% { box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4); }
            50% { box-shadow: 0 4px 40px rgba(37, 211, 102, 0.7); }
            100% { box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4); }
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 992px) {
            .cart-dropdown { width: min(380px, calc(100vw - 32px)); }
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

        @media (max-width: 768px) {
            .collection-header { min-height: 290px; padding: 24px 0 20px; }
            .collection-header h1 { font-size: 2.5rem; }
            .section-title { font-size: 2rem; }
            .navbar .navbar-brand .brand-text { font-size: 1.2rem; }
            .navbar .navbar-brand img { max-height: 35px; }
            .category-card .card-img-top { height: 200px; }
            body { padding-top: 70px; }
            .search-container { padding: 0 15px; }
            .search-container .search-input {
                padding: 14px 15px 14px 50px;
                font-size: 0.9rem;
            }
            .collection-header .container {
                animation-duration: 0.65s;
            }
            .collection-header h1,
            .collection-header p,
            .collection-header .breadcrumb,
            .collection-header .search-container {
                animation-duration: 0.65s;
            }
            .category-section > h3.collection-reveal {
                opacity: 0;
                transform: translateX(-18px);
                transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .category-item.collection-reveal {
                opacity: 0;
                transform: translateY(24px) scale(0.985);
                transition:
                    opacity 0.55s ease,
                    transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
                transition-delay: calc(var(--collection-delay, 0) * 90ms);
            }
            .category-section > h3.collection-reveal.is-visible,
            .category-item.collection-reveal.is-visible {
                opacity: 1;
                transform: none;
            }
            @keyframes collectionMobileCardIn {
                from { opacity: 0; transform: translateY(22px) scale(0.985); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            .cart-dropdown {
                width: min(340px, calc(100vw - 32px));
                left: 50%;
                transform: translateX(-50%);
            }
            .cart-dropdown .cart-item { padding: 10px 15px; }
            .cart-dropdown .cart-item .item-info img { width: 35px; height: 35px; }
            .cart-dropdown .cart-item .item-info { gap: 8px; }
            .cart-dropdown .cart-item .item-actions { gap: 6px; margin-left: 6px; }
            .cart-dropdown .cart-item .item-actions .item-price {
                font-size: 0.8rem;
                min-width: 0;
            }
            .cart-dropdown .cart-item .item-actions .qty-btn {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
            .sidebar { margin-bottom: 20px; }
        }

        @media (max-width: 576px) {
            .collection-header { min-height: 275px; }
            .collection-header h1 { font-size: 2rem; }
            .collection-header p { font-size: 0.9rem; }
            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 2rem;
                line-height: 50px;
                bottom: 20px;
                right: 20px;
            }
            .cart-dropdown {
                width: min(340px, calc(100vw - 24px));
                left: 50%;
                transform: translateX(-50%);
                max-height: min(420px, calc(100vh - 90px));
            }
            .cart-dropdown .cart-item { padding: 8px 12px; }
            .cart-dropdown .cart-item .item-info img { width: 30px; height: 30px; }
            .cart-dropdown .cart-item .item-info .item-name { font-size: 0.75rem; }
            .cart-dropdown .cart-item .item-info { gap: 8px; }
            .cart-dropdown .cart-item .item-actions { gap: 6px; margin-left: 4px; }
            .cart-dropdown .cart-item .item-actions .item-price {
                font-size: 0.7rem;
                min-width: 0;
            }
            .cart-dropdown .cart-item .item-actions .qty-btn {
                width: 28px;
                height: 28px;
                font-size: 0.7rem;
            }
            .cart-dropdown .cart-footer .order-btn {
                font-size: 0.7rem;
                padding: 8px 15px;
            }
            .cart-dropdown .cart-header h6 { font-size: 0.9rem; }
            .cart-dropdown .cart-footer .total-amount { font-size: 1rem; }
        }

        @media (max-width: 400px) {
            .cart-dropdown {
                width: calc(100vw - 24px);
                left: 50%;
                transform: translateX(-50%);
            }
            .cart-dropdown .cart-item .item-actions .item-price {
                font-size: 0.65rem;
                min-width: 0;
            }
            .cart-dropdown .cart-item .item-actions .qty-btn {
                width: 24px;
                height: 24px;
                font-size: 0.6rem;
            }
            .cart-dropdown .cart-item .item-info .item-name { font-size: 0.7rem; }
        }

        @media (max-width: 768px) {
            .cart-dropdown {
                position: absolute;
                top: 12px;
                right: 12px;
                bottom: auto;
                left: 12px;
                width: auto;
                max-height: calc(100vh - 24px);
                transform: none;
                margin-top: 0;
                z-index: 1100;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .collection-header::before,
            .collection-header .container,
            .collection-header h1,
            .collection-header p,
            .collection-header .breadcrumb,
            .collection-header .search-container {
                animation: none !important;
            }
            .category-section > h3.collection-reveal,
            .category-item.collection-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================ -->
    <!-- NAVBAR WITH CART -->
    <!-- ============================================================ -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="logo.png" alt="DON STAN & CO." height="45" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span class="brand-text" style="display: none;">
                    <span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" id="navbarToggler">
                <span class="navbar-toggler-icon"></span>
                <span class="cart-badge-toggle" id="cartBadgeToggle">0</span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="collection.php"><i class="fas fa-tshirt"></i> Collection</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact"><i class="fas fa-phone"></i> Contact</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="cartToggle" style="position: relative;">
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
                                <div style="display: flex; justify-content: space-between; width: 100%; align-items: center; flex-wrap: wrap; gap: 8px;">
                                    <span class="total-label">Total:</span>
                                    <span class="total-amount" id="cartTotal">₦0.00</span>
                                </div>
                                <button class="order-btn" id="orderNowBtn" style="display: none;">
                                    <i class="fas fa-check-circle me-2"></i>Place Order
                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================================ -->
    <!-- COLLECTION PAGE HEADER -->
    <!-- ============================================================ -->
    <section class="collection-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Collection</li>
                </ol>
            </nav>
            <h1>Our <span class="text-gold">Collection</span></h1>
            <p>Discover premium fashion for every occasion</p>
            <div class="search-container">
                <i class="fas fa-search search-icon" id="searchIcon"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Search for Men, Women, Watches, Shoes, Jeans, Polo, Hair, Jewelry...">
                <span class="search-clear" id="clearSearch"><i class="fas fa-times-circle"></i></span>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- COLLECTION / CATEGORIES SECTION WITH SIDEBAR -->
    <!-- ============================================================ -->
    <section class="py-5" style="background-color: #f8f6f3;">
        <div class="container">
            <div class="row">
                <!-- ============================================================ -->
                <!-- SIDEBAR -->
                <!-- ============================================================ -->
                <div class="col-lg-3 mb-4">
                    <div class="sidebar">
                        <div class="sidebar-title"><i class="fas fa-list me-2"></i> Categories</div>
                        
                        <!-- MEN -->
                        <div class="category-group">
                            <div class="category-header" onclick="toggleCategory(this)">
                                <span><i class="fas fa-male me-2"></i> Men</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="sub-categories">
                                <a onclick="filterProducts('men', 't-shirts')"><i class="fas fa-tshirt"></i> T-Shirts</a>
                                <a onclick="filterProducts('men', 'polo')"><i class="fas fa-tshirt"></i> Polo Shirts</a>
                                <a onclick="filterProducts('men', 'formal-shirts')"><i class="fas fa-user-tie"></i> Formal Shirts</a>
                                <a onclick="filterProducts('men', 'suits')"><i class="fas fa-user-tie"></i> Suits & Blazers</a>
                                <a onclick="filterProducts('men', 'waistcoats')"><i class="fas fa-vest"></i> Waistcoats</a>
                                <a onclick="filterProducts('men', 'sweaters')"><i class="fas fa-socks"></i> Sweaters & Cardigans</a>
                                <a onclick="filterProducts('men', 'trousers')"><i class="fas fa-trousers"></i> Trousers & Chinos</a>
                                <a onclick="filterProducts('men', 'jeans')"><i class="fas fa-trousers"></i> Jeans</a>
                                <a onclick="filterProducts('men', 'sneakers')"><i class="fas fa-shoe-prints"></i> Sneakers</a>
                                <a onclick="filterProducts('men', 'formal-shoes')"><i class="fas fa-shoe-prints"></i> Formal Shoes</a>
                                <a onclick="filterProducts('men', 'sandals')"><i class="fas fa-shoe-prints"></i> Sandals & Slippers</a>
                                <a onclick="filterProducts('men', 'loafers')"><i class="fas fa-shoe-prints"></i> Leather Loafers</a>
                                <a onclick="filterProducts('men', 'jackets')"><i class="fas fa-coat"></i> Jackets & Bombers</a>
                                <a onclick="filterProducts('men', 'coats')"><i class="fas fa-coat"></i> Trench Coats</a>
                                <a onclick="filterProducts('men', 'bags')"><i class="fas fa-shopping-bag"></i> Messenger Bags</a>
                                <a onclick="filterProducts('men', 'backpacks')"><i class="fas fa-shopping-bag"></i> Backpacks</a>
                            </div>
                        </div>

                        <!-- WOMEN -->
                        <div class="category-group">
                            <div class="category-header" onclick="toggleCategory(this)">
                                <span><i class="fas fa-female me-2"></i> Women</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="sub-categories">
                                <a onclick="filterProducts('women', 'tops')"><i class="fas fa-tshirt"></i> T-Shirts & Tops</a>
                                <a onclick="filterProducts('women', 'polo-women')"><i class="fas fa-tshirt"></i> Polo Shirts</a>
                                <a onclick="filterProducts('women', 'blouses')"><i class="fas fa-tshirt"></i> Blouses & Shirts</a>
                                <a onclick="filterProducts('women', 'dresses')"><i class="fas fa-female"></i> Luxury Dresses</a>
                                <a onclick="filterProducts('women', 'evening-gowns')"><i class="fas fa-female"></i> Evening Gowns</a>
                                <a onclick="filterProducts('women', 'cocktail')"><i class="fas fa-female"></i> Cocktail Dresses</a>
                                <a onclick="filterProducts('women', 'maxi')"><i class="fas fa-female"></i> Maxi Dresses</a>
                                <a onclick="filterProducts('women', 'mini')"><i class="fas fa-female"></i> Mini Dresses</a>
                                <a onclick="filterProducts('women', 'skirts')"><i class="fas fa-female"></i> Skirts</a>
                                <a onclick="filterProducts('women', 'trousers-women')"><i class="fas fa-female"></i> Trousers & Pants</a>
                                <a onclick="filterProducts('women', 'jeans-women')"><i class="fas fa-trousers"></i> Jeans</a>
                                <a onclick="filterProducts('women', 'jumpsuits')"><i class="fas fa-female"></i> Jumpsuits & Rompers</a>
                                <a onclick="filterProducts('women', 'playsuits')"><i class="fas fa-female"></i> Playsuits</a>
                                <a onclick="filterProducts('women', 'heels')"><i class="fas fa-shoe-prints"></i> High Heels</a>
                                <a onclick="filterProducts('women', 'flats')"><i class="fas fa-shoe-prints"></i> Flats & Ballerinas</a>
                                <a onclick="filterProducts('women', 'sandals-women')"><i class="fas fa-shoe-prints"></i> Sandals & Slides</a>
                                <a onclick="filterProducts('women', 'sneakers-women')"><i class="fas fa-shoe-prints"></i> Sneakers</a>
                                <a onclick="filterProducts('women', 'boots')"><i class="fas fa-shoe-prints"></i> Boots</a>
                                <a onclick="filterProducts('women', 'stilettos')"><i class="fas fa-shoe-prints"></i> Stilettos</a>
                                <a onclick="filterProducts('women', 'wedges')"><i class="fas fa-shoe-prints"></i> Wedges</a>
                                <a onclick="filterProducts('women', 'handbags')"><i class="fas fa-bag-shopping"></i> Hand Bags</a>
                                <a onclick="filterProducts('women', 'shoulder-bags')"><i class="fas fa-bag-shopping"></i> Shoulder Bags</a>
                                <a onclick="filterProducts('women', 'wallets-women')"><i class="fas fa-bag-shopping"></i> Wallets</a>
                                <a onclick="filterProducts('women', 'necklaces')"><i class="fas fa-jewelry"></i> Necklaces & Chains</a>
                                <a onclick="filterProducts('women', 'earrings')"><i class="fas fa-jewelry"></i> Earrings</a>
                                <a onclick="filterProducts('women', 'bracelets')"><i class="fas fa-jewelry"></i> Bracelets & Bangles</a>
                                <a onclick="filterProducts('women', 'rings')"><i class="fas fa-jewelry"></i> Rings</a>
                                <a onclick="filterProducts('women', 'brooches')"><i class="fas fa-jewelry"></i> Brooches & Pins</a>
                                <a onclick="filterProducts('women', 'kente')"><i class="fas fa-scroll"></i> Wraps & Kente</a>
                                <a onclick="filterProducts('women', 'cardigans')"><i class="fas fa-coat"></i> Cardigans & Sweaters</a>
                                <a onclick="filterProducts('women', 'jackets-women')"><i class="fas fa-coat"></i> Jackets & Blazers</a>
                                <a onclick="filterProducts('women', 'hair')"><i class="fas fa-wind"></i> Hair (Wigs & Weaves)</a>
                                <a onclick="filterProducts('women', 'hair-wigs')"><i class="fas fa-wind"></i> Wigs</a>
                                <a onclick="filterProducts('women', 'hair-weaves')"><i class="fas fa-wind"></i> Weaves</a>
                                <a onclick="filterProducts('women', 'hair-bundles')"><i class="fas fa-wind"></i> Hair Bundles</a>
                                <a onclick="filterProducts('women', 'hair-closure')"><i class="fas fa-wind"></i> Closures & Frontals</a>
                            </div>
                        </div>

                        <!-- ACCESSORIES -->
                        <div class="category-group">
                            <div class="category-header" onclick="toggleCategory(this)">
                                <span><i class="fas fa-gem me-2"></i> Accessories</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="sub-categories">
                                <a onclick="filterProducts('accessories', 'watches')"><i class="fas fa-clock"></i> Watches</a>
                                <a onclick="filterProducts('accessories', 'sunglasses')"><i class="fas fa-glasses"></i> Sunglasses</a>
                                <a onclick="filterProducts('accessories', 'chains')"><i class="fas fa-jewelry"></i> Chains & Necklaces</a>
                                <a onclick="filterProducts('accessories', 'bracelets-acc')"><i class="fas fa-jewelry"></i> Bracelets</a>
                                <a onclick="filterProducts('accessories', 'rings-acc')"><i class="fas fa-jewelry"></i> Rings</a>
                                <a onclick="filterProducts('accessories', 'earrings-acc')"><i class="fas fa-jewelry"></i> Earrings</a>
                                <a onclick="filterProducts('accessories', 'anklets')"><i class="fas fa-jewelry"></i> Anklets</a>
                                <a onclick="filterProducts('accessories', 'pendants')"><i class="fas fa-jewelry"></i> Pendants</a>
                                <a onclick="filterProducts('accessories', 'hats')"><i class="fas fa-hat-cowboy"></i> Hats & Caps</a>
                                <a onclick="filterProducts('accessories', 'ties')"><i class="fas fa-tie"></i> Ties & Bowties</a>
                                <a onclick="filterProducts('accessories', 'belts')"><i class="fas fa-belt"></i> Belts</a>
                                <a onclick="filterProducts('accessories', 'scarves')"><i class="fas fa-scroll"></i> Scarves & Wraps</a>
                                <a onclick="filterProducts('accessories', 'sunglasses')"><i class="fas fa-glasses"></i> Eyewear</a>
                            </div>
                        </div>

                        <!-- Clear Filter -->
                        <div class="text-center mt-3">
                            <button onclick="clearFilter()" class="btn btn-outline-dark-red btn-sm" style="width: 80%;">
                                <i class="fas fa-undo me-2"></i> Show All
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================================ -->
                <!-- PRODUCT CARDS -->
                <!-- ============================================================ -->
                <div class="col-lg-9">
                    <div id="activeFilterDisplay" class="mb-3" style="display: none;">
                        <span class="badge bg-dark-red" style="background: var(--dark-red); padding: 8px 15px;">
                            <i class="fas fa-filter me-2"></i> Filtered by: <span id="filterLabel">All Products</span>
                            <button onclick="clearFilter()" class="btn btn-sm btn-outline-light ms-2" style="padding: 0 8px;">✕</button>
                        </span>
                    </div>

                    <div class="no-results" id="noResults">
                        <i class="fas fa-search"></i>
                        <h4>No items found</h4>
                        <p>We couldn't find any products matching your selection. Try a different category.</p>
                        <button onclick="clearFilter()" class="btn btn-dark-red mt-2">
                            <i class="fas fa-undo me-2"></i>View All Products
                        </button>
                    </div>

                    <!-- ============================================================ -->
                    <!-- MEN PRODUCTS -->
                    <!-- ============================================================ -->
                    <div class="category-section" id="menSection">
                        <h3 class="text-uppercase fw-bold mb-4" style="color: #0f0f0f; border-left: 5px solid var(--dark-red); padding-left: 18px;">
                            <i class="fas fa-male text-dark-red me-2"></i> Men
                        </h3>
                        <div class="row g-4" id="menRow">

                            <!-- 1. T-Shirt -->
                            <div class="col-md-4 category-item" data-category="men t-shirts">
                                <div class="category-card card" style="position: relative;">
                                    <span class="discount-tag">-20%</span>
                                    <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's T-Shirt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's T-Shirt</h5>
                                        <div class="product-category">T-Shirts</div>
                                        <div class="product-price">₦15,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's T-Shirt" data-price="15000" data-image="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Polo -->
                            <div class="col-md-4 category-item" data-category="men polo">
                                <div class="category-card card" style="position: relative;">
                                    <span class="discount-tag">-20%</span>
                                    <img src="https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Polo Shirt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Polo Shirt</h5>
                                        <div class="product-category">Polo Shirts</div>
                                        <div class="product-price">₦25,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Polo Shirt" data-price="25000" data-image="https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Formal Shirt -->
                            <div class="col-md-4 category-item" data-category="men formal-shirts">
                                <div class="category-card card" style="position: relative;">
                                    <span class="discount-tag">-20%</span>
                                    <img src="https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Formal Shirt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Formal Shirt</h5>
                                        <div class="product-category">Formal Shirts</div>
                                        <div class="product-price">₦22,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Formal Shirt" data-price="22000" data-image="https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Suit -->
                            <div class="col-md-4 category-item" data-category="men suits">
                                <div class="category-card card" style="position: relative;">
                                    <span class="discount-tag">-20%</span>
                                    <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Suit">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Suit</h5>
                                        <div class="product-category">Suits & Blazers</div>
                                        <div class="product-price">₦85,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Suit" data-price="85000" data-image="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Waistcoat -->
                            <div class="col-md-4 category-item" data-category="men waistcoats">
                                <div class="category-card card" style="position: relative;">
                                    <span class="discount-tag">-20%</span>
                                    <img src="https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Waistcoat">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Waistcoat</h5>
                                        <div class="product-category">Waistcoats</div>
                                        <div class="product-price">₦30,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Waistcoat" data-price="30000" data-image="https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 6. Sweater -->
                            <div class="col-md-4 category-item" data-category="men sweaters">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Sweater">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Sweater</h5>
                                        <div class="product-category">Sweaters</div>
                                        <div class="product-price">₦28,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Sweater" data-price="28000" data-image="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 7. Trousers -->
                            <div class="col-md-4 category-item" data-category="men trousers">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Trousers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Trousers</h5>
                                        <div class="product-category">Trousers</div>
                                        <div class="product-price">₦30,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Trousers" data-price="30000" data-image="https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 8. Jeans -->
                            <div class="col-md-4 category-item" data-category="men jeans">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Jeans">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Jeans</h5>
                                        <div class="product-category">Jeans</div>
                                        <div class="product-price">₦35,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Jeans" data-price="35000" data-image="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9. Sneakers -->
                            <div class="col-md-4 category-item" data-category="men sneakers">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Sneakers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Sneakers</h5>
                                        <div class="product-category">Sneakers</div>
                                        <div class="product-price">₦45,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Sneakers" data-price="45000" data-image="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9b. Running Sneakers -->
                            <div class="col-md-4 category-item" data-category="men sneakers running">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Running Sneakers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Running Sneakers</h5>
                                        <div class="product-category">Running Sneakers</div>
                                        <div class="product-price">₦48,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.6)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Running Sneakers" data-price="48000" data-image="https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9c. Court Sneakers -->
                            <div class="col-md-4 category-item" data-category="men sneakers court">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Court Sneakers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Court Sneakers</h5>
                                        <div class="product-category">Court Sneakers</div>
                                        <div class="product-price">₦52,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Court Sneakers" data-price="52000" data-image="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9d. Leather Sneakers -->
                            <div class="col-md-4 category-item" data-category="men sneakers leather">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Leather Sneakers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Leather Sneakers</h5>
                                        <div class="product-category">Leather Sneakers</div>
                                        <div class="product-price">₦58,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.7)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Leather Sneakers" data-price="58000" data-image="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 10. Formal Shoes -->
                            <div class="col-md-4 category-item" data-category="men formal-shoes">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Formal Shoes">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Formal Shoes</h5>
                                        <div class="product-category">Formal Shoes</div>
                                        <div class="product-price">₦50,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Formal Shoes" data-price="50000" data-image="https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 11. Sandals -->
                            <div class="col-md-4 category-item" data-category="men sandals">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1560361584-1b2f3b9b0c3f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Sandals">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Sandals</h5>
                                        <div class="product-category">Sandals</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Sandals" data-price="18000" data-image="https://images.unsplash.com/photo-1560361584-1b2f3b9b0c3f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 12. Loafers -->
                            <div class="col-md-4 category-item" data-category="men loafers">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Loafers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Loafers</h5>
                                        <div class="product-category">Loafers</div>
                                        <div class="product-price">₦38,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Loafers" data-price="38000" data-image="https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 13. Jacket -->
                            <div class="col-md-4 category-item" data-category="men jackets">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Jacket">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Jacket</h5>
                                        <div class="product-category">Jackets</div>
                                        <div class="product-price">₦55,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Jacket" data-price="55000" data-image="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 14. Coat -->
                            <div class="col-md-4 category-item" data-category="men coats">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Men's Coat">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Trench Coat</h5>
                                        <div class="product-category">Coats</div>
                                        <div class="product-price">₦65,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Trench Coat" data-price="65000" data-image="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 15. Messenger Bag -->
                            <div class="col-md-4 category-item" data-category="men bags">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Messenger Bag">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Messenger Bag</h5>
                                        <div class="product-category">Messenger Bags</div>
                                        <div class="product-price">₦32,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Messenger Bag" data-price="32000" data-image="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 16. Backpack -->
                            <div class="col-md-4 category-item" data-category="men backpacks">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Backpack">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Backpack</h5>
                                        <div class="product-category">Backpacks</div>
                                        <div class="product-price">₦28,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Backpack" data-price="28000" data-image="https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ============================================================ -->
                    <!-- WOMEN PRODUCTS -->
                    <!-- ============================================================ -->
                    <div class="category-section mt-5" id="womenSection">
                        <h3 class="text-uppercase fw-bold mb-4" style="color: #0f0f0f; border-left: 5px solid var(--gold); padding-left: 18px;">
                            <i class="fas fa-female text-gold me-2"></i> Women
                        </h3>
                        <div class="row g-4" id="womenRow">

                            <!-- 1. T-Shirt Women -->
                            <div class="col-md-4 category-item" data-category="women tops">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's T-Shirt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's T-Shirt</h5>
                                        <div class="product-category">T-Shirts & Tops</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's T-Shirt" data-price="18000" data-image="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Polo Women -->
                            <div class="col-md-4 category-item" data-category="women polo-women">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Polo">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Polo</h5>
                                        <div class="product-category">Polo Shirts</div>
                                        <div class="product-price">₦20,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Polo" data-price="20000" data-image="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Blouse -->
                            <div class="col-md-4 category-item" data-category="women blouses">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Blouse">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Blouse</h5>
                                        <div class="product-category">Blouses</div>
                                        <div class="product-price">₦25,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Blouse" data-price="25000" data-image="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Luxury Dress -->
                            <div class="col-md-4 category-item" data-category="women dresses">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Luxury Dress">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Luxury Dress</h5>
                                        <div class="product-category">Luxury Dresses</div>
                                        <div class="product-price">₦65,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Luxury Dress" data-price="65000" data-image="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Evening Gown -->
                            <div class="col-md-4 category-item" data-category="women evening-gowns">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Evening Gown">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Evening Gown</h5>
                                        <div class="product-category">Evening Gowns</div>
                                        <div class="product-price">₦85,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Evening Gown" data-price="85000" data-image="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 6. Cocktail Dress -->
                            <div class="col-md-4 category-item" data-category="women cocktail">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Cocktail Dress">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Cocktail Dress</h5>
                                        <div class="product-category">Cocktail Dresses</div>
                                        <div class="product-price">₦50,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Cocktail Dress" data-price="50000" data-image="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 7. Maxi Dress -->
                            <div class="col-md-4 category-item" data-category="women maxi">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Maxi Dress">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Maxi Dress</h5>
                                        <div class="product-category">Maxi Dresses</div>
                                        <div class="product-price">₦40,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Maxi Dress" data-price="40000" data-image="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 8. Mini Dress -->
                            <div class="col-md-4 category-item" data-category="women mini">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Mini Dress">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Mini Dress</h5>
                                        <div class="product-category">Mini Dresses</div>
                                        <div class="product-price">₦32,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Mini Dress" data-price="32000" data-image="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9. Skirt -->
                            <div class="col-md-4 category-item" data-category="women skirts">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Skirt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Skirt</h5>
                                        <div class="product-category">Skirts</div>
                                        <div class="product-price">₦22,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Skirt" data-price="22000" data-image="https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 10. Trousers Women -->
                            <div class="col-md-4 category-item" data-category="women trousers-women">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Trousers">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Trousers</h5>
                                        <div class="product-category">Trousers</div>
                                        <div class="product-price">₦28,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Trousers" data-price="28000" data-image="https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 11. Jeans Women -->
                            <div class="col-md-4 category-item" data-category="women jeans-women">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Jeans">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Jeans</h5>
                                        <div class="product-category">Jeans</div>
                                        <div class="product-price">₦30,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Jeans" data-price="30000" data-image="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 12. Jumpsuit -->
                            <div class="col-md-4 category-item" data-category="women jumpsuits">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Jumpsuit">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Jumpsuit</h5>
                                        <div class="product-category">Jumpsuits</div>
                                        <div class="product-price">₦40,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Jumpsuit" data-price="40000" data-image="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 13. Playsuit -->
                            <div class="col-md-4 category-item" data-category="women playsuits">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Playsuit">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Playsuit</h5>
                                        <div class="product-category">Playsuits</div>
                                        <div class="product-price">₦35,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Playsuit" data-price="35000" data-image="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 14. High Heels -->
                            <div class="col-md-4 category-item" data-category="women heels">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="High Heels">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">High Heels</h5>
                                        <div class="product-category">High Heels</div>
                                        <div class="product-price">₦45,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="High Heels" data-price="45000" data-image="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 15. Flats -->
                            <div class="col-md-4 category-item" data-category="women flats">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Flats">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Flats</h5>
                                        <div class="product-category">Flats</div>
                                        <div class="product-price">₦25,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Flats" data-price="25000" data-image="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 16. Boots Women -->
                            <div class="col-md-4 category-item" data-category="women boots">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Boots">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Boots</h5>
                                        <div class="product-category">Boots</div>
                                        <div class="product-price">₦55,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Boots" data-price="55000" data-image="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 17. Hand Bag -->
                            <div class="col-md-4 category-item" data-category="women handbags">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Hand Bag">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Hand Bag</h5>
                                        <div class="product-category">Hand Bags</div>
                                        <div class="product-price">₦45,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Hand Bag" data-price="45000" data-image="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 18. Shoulder Bag -->
                            <div class="col-md-4 category-item" data-category="women shoulder-bags">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Shoulder Bag">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Shoulder Bag</h5>
                                        <div class="product-category">Shoulder Bags</div>
                                        <div class="product-price">₦38,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Shoulder Bag" data-price="38000" data-image="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 19. Wallet Women -->
                            <div class="col-md-4 category-item" data-category="women wallets-women">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1627123424574-724758594e93?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Wallet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Wallet</h5>
                                        <div class="product-category">Wallets</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Wallet" data-price="18000" data-image="https://images.unsplash.com/photo-1627123424574-724758594e93?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 20. Necklace -->
                            <div class="col-md-4 category-item" data-category="women necklaces">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Necklace">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Necklace</h5>
                                        <div class="product-category">Necklaces</div>
                                        <div class="product-price">₦35,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Necklace" data-price="35000" data-image="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 21. Earrings Women -->
                            <div class="col-md-4 category-item" data-category="women earrings">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1635767798638-3e25273a8236?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Earrings">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Earrings</h5>
                                        <div class="product-category">Earrings</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Earrings" data-price="18000" data-image="https://images.unsplash.com/photo-1635767798638-3e25273a8236?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 22. Bracelet Women -->
                            <div class="col-md-4 category-item" data-category="women bracelets">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Bracelet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Bracelet</h5>
                                        <div class="product-category">Bracelets</div>
                                        <div class="product-price">₦22,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Bracelet" data-price="22000" data-image="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 23. Ring Women -->
                            <div class="col-md-4 category-item" data-category="women rings">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Ring">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Ring</h5>
                                        <div class="product-category">Rings</div>
                                        <div class="product-price">₦28,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Ring" data-price="28000" data-image="https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 24. Kente -->
                            <div class="col-md-4 category-item" data-category="women kente">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Kente Wrap">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Kente Wrap</h5>
                                        <div class="product-category">Wraps & Kente</div>
                                        <div class="product-price">₦48,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Kente Wrap" data-price="48000" data-image="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 25. Cardigan -->
                            <div class="col-md-4 category-item" data-category="women cardigans">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Cardigan">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Cardigan</h5>
                                        <div class="product-category">Cardigans</div>
                                        <div class="product-price">₦32,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Cardigan" data-price="32000" data-image="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 26. Jacket Women -->
                            <div class="col-md-4 category-item" data-category="women jackets-women">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Women's Jacket">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Women's Jacket</h5>
                                        <div class="product-category">Jackets</div>
                                        <div class="product-price">₦50,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Women's Jacket" data-price="50000" data-image="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 27. Wig -->
                            <div class="col-md-4 category-item" data-category="women hair hair-wigs">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Wig">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Luxury Wig</h5>
                                        <div class="product-category">Wigs</div>
                                        <div class="product-price">₦85,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Luxury Wig" data-price="85000" data-image="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 28. Weave -->
                            <div class="col-md-4 category-item" data-category="women hair hair-weaves">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Weave">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Premium Weave</h5>
                                        <div class="product-category">Weaves</div>
                                        <div class="product-price">₦65,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Premium Weave" data-price="65000" data-image="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 29. Hair Bundle -->
                            <div class="col-md-4 category-item" data-category="women hair hair-bundles">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Hair Bundle">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Hair Bundle</h5>
                                        <div class="product-category">Hair Bundles</div>
                                        <div class="product-price">₦45,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Hair Bundle" data-price="45000" data-image="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 30. Closure -->
                            <div class="col-md-4 category-item" data-category="women hair hair-closure">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Closure">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Closure & Frontal</h5>
                                        <div class="product-category">Closures & Frontals</div>
                                        <div class="product-price">₦35,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Closure & Frontal" data-price="35000" data-image="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ============================================================ -->
                    <!-- ACCESSORIES PRODUCTS -->
                    <!-- ============================================================ -->
                    <div class="category-section mt-5" id="accessoriesSection">
                        <h3 class="text-uppercase fw-bold mb-4" style="color: #0f0f0f; border-left: 5px solid var(--dark-red); padding-left: 18px;">
                            <i class="fas fa-gem text-dark-red me-2"></i> Accessories
                        </h3>
                        <div class="row g-4" id="accessoriesRow">

                            <!-- 1. Watch -->
                            <div class="col-md-4 category-item" data-category="accessories watches">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Watch">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Luxury Watch</h5>
                                        <div class="product-category">Watches</div>
                                        <div class="product-price">₦120,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Luxury Watch" data-price="120000" data-image="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Sunglasses -->
                            <div class="col-md-4 category-item" data-category="accessories sunglasses eyewear">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Sunglasses">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Designer Sunglasses</h5>
                                        <div class="product-category">Sunglasses</div>
                                        <div class="product-price">₦40,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Designer Sunglasses" data-price="40000" data-image="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2b. Round Sunglasses -->
                            <div class="col-md-4 category-item" data-category="accessories sunglasses eyewear">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Round Sunglasses">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Round Sunglasses</h5>
                                        <div class="product-category">Eyewear</div>
                                        <div class="product-price">₦35,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Round Sunglasses" data-price="35000" data-image="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2c. Aviator Sunglasses -->
                            <div class="col-md-4 category-item" data-category="accessories sunglasses eyewear">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Aviator Sunglasses">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Aviator Sunglasses</h5>
                                        <div class="product-category">Eyewear</div>
                                        <div class="product-price">₦38,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Aviator Sunglasses" data-price="38000" data-image="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2d. Polarized Sun Shades -->
                            <div class="col-md-4 category-item" data-category="accessories sunglasses eyewear">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Polarized Sun Shades">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Polarized Sun Shades</h5>
                                        <div class="product-category">Eyewear</div>
                                        <div class="product-price">₦42,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Polarized Sun Shades" data-price="42000" data-image="https://images.unsplash.com/photo-1577803645773-f96470509666?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Chain -->
                            <div class="col-md-4 category-item" data-category="accessories chains necklaces">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Chain">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Chain</h5>
                                        <div class="product-category">Chains & Necklaces</div>
                                        <div class="product-price">₦55,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Chain" data-price="55000" data-image="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3b. Silver Chain -->
                            <div class="col-md-4 category-item" data-category="accessories chains necklaces">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Silver Chain Necklace">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Silver Chain Necklace</h5>
                                        <div class="product-category">Necklaces</div>
                                        <div class="product-price">₦48,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Silver Chain Necklace" data-price="48000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3c. Pearl Pendant Necklace -->
                            <div class="col-md-4 category-item" data-category="accessories chains necklaces">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Pearl Pendant Necklace">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Pearl Pendant Necklace</h5>
                                        <div class="product-category">Necklaces</div>
                                        <div class="product-price">₦60,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.6)</span></div>
                                        <button class="add-to-cart-btn" data-name="Pearl Pendant Necklace" data-price="60000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 3d. Layered Gold Necklace -->
                            <div class="col-md-4 category-item" data-category="accessories chains necklaces">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Layered Gold Necklace">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Layered Gold Necklace</h5>
                                        <div class="product-category">Necklaces</div>
                                        <div class="product-price">₦65,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Layered Gold Necklace" data-price="65000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Bracelet Accessories -->
                            <div class="col-md-4 category-item" data-category="accessories bracelets-acc bracelet">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Bracelet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Bracelet</h5>
                                        <div class="product-category">Bracelets</div>
                                        <div class="product-price">₦25,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Bracelet" data-price="25000" data-image="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4b. Silver Cuff Bracelet -->
                            <div class="col-md-4 category-item" data-category="accessories bracelets-acc bracelet">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Silver Cuff Bracelet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Silver Cuff Bracelet</h5>
                                        <div class="product-category">Bracelets</div>
                                        <div class="product-price">₦28,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Silver Cuff Bracelet" data-price="28000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4c. Leather Wrap Bracelet -->
                            <div class="col-md-4 category-item" data-category="accessories bracelets-acc bracelet">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Leather Wrap Bracelet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Leather Wrap Bracelet</h5>
                                        <div class="product-category">Bracelets</div>
                                        <div class="product-price">₦24,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Leather Wrap Bracelet" data-price="24000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Ring Accessories -->
                            <div class="col-md-4 category-item" data-category="accessories rings-acc ring">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Ring">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Diamond Ring</h5>
                                        <div class="product-category">Rings</div>
                                        <div class="product-price">₦45,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Diamond Ring" data-price="45000" data-image="https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 5b. Gold Signet Ring -->
                            <div class="col-md-4 category-item" data-category="accessories rings-acc ring">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Gold Signet Ring">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Signet Ring</h5>
                                        <div class="product-category">Rings</div>
                                        <div class="product-price">₦38,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Signet Ring" data-price="38000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 5c. Silver Statement Ring -->
                            <div class="col-md-4 category-item" data-category="accessories rings-acc ring">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Silver Statement Ring">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Silver Statement Ring</h5>
                                        <div class="product-category">Rings</div>
                                        <div class="product-price">₦32,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Silver Statement Ring" data-price="32000" data-image="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 6. Anklet -->
                            <div class="col-md-4 category-item" data-category="accessories anklets">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Anklet">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Anklet</h5>
                                        <div class="product-category">Anklets</div>
                                        <div class="product-price">₦20,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Anklet" data-price="20000" data-image="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 7. Pendant -->
                            <div class="col-md-4 category-item" data-category="accessories pendants">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Pendant">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Pendant</h5>
                                        <div class="product-category">Pendants</div>
                                        <div class="product-price">₦30,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Pendant" data-price="30000" data-image="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 8. Earrings Accessories -->
                            <div class="col-md-4 category-item" data-category="accessories earrings-acc">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1635767798638-3e25273a8236?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Earrings">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gold Earrings</h5>
                                        <div class="product-category">Earrings</div>
                                        <div class="product-price">₦15,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Gold Earrings" data-price="15000" data-image="https://images.unsplash.com/photo-1635767798638-3e25273a8236?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9. Hat -->
                            <div class="col-md-4 category-item" data-category="accessories hats caps">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1593803090701-7c9d5e0464ff?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Hat">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Men's Hat</h5>
                                        <div class="product-category">Hats & Caps</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Men's Hat" data-price="18000" data-image="https://images.unsplash.com/photo-1593803090701-7c9d5e0464ff?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9b. Baseball Cap -->
                            <div class="col-md-4 category-item" data-category="accessories hats caps">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Baseball Cap">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Classic Baseball Cap</h5>
                                        <div class="product-category">Caps</div>
                                        <div class="product-price">₦16,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Classic Baseball Cap" data-price="16000" data-image="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9c. Fedora Hat -->
                            <div class="col-md-4 category-item" data-category="accessories hats caps">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Fedora Hat">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Luxury Fedora Hat</h5>
                                        <div class="product-category">Hats</div>
                                        <div class="product-price">₦24,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Luxury Fedora Hat" data-price="24000" data-image="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 9d. Knit Beanie -->
                            <div class="col-md-4 category-item" data-category="accessories hats caps">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Knit Beanie">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Knit Beanie</h5>
                                        <div class="product-category">Caps</div>
                                        <div class="product-price">₦14,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Knit Beanie" data-price="14000" data-image="https://images.unsplash.com/photo-1521369909024-2afc2965a2c8?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 10. Tie -->
                            <div class="col-md-4 category-item" data-category="accessories ties">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1589756823695-278bc923f962?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Tie">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Silk Tie</h5>
                                        <div class="product-category">Ties & Bowties</div>
                                        <div class="product-price">₦22,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Silk Tie" data-price="22000" data-image="https://images.unsplash.com/photo-1589756823695-278bc923f962?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 11. Belt -->
                            <div class="col-md-4 category-item" data-category="accessories belts belt">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Belt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Leather Belt</h5>
                                        <div class="product-category">Belts</div>
                                        <div class="product-price">₦15,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-empty"></i><span class="rating-text">(4.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Leather Belt" data-price="15000" data-image="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 11b. Formal Belt -->
                            <div class="col-md-4 category-item" data-category="accessories belts belt">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Formal Belt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Formal Belt</h5>
                                        <div class="product-category">Belts</div>
                                        <div class="product-price">₦18,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Formal Belt" data-price="18000" data-image="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 11c. Chain Belt -->
                            <div class="col-md-4 category-item" data-category="accessories belts belt">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Chain Belt">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Chain Belt</h5>
                                        <div class="product-category">Belts</div>
                                        <div class="product-price">₦22,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span class="rating-text">(5.0)</span></div>
                                        <button class="add-to-cart-btn" data-name="Chain Belt" data-price="22000" data-image="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 12. Scarf -->
                            <div class="col-md-4 category-item" data-category="accessories scarves">
                                <div class="category-card card">
                                    <img src="https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=600&h=400&fit=crop&q=80" class="card-img-top" alt="Scarf">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Silk Scarf</h5>
                                        <div class="product-category">Scarves</div>
                                        <div class="product-price">₦12,000</div>
                                        <div class="star-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span class="rating-text">(4.5)</span></div>
                                        <button class="add-to-cart-btn" data-name="Silk Scarf" data-price="12000" data-image="https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=100&h=100&fit=crop&q=80"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FOOTER -->
    <!-- ============================================================ -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="brand-logo"><span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.</h5>
                    <p class="small">Luxury Look. Affordable Price.<br>Dress Well. Feel Powerful.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled small">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="collection.php">Collection</a></li>
                        <li><a href="index.php#contact">Contact Us</a></li>
                        <li><a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">Order on WhatsApp</a></li>
                    </ul>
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
                    <p class="small mt-2">
                        <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="text-gold">
                            <i class="fas fa-qrcode me-1"></i> Scan to Chat on WhatsApp
                        </a>
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center small mb-0">&copy; 2026 DON STAN & CO. All rights reserved.</p>
        </div>
    </footer>

    <!-- ============================================================ -->
    <!-- WHATSAPP FLOATING BUTTON -->
    <!-- ============================================================ -->
    <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- ============================================================ -->
    <!-- JAVASCRIPT -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Webflow-style scroll reveals for collection headings and product cards
            const revealTargets = document.querySelectorAll('.category-section > h3, .category-item');
            revealTargets.forEach((element, index) => {
                element.classList.add('collection-reveal');
                if (element.classList.contains('category-item')) {
                    const sectionItems = Array.from(element.closest('.row').querySelectorAll('.category-item'));
                    const itemIndex = sectionItems.indexOf(element);
                    element.style.setProperty('--collection-delay', itemIndex % 3);
                }
            });

            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: window.innerWidth <= 768 ? 0.08 : 0.12,
                    rootMargin: window.innerWidth <= 768 ? '0px 0px -20px 0px' : '0px 0px -40px 0px'
                });

                revealTargets.forEach(target => revealObserver.observe(target));
            } else {
                revealTargets.forEach(target => target.classList.add('is-visible'));
            }

            // ============================================================
            // SIDEBAR CATEGORY TOGGLE
            // ============================================================
            window.toggleCategory = function(element) {
                element.classList.toggle('active');
                const subMenu = element.nextElementSibling;
                subMenu.classList.toggle('show');
            };

            // ============================================================
            // PRODUCT FILTERING
            // ============================================================
            let currentFilter = '';
            let currentFilterLabel = '';

            function normalizeText(value) {
                return (value || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
            }

            function itemMatchesFilter(item, category, subCategory) {
                const dataCategory = normalizeText(item.getAttribute('data-category') || '');
                const title = normalizeText(item.querySelector('.card-title')?.textContent || '');
                const productCategory = normalizeText(item.querySelector('.product-category')?.textContent || '');
                const normalizedCategory = normalizeText(category);
                const normalizedSubCategory = normalizeText(subCategory);

                if (!normalizedSubCategory) return true;

                const categoryMatches = dataCategory.startsWith(normalizedCategory) || dataCategory.includes(normalizedCategory);
                const subCategoryMatches = dataCategory.includes(normalizedSubCategory) ||
                    title.includes(normalizedSubCategory) ||
                    productCategory.includes(normalizedSubCategory);

                return categoryMatches && subCategoryMatches;
            }

            window.filterProducts = function(category, subCategory) {
                currentFilter = subCategory;
                const filterLink = Array.from(document.querySelectorAll('.sub-categories a')).find(el => {
                    const onclick = el.getAttribute('onclick') || '';
                    return onclick.includes(subCategory);
                });
                currentFilterLabel = filterLink ? filterLink.textContent.trim() : subCategory;
                
                const filterDisplay = document.getElementById('activeFilterDisplay');
                const filterLabel = document.getElementById('filterLabel');
                filterDisplay.style.display = 'block';
                filterLabel.textContent = currentFilterLabel;

                document.querySelectorAll('.sub-categories a').forEach(el => {
                    el.classList.remove('active-filter');
                });

                if (filterLink) {
                    filterLink.classList.add('active-filter');
                }

                const allItems = document.querySelectorAll('.category-item');
                let hasResults = false;

                allItems.forEach(item => {
                    const matches = itemMatchesFilter(item, category, subCategory);
                    item.style.display = matches ? 'block' : 'none';
                    if (matches) hasResults = true;
                });

                const sections = document.querySelectorAll('.category-section');
                sections.forEach(section => {
                    const hasVisible = Array.from(section.querySelectorAll('.category-item')).some(item => 
                        item.style.display !== 'none'
                    );
                    section.style.display = hasVisible ? 'block' : 'none';
                });

                const noResults = document.getElementById('noResults');
                noResults.style.display = hasResults ? 'none' : 'block';

                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.value = '';
                }
            };

            window.clearFilter = function() {
                currentFilter = '';
                currentFilterLabel = '';

                document.getElementById('activeFilterDisplay').style.display = 'none';

                document.querySelectorAll('.sub-categories a').forEach(el => {
                    el.classList.remove('active-filter');
                });

                document.querySelectorAll('.category-item').forEach(item => {
                    item.style.display = 'block';
                });

                document.querySelectorAll('.category-section').forEach(section => {
                    section.style.display = 'block';
                });

                document.getElementById('noResults').style.display = 'none';

                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.value = '';
                }
            };

            // ============================================================
            // SEARCH FUNCTIONALITY
            // ============================================================
            const searchInput = document.getElementById('searchInput');
            const clearSearch = document.getElementById('clearSearch');
            const searchIcon = document.getElementById('searchIcon');
            const noResults = document.getElementById('noResults');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase().trim();
                    let hasResults = false;

                    if (currentFilter) {
                        clearFilter();
                    }

                    if (query.length > 0) {
                        clearSearch.classList.add('visible');
                    } else {
                        clearSearch.classList.remove('visible');
                    }

                    searchIcon.style.color = query.length > 0 ? '#C9A84C' : '#C9A84C';

                    document.querySelectorAll('.category-item').forEach(item => {
                        const title = item.querySelector('.card-title')?.textContent.toLowerCase() || '';
                        const category = item.querySelector('.product-category')?.textContent.toLowerCase() || '';
                        const keywords = item.getAttribute('data-category')?.toLowerCase() || '';
                        
                        const matches = query === '' || 
                                       title.includes(query) || 
                                       category.includes(query) || 
                                       keywords.includes(query);

                        if (matches && query !== '') {
                            item.style.display = 'block';
                            hasResults = true;
                        } else if (query === '') {
                            item.style.display = 'block';
                            hasResults = true;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    document.querySelectorAll('.category-section').forEach(section => {
                        if (query === '') {
                            section.style.display = 'block';
                        } else {
                            const hasVisible = Array.from(section.querySelectorAll('.category-item')).some(item => 
                                item.style.display !== 'none'
                            );
                            section.style.display = hasVisible ? 'block' : 'none';
                            if (hasVisible) hasResults = true;
                        }
                    });

                    noResults.style.display = (query !== '' && !hasResults) ? 'block' : 'none';
                });

                if (clearSearch) {
                    clearSearch.addEventListener('click', function() {
                        searchInput.value = '';
                        searchIcon.style.color = '#C9A84C';
                        clearSearch.classList.remove('visible');
                        searchInput.dispatchEvent(new Event('input'));
                        searchInput.focus();
                    });
                }
            }
        });
    </script>

    <!-- ============================================================ -->
    <!-- CART JAVASCRIPT -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.category-card').forEach(card => {
                if (!card.querySelector('.discount-tag')) {
                    const badge = document.createElement('span');
                    badge.className = 'discount-tag';
                    badge.textContent = '-20%';
                    card.insertBefore(badge, card.firstChild);
                }
            });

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

            cartToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                cartDropdown.classList.toggle('show');
                updateBadges();
                renderCart();
            });

            closeCart.addEventListener('click', function(e) {
                e.stopPropagation();
                cartDropdown.classList.remove('show');
                updateBadges();
            });

            document.addEventListener('click', function(e) {
                if (isDeleting) {
                    isDeleting = false;
                    return;
                }
                if (!cartToggle.contains(e.target) && !cartDropdown.contains(e.target)) {
                    if (cartDropdown.classList.contains('show')) {
                        cartDropdown.classList.remove('show');
                        updateBadges();
                    }
                }
            });

            orderNowBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (cart.length === 0) {
                    alert('Your cart is empty. Please add items before placing an order.');
                    return;
                }
                cartDropdown.classList.remove('show');
                window.location.href = 'place-order.php';
            });

            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const name = this.getAttribute('data-name');
                    const price = parseInt(this.getAttribute('data-price'));
                    const image = this.getAttribute('data-image');

                    const existingItem = cart.find(item => item.name === name);
                    if (existingItem) {
                        existingItem.quantity += 1;
                    } else {
                        cart.push({ name, price, image, quantity: 1 });
                    }

                    localStorage.setItem('donstan_cart', JSON.stringify(cart));
                    updateBadges();
                    renderCart();
                    
                    this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
                    this.classList.add('added');
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Add to Cart';
                        this.classList.remove('added');
                    }, 1500);
                });
            });

            function renderCart() {
                if (cart.length === 0) {
                    cartItemsContainer.innerHTML = `
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your cart is empty</p>
                            <small>Browse our collection and add items</small>
                        </div>
                    `;
                    cartTotal.textContent = '₦0.00';
                    orderNowBtn.style.display = 'none';
                    updateBadges();
                    return;
                }

                let html = '';
                let total = 0;

                cart.forEach((item, index) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    
                    html += `
                        <div class="cart-item" id="cart-item-${index}">
                            <div class="item-info">
                                <img src="${item.image}" alt="${item.name}" onerror="this.style.display='none'">
                                <div class="item-details">
                                    <div class="item-name">${item.name}</div>
                                    <div class="item-qty">Qty: ${item.quantity}</div>
                                </div>
                            </div>
                            <div class="item-actions">
                                <span class="item-price">₦${itemTotal.toLocaleString()}</span>
                                <button class="qty-btn remove-item" onclick="removeItem(${index})" aria-label="Remove ${item.name} from cart"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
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
                if (cart.length === 0) {
                    orderNowBtn.style.display = 'none';
                    cartTotal.textContent = '₦0.00';
                }
                setTimeout(() => isDeleting = false, 300);
            };

            renderCart();
            updateBadges();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>