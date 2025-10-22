
<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eko Teknik - Solusi Profesional</title>
  
  <!-- Bootstrap 4.6 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <style>
    /* ===== VARIABLES & GENERAL STYLING ===== */
    :root {
      --primary: #FFC107;
      --secondary: #000000;
      --light: #FFFFFF;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #f8f9fa;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--light);
      color: var(--dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    html {
      scroll-behavior: smooth;
    }

    /* ===== ELEGANT LOADING SCREEN ===== */
    .loading-screen {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--secondary) 0%, #1a1a1a 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.8s ease, visibility 0.8s ease;
    }

    .loading-screen.hidden {
      opacity: 0;
      visibility: hidden;
    }

    .loading-content {
      text-align: center;
      color: var(--light);
    }

    .loading-logo {
      width: 120px;
      height: 120px;
      margin: 0 auto 2rem;
      border-radius: 20px;
      animation: pulse 2s infinite;
    }

    .loading-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 1rem;
      text-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
    }

    .loading-subtitle {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }

    .loading-spinner {
      width: 60px;
      height: 60px;
      border: 4px solid rgba(255, 193, 7, 0.3);
      border-top: 4px solid var(--primary);
      border-radius: 50%;
      margin: 0 auto;
      animation: spin 1s linear infinite;
    }

    .loading-progress {
      width: 200px;
      height: 4px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 2px;
      margin: 2rem auto 0;
      overflow: hidden;
    }

    .loading-progress-bar {
      height: 100%;
      background: var(--primary);
      width: 0%;
      border-radius: 2px;
      transition: width 0.3s ease;
      box-shadow: 0 0 10px var(--primary);
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 0 0 20px rgba(255, 193, 7, 0);
      }
      100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
      }
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* ===== NAVBAR STYLING ===== */
    .navbar {
      background-color: rgba(0, 0, 0, 0.95) !important;
      border-bottom: 3px solid var(--primary);
      transition: all 0.4s ease;
      padding: 0.8rem 0;
    }

    .navbar.scrolled {
      background-color: rgba(0, 0, 0, 0.98) !important;
      padding: 0.5rem 0;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: var(--primary) !important;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .navbar-brand img {
      height: 45px;
      margin-right: 12px;
      border-radius: 6px;
      transition: all 0.3s ease;
    }

    .navbar-brand:hover img {
      transform: rotate(5deg);
    }

    .nav-link {
      font-weight: 500;
      margin: 0 8px;
      color: var(--light) !important;
      transition: all 0.3s ease;
      position: relative;
      padding: 0.5rem 1rem !important;
    }

    .nav-link:hover {
      color: var(--primary) !important;
      transform: translateY(-2px);
    }

    .nav-link.active {
      color: var(--primary) !important;
      font-weight: 600;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 50%;
      background: var(--primary);
      transition: all 0.3s ease;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      width: 80%;
      left: 10%;
    }

    /* ===== HERO SECTION WITH VIDEO BACKGROUND ===== */
    .hero-section {
      background: none;
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    #heroVideo {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: 0;
    }

    .video-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.7) 100%);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
      padding: 2rem 0;
    }

    .hero-title {
      font-size: clamp(3rem, 6vw, 5rem);
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 1.5rem;
      text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.8);
      letter-spacing: 3px;
      line-height: 1.1;
    }

    .hero-subtitle {
      font-size: clamp(1.3rem, 3vw, 2rem);
      font-weight: 300;
      margin-bottom: 2rem;
      color: var(--light);
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
    }

    .hero-description {
      font-size: clamp(1rem, 2vw, 1.3rem);
      color: var(--light);
      max-width: 700px;
      margin: 0 auto 3rem;
      line-height: 1.7;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.8s ease-out;
    }

    /* ===== SMOOTH SCROLL EFFECTS ===== */
    .section-hidden {
      opacity: 0;
      transform: translateY(50px);
      transition: all 0.8s ease;
    }

    .section-visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* ===== AUTO-SCROLL INDICATOR ===== */
    .scroll-indicator {
      position: fixed;
      right: 30px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1000;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .scroll-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--gray);
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .scroll-dot.active {
      background: var(--primary);
      transform: scale(1.3);
      border-color: var(--light);
    }

    .scroll-dot:hover {
      background: var(--primary);
      transform: scale(1.2);
    }

    /* ===== SECTIONS STYLING ===== */
    section {
      padding: 5rem 0;
      position: relative;
    }

    .section-title {
      font-size: clamp(2rem, 4vw, 2.8rem);
      font-weight: 700;
      color: var(--secondary);
      margin-bottom: 3rem;
      position: relative;
      text-align: center;
    }

    .section-title::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 4px;
      background: var(--primary);
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      border-radius: 2px;
    }

    .section-dark {
      background: linear-gradient(135deg, var(--secondary) 0%, #1a1a1a 100%);
      color: var(--light);
    }

    .section-dark .section-title {
      color: var(--primary);
    }

    /* ===== ABOUT SECTION ===== */
    .about-section {
      background: linear-gradient(135deg, var(--light-gray) 0%, var(--light) 100%);
    }

    .about-img {
      border-radius: 20px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.15);
      width: 100%;
      height: 400px;
      object-fit: cover;
      transition: all 0.4s ease;
      border: none;
    }

    .about-img:hover {
      transform: scale(1.02);
      box-shadow: 0 25px 60px rgba(255, 193, 7, 0.2);
    }

    .about-content .lead {
      font-size: 1.2rem;
      color: var(--dark);
      margin-bottom: 2rem;
      line-height: 1.8;
    }

    .feature-list {
      list-style: none;
      padding: 0;
      margin: 2rem 0;
    }

    .feature-list li {
      padding: 15px 20px;
      margin: 12px 0;
      background: var(--light);
      border-radius: 12px;
      border-left: 5px solid var(--primary);
      transition: all 0.3s ease;
      font-weight: 500;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      display: flex;
      align-items: center;
    }

    .feature-list li:hover {
      transform: translateX(10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .feature-list li i {
      font-size: 1.2rem;
      margin-right: 15px;
      color: var(--primary);
      width: 25px;
      text-align: center;
    }

    /* ===== CHARTS SECTION ===== */
    .charts-section {
      background: linear-gradient(135deg, var(--light) 0%, var(--light-gray) 100%);
    }

    .chart-container {
    position: relative;
    height: 300px; /* Tinggi tetap untuk chart */
    background: var(--light);
    border-radius: 15px;
    padding: 2rem;
    margin: 1rem 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.chart-container:hover {
    border-color: var(--primary);
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(255, 193, 7, 0.2);
}

.chart-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--secondary);
    margin-bottom: 1.5rem;
    text-align: center;
    border-bottom: 2px solid var(--primary);
    padding-bottom: 0.5rem;
}

    /* ===== SERVICES SECTION ===== */
    .service-card {
      background: var(--light);
      border-radius: 15px;
      padding: 2.5rem 1.5rem;
      margin: 1rem 0;
      transition: all 0.4s ease;
      height: 100%;
      border: 2px solid transparent;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      text-align: center;
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 193, 7, 0.1), transparent);
      transition: left 0.5s ease;
    }

    .service-card:hover::before {
      left: 100%;
    }

    .service-card:hover {
      transform: translateY(-15px) scale(1.02);
      border-color: var(--primary);
      box-shadow: 0 20px 40px rgba(255, 193, 7, 0.3);
    }

    .service-card.active {
      transform: translateY(-10px);
      border-color: var(--primary);
      box-shadow: 0 15px 35px rgba(255, 193, 7, 0.4);
      background: linear-gradient(135deg, var(--light) 0%, #fff9e6 100%);
    }

    .service-icon {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
      transition: all 0.3s ease;
    }

    .service-card:hover .service-icon,
    .service-card.active .service-icon {
      transform: scale(1.1) rotate(5deg);
    }

    .service-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--secondary);
      margin-bottom: 1rem;
      line-height: 1.3;
    }

    .service-description {
      color: var(--gray);
      line-height: 1.7;
      font-size: 1rem;
    }

    /* ===== SERVICE GALLERY ===== */
    .service-gallery {
      display: none;
      margin-top: 2rem;
      padding: 2rem;
      background: var(--light-gray);
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .service-gallery.active {
      display: block;
      animation: fadeInUp 0.5s ease-out;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }

    .gallery-item {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
      position: relative;
      cursor: pointer;
    }

    .gallery-item:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .gallery-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: all 0.4s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.1);
    }

    .gallery-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(transparent, rgba(0,0,0,0.9));
      color: white;
      padding: 1.5rem;
      transform: translateY(100%);
      transition: all 0.4s ease;
      z-index: 2;
    }

    .gallery-item:hover .gallery-overlay {
      transform: translateY(0);
    }

    .gallery-overlay h5 {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .gallery-overlay p {
      font-size: 0.8rem;
      opacity: 0.9;
      margin: 0;
    }

    /* ===== VIDEO SECTION ===== */
    .video-section {
      background: linear-gradient(135deg, var(--secondary) 0%, #1a1a1a 100%);
    }

    .video-container {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
      margin-bottom: 2rem;
      transition: all 0.3s ease;
      background: var(--secondary);
    }

    .video-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 50px rgba(255, 193, 7, 0.3);
    }

    .video-item video {
      width: 100%;
      height: 300px;
      object-fit: cover;
      display: block;
    }

    .video-title {
      color: var(--primary);
      font-weight: 600;
      margin-top: 1rem;
      text-align: center;
      font-size: 1.1rem;
      padding: 0 1rem;
    }

    /* ===== LOCATION SECTION ===== */
    .location-section {
      background: linear-gradient(135deg, var(--light-gray) 0%, var(--light) 100%);
    }

    .map-container {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0,0,0,0.1);
      border: 3px solid var(--primary);
      transition: all 0.3s ease;
      height: 450px;
    }

    .map-container:hover {
      box-shadow: 0 20px 50px rgba(255, 193, 7, 0.2);
      transform: translateY(-5px);
    }

    .map-container iframe {
      display: block;
      width: 100%;
      height: 100%;
      border: none;
    }

    .location-info {
      background: var(--light);
      border-radius: 15px;
      padding: 2.5rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      border: 2px solid var(--light-gray);
      height: 100%;
    }

    .location-info h4 {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
      font-size: 1.5rem;
      border-bottom: 2px solid var(--primary);
      padding-bottom: 1rem;
    }

    .info-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 1.5rem;
      padding: 1rem;
      border-radius: 10px;
      transition: all 0.3s ease;
      border-left: 4px solid transparent;
    }

    .info-item:hover {
      background: var(--light-gray);
      transform: translateX(5px);
      border-left-color: var(--primary);
    }

    .info-icon {
      font-size: 1.4rem;
      color: var(--primary);
      margin-right: 1rem;
      width: 30px;
      text-align: center;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .info-content {
      flex: 1;
    }

    .info-content h6 {
      font-weight: 600;
      color: var(--secondary);
      margin-bottom: 0.5rem;
      font-size: 1rem;
    }

    .info-content p {
      color: var(--gray);
      margin: 0;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .whatsapp-btn {
      background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
      border: none;
      border-radius: 50px;
      padding: 1rem 2rem;
      font-weight: 600;
      font-size: 1.1rem;
      color: white;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
      display: block;
      width: 100%;
      text-align: center;
      text-decoration: none;
      margin-top: 1.5rem;
    }

    .whatsapp-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(37, 211, 102, 0.5);
      color: white;
      text-decoration: none;
    }

    .whatsapp-btn i {
      margin-right: 0.5rem;
    }

    /* ===== BUTTON STYLING ===== */
    .btn-warning {
      background: linear-gradient(135deg, var(--primary) 0%, #e0a800 100%);
      border: none;
      border-radius: 50px;
      padding: 1rem 2.5rem;
      font-weight: 600;
      font-size: 1.1rem;
      color: var(--secondary);
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
    }

    .btn-warning:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(255, 193, 7, 0.5);
      background: linear-gradient(135deg, #e0a800 0%, var(--primary) 100%);
      color: var(--secondary);
    }

    .btn-outline-warning {
      border: 2px solid var(--primary);
      border-radius: 50px;
      padding: 0.9rem 2.2rem;
      font-weight: 600;
      color: var(--primary);
      background: transparent;
      transition: all 0.3s ease;
    }

    .btn-outline-warning:hover {
      background: var(--primary);
      color: var(--secondary);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    }

    /* ===== FOOTER STYLING ===== */
    footer {
      background: linear-gradient(135deg, var(--secondary) 0%, #1a1a1a 100%);
      color: var(--light);
      border-top: 3px solid var(--primary);
      padding: 3rem 0 2rem;
    }

    footer p {
      margin: 0;
      font-size: 1rem;
    }

    footer .text-warning {
      font-weight: 600;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 768px) {
      section {
        padding: 4rem 0;
      }
      
      .navbar-brand {
        font-size: 1.5rem;
      }
      
      .navbar-brand img {
        height: 35px;
      }
      
      .hero-content {
        padding: 1rem 0;
      }
      
      .service-card {
        margin-bottom: 1.5rem;
        padding: 1.75rem 1rem;
      }
      
      .about-img {
        height: 300px;
        margin-bottom: 2rem;
      }
      
      .location-info {
        padding: 2rem 1.5rem;
        margin-top: 2rem;
      }
      
      .map-container {
        height: 350px;
      }
      
      .info-item {
        padding: 0.75rem;
      }
      
      .btn-warning,
      .btn-outline-warning {
        padding: 0.8rem 2rem;
        font-size: 1rem;
        margin: 0.25rem;
      }
      
      .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      }
      
      .scroll-indicator {
        right: 15px;
      }
      
      .loading-title {
        font-size: 2rem;
      }
      
      .loading-logo {
        width: 100px;
        height: 100px;
      }
    }

    @media (max-width: 576px) {
      section {
        padding: 3rem 0;
      }
      
      .section-title {
        margin-bottom: 2rem;
      }
      
      .hero-section {
        min-height: 80vh;
      }
      
      .feature-list li {
        padding: 1rem 1.25rem;
        margin: 0.75rem 0;
      }
      
      .gallery-item {
        margin-bottom: 1.5rem;
      }
      
      .gallery-item img {
        height: 180px;
      }
      
      .video-item video {
        height: 250px;
      }
      
      .map-container {
        height: 300px;
      }
      
      footer {
        padding: 2rem 0 1.5rem;
      }
      
      .gallery-grid {
        grid-template-columns: 1fr;
      }
      
      .scroll-indicator {
        display: none;
      }
      
      .loading-title {
        font-size: 1.8rem;
      }
      
      .loading-logo {
        width: 80px;
        height: 80px;
      }
    }
  </style>
</head>
<body data-spy="scroll" data-target="#navbar" data-offset="70">

<!-- ===== ELEGANT LOADING SCREEN ===== -->
<div class="loading-screen" id="loadingScreen">
  <div class="loading-content">
    <img src="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png" alt="Eko Teknik" class="loading-logo">
    <h1 class="loading-title">EKO TEKNIK</h1>
    <p class="loading-subtitle">Memuat Pengalaman Terbaik untuk Anda</p>
    <div class="loading-spinner"></div>
    <div class="loading-progress">
      <div class="loading-progress-bar" id="loadingProgress"></div>
    </div>
  </div>
</div>

<!-- ===== AUTO-SCROLL INDICATOR ===== -->
<div class="scroll-indicator">
  <div class="scroll-dot active" data-section="home"></div>
  <div class="scroll-dot" data-section="about"></div>
  <div class="scroll-dot" data-section="services"></div>
  <div class="scroll-dot" data-section="stats"></div>
  <div class="scroll-dot" data-section="videos"></div>
  <div class="scroll-dot" data-section="location"></div>
</div>

<!-- ===== NAVBAR ===== -->
<nav id="navbar" class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm py-2">
  <div class="container">
    <a class="navbar-brand" href="#home">
      <img src="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png" alt="Logo Eko Teknik">
      Eko Teknik
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="#stats">Statistik</a></li>
        <li class="nav-item"><a class="nav-link" href="#videos">Video</a></li>
        <li class="nav-item"><a class="nav-link" href="#location">Lokasi</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section id="home" class="hero-section">
  <video autoplay muted loop id="heroVideo">
    <source src="assets/image/898979-hd_1920_1080_25fps.mp4" type="video/mp4">
    Browser Anda tidak mendukung video background.
  </video>
  <div class="video-overlay"></div>
  <div class="container">
    <div class="hero-content text-white">
      <h1 class="hero-title">EKO TEKNIK</h1>
      <p class="hero-subtitle">Solusi Profesional untuk Kebutuhan Teknik dan Perumahan Anda</p>
      <p class="hero-description">Kami menyediakan layanan terbaik dalam bidang kost, servis elektronik, manufaktur, dan keamanan CCTV dengan kualitas terjamin dan harga terjangkau.</p>
      <div class="hero-buttons">
        <a href="#services" class="btn btn-warning btn-lg mr-3">Lihat Layanan</a>
        <a href="#location" class="btn btn-outline-warning btn-lg">Hubungi Kami</a>
      </div>
    </div>
  </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section id="about" class="about-section section-hidden">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Tentang Kami</h2>
    </div>
    <div class="row align-items-center">
      <div class="col-md-6 text-center mb-4 mb-md-0">
        <img src="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png" class="img-fluid about-img" alt="Tentang Kami">
      </div>
      <div class="col-md-6">
        <div class="about-content">
          <p class="lead">
            Kami adalah usaha rumahan yang berfokus pada kualitas, ketepatan, dan pelayanan profesional.
            Berawal dari semangat lokal, kini kami melayani pelanggan di berbagai bidang.
          </p>
          <ul class="feature-list">
            <li><i class="fas fa-home"></i> Penyedia kost yang nyaman dan aman</li>
            <li><i class="fas fa-tools"></i> Servis alat elektronik dengan teknisi berpengalaman</li>
            <li><i class="fas fa-industry"></i> Pembuatan manufaktur custom</li>
            <li><i class="fas fa-camera"></i> Pemasangan sistem keamanan CCTV</li>
          </ul>
          <div class="mt-4">
            <a href="#location" class="btn btn-warning">Hubungi Kami</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section id="services" class="py-5 section-dark section-hidden">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Layanan Kami</h2>
      <p class="text-light">Klik pada layanan untuk melihat galeri pekerjaan kami</p>
    </div>
    
    <!-- Service Cards -->
    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4">
        <div class="service-card" data-service="kost">
          <div class="service-icon">
            <i class="fas fa-home"></i>
          </div>
          <h4 class="service-title">Penyedia Kost</h4>
          <p class="service-description">Kamar kost nyaman dan aman dengan fasilitas modern dan harga bersahabat.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4">
        <div class="service-card" data-service="elektronik">
          <div class="service-icon">
            <i class="fas fa-tools"></i>
          </div>
          <h4 class="service-title">Servis Elektronik</h4>
          <p class="service-description">Perbaikan alat elektronik rumah tangga dengan teknisi ahli.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4">
        <div class="service-card" data-service="manufaktur">
          <div class="service-icon">
            <i class="fas fa-industry"></i>
          </div>
          <h4 class="service-title">Pembuatan Manufaktur</h4>
          <p class="service-description">Desain dan produksi manufaktur custom sesuai kebutuhan pelanggan.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4">
        <div class="service-card" data-service="cctv">
          <div class="service-icon">
            <i class="fas fa-camera"></i>
          </div>
          <h4 class="service-title">Pemasangan CCTV</h4>
          <p class="service-description">Solusi keamanan modern untuk rumah, toko, dan usaha Anda.</p>
        </div>
      </div>
    </div>
    
    <!-- Service Gallery -->
    <div class="service-gallery" id="serviceGallery">
      <h4 class="text-center mb-4 text-warning" id="galleryTitle">Galeri Layanan</h4>
      <div class="gallery-grid" id="galleryGrid">
        <!-- Gallery items will be inserted here by JavaScript -->
      </div>
    </div>
  </div>
</section>

<!-- ===== STATISTICS SECTION ===== -->
<section id="stats" class="charts-section section-hidden">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Statistik Perusahaan</h2>
      <p class="text-muted">Data real-time berdasarkan database kontak & layanan</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-5">
      <div class="col-md-3 col-6 mb-4">
        <div class="chart-container text-center">
          <div class="service-icon">
            <i class="fas fa-users"></i>
          </div>
          <h4 class="chart-title">Total Kontak</h4>
          <h2 class="text-warning" id="totalKontak">0</h2>
          <p class="text-muted">Pesan Masuk</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-4">
        <div class="chart-container text-center">
          <div class="service-icon">
            <i class="fas fa-home"></i>
          </div>
          <h4 class="chart-title">Layanan Kost</h4>
          <h2 class="text-warning" id="jumlahKost">0</h2>
          <p class="text-muted">Permintaan</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-4">
        <div class="chart-container text-center">
          <div class="service-icon">
            <i class="fas fa-tools"></i>
          </div>
          <h4 class="chart-title">Servis Elektronik</h4>
          <h2 class="text-warning" id="jumlahElektronik">0</h2>
          <p class="text-muted">Permintaan</p>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-4">
        <div class="chart-container text-center">
          <div class="service-icon">
            <i class="fas fa-camera"></i>
          </div>
          <h4 class="chart-title">Pemasangan CCTV</h4>
          <h2 class="text-warning" id="jumlahCCTV">0</h2>
          <p class="text-muted">Permintaan</p>
        </div>
      </div>
    </div>
    
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h4 class="chart-title">Pertumbuhan Pelanggan per Tahun</h4>
          <canvas id="growthChart"></canvas>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h4 class="chart-title">Distribusi Permintaan per Layanan</h4>
          <canvas id="distributionChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ===== VIDEO SECTION ===== -->
<section id="videos" class="video-section section-hidden">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-light">Video Demonstrasi</h2>
      <p class="text-light">Lihat video demonstrasi pekerjaan kami</p>
    </div>
    
    <div class="row">
      <div class="col-md-4">
        <div class="video-container">
          <video controls poster="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png">
            <source src="assets/image/HASIL.mp4" type="video/mp4">
            Browser Anda tidak mendukung video tag.
          </video>
          <div class="video-title">Hasil pengerjaan tangga lipat</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="video-container">
          <video controls poster="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png">
            <source src="assets/image/PRODUK.mp4" type="video/mp4">
            Browser Anda tidak mendukung video tag.
          </video>
          <div class="video-title">Hasil Pengerjaan</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="video-container">
          <video controls poster="assets/image/ChatGPT Image Oct 17, 2025, 11_40_59 AM.png">
            <source src="assets/image/auto door.mp4" type="video/mp4">
            Browser Anda tidak mendukung video tag.
          </video>
          <div class="video-title">Pintu Otomatis</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== LOCATION & CONTACT SECTION ===== -->
<section id="location" class="location-section section-hidden">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Lokasi & Kontak Kami</h2>
      <p class="text-muted lead">Kunjungi kami langsung atau hubungi via form berikut</p>
    </div>
    
    <div class="row">
      <div class="col-md-8 mb-4 mb-md-0">
        <div class="map-container">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.475583598563!2d110.7889652793842!3d-7.522990831357093!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a13f40d057123%3A0x85caf29a2120b768!2sEric%20Kost%20%26%20Photography!5e0!3m2!1sid!2sid!4v1760588445112!5m2!1sid!2sid" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
        
        <!-- Contact Form -->
        <div class="location-info mt-4">
          <h4 class="text-center mb-4">Kirim Pesan kepada Kami</h4>
          <form id="contactForm">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nama">Nama Lengkap *</label>
                  <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="telepon">Telepon/WhatsApp *</label>
                  <input type="tel" class="form-control" id="telepon" name="telepon" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" id="email" name="email">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="jenis_layanan">Jenis Layanan *</label>
                  <select class="form-control" id="jenis_layanan" name="jenis_layanan" required>
                    <option value="">Pilih Layanan</option>
                    <option value="kost">Penyedia Kost</option>
                    <option value="elektronik">Servis Elektronik</option>
                    <option value="manufaktur">Pembuatan Manufaktur</option>
                    <option value="cctv">Pemasangan CCTV</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="pesan">Pesan *</label>
              <textarea class="form-control" id="pesan" name="pesan" rows="4" required placeholder="Jelaskan kebutuhan Anda..."></textarea>
            </div>
            <button type="submit" class="btn btn-warning btn-block">
              <i class="fas fa-paper-plane"></i> Kirim Pesan
            </button>
            <div id="formMessage" class="mt-3"></div>
          </form>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="location-info">
          <h4>Informasi Kontak</h4>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-content">
              <h6>Alamat</h6>
              <p>
                Dusun Dukuhrejo, RT. 01/02<br>
                Desa Mranggen, Donohudan, Kec. Ngemplak<br>
                Kabupaten Boyolali, Jawa Tengah 57375<br>
                Indonesia
              </p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-phone"></i>
            </div>
            <div class="info-content">
              <h6>Telepon/WhatsApp</h6>
              <p>+62 813-1081-1004</p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="info-content">
              <h6>Email</h6>
              <p>ericphoto.solo@gmail.com</p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="info-content">
              <h6>Jam Operasional</h6>
              <p>
                Senin - Minggu: 08.00 - 17.00 WIB<br>
                Menerima konsultasi via WhatsApp 24 jam
              </p>
            </div>
          </div>
          
          <a href="https://wa.me/6281310811004?text=Halo%20Eko%20Teknik,%20saya%20ingin%20konsultasi%20tentang%20layanan%20Anda" 
             class="whatsapp-btn" 
             target="_blank">
            <i class="fab fa-whatsapp"></i>Hubungi via WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 text-center text-md-left">
        <p class="mb-0">© 2025 <span class="text-warning font-weight-bold">Eko Teknik</span> | Semua Hak Dilindungi</p>
      </div>
      <div class="col-md-6 text-center text-md-right">
        <p class="mb-0">Dibuat oleh <span class="text-warning">Fhedrico Opta Susilo</span></p>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap 4.6 JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // ===== ENHANCED JAVASCRIPT FUNCTIONALITIES =====

  $(document).ready(function() {
    // 1. LOADING SCREEN
    function initializeLoadingScreen() {
      const loadingScreen = $('#loadingScreen');
      const loadingProgress = $('#loadingProgress');
      let progress = 0;
      
      const progressInterval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress > 100) progress = 100;
        loadingProgress.css('width', progress + '%');
        
        if (progress === 100) {
          clearInterval(progressInterval);
          setTimeout(() => {
            loadingScreen.addClass('hidden');
            setTimeout(() => {
              loadingScreen.remove();
              const heroVideo = document.getElementById('heroVideo');
              if (heroVideo) {
                heroVideo.play().catch(e => {
                  console.log('Autoplay prevented, showing fallback');
                });
              }
              // Load statistics after page loads
              loadStatistics();
            }, 800);
          }, 500);
        }
      }, 200);
    }

    // 2. LOAD STATISTICS FROM DATABASE
    function loadStatistics() {
        $.ajax({
            url: 'grafik.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    // Update stats cards
                    $('#totalKontak').text(data.total_pelanggan);
                    $('#jumlahKost').text(data.stats.kost || 0);
                    $('#jumlahElektronik').text(data.stats.elektronik || 0);
                    $('#jumlahManufaktur').text(data.stats.manufaktur || 0);
                    $('#jumlahCCTV').text(data.stats.cctv || 0);
                    
                    // Initialize charts
                    initializeCharts(data);
                } else {
                    console.log('Error in response data');
                }
            },
            error: function(xhr, status, error) {
                console.log('Error loading statistics:', error);
                // Fallback data jika gagal load
                $('#totalKontak').text('24');
                $('#jumlahKost').text('7');
                $('#jumlahElektronik').text('6');
                $('#jumlahManufaktur').text('6');
                $('#jumlahCCTV').text('5');
            }
        });
    }
              
   // 3. INITIALIZE CHARTS WITH REAL DATA
function initializeCharts(data) {
    console.log('Chart data received:', data); // Untuk debugging
    
    // Growth Chart - Line Chart (Berdasarkan Tahun)
    var growthCtx = document.getElementById('growthChart');
    if (growthCtx) {
        growthCtx = growthCtx.getContext('2d');
        var growthChart = new Chart(growthCtx, {
            type: 'bar',
            data: {
                labels: data.growth.labels,
                datasets: [{
                    label: 'Jumlah Pelanggan',
                    data: data.growth.data,
                    borderColor: '#FFC107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#FFC107',
                    pointBorderColor: '#000',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Pertumbuhan Pelanggan per Tahun',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Pelanggan',
                            font: {
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                return value % 1 === 0 ? value : '';
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tahun',
                            font: {
                                weight: 'bold'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Distribution Chart - Doughnut Chart
    var distributionCtx = document.getElementById('distributionChart');
    if (distributionCtx) {
        distributionCtx = distributionCtx.getContext('2d');
        var distributionChart = new Chart(distributionCtx, {
            type: 'doughnut',
            data: {
                labels: data.distribution.labels,
                datasets: [{
                    data: data.distribution.data,
                    backgroundColor: data.distribution.colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Permintaan per Layanan',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }
}  
    // 4. CONTACT FORM HANDLING
    $('#contactForm').on('submit', function(e) {
      e.preventDefault();
      
      var formData = $(this).serialize();
      var submitBtn = $(this).find('button[type="submit"]');
      var originalText = submitBtn.html();
      
      submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengirim...');
      
      $.ajax({
        url: 'proses_form.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            $('#formMessage').html('<div class="alert alert-success">' + response.message + '</div>');
            $('#contactForm')[0].reset();
          } else {
            $('#formMessage').html('<div class="alert alert-danger">' + response.message + '</div>');
          }
        },
        error: function() {
          $('#formMessage').html('<div class="alert alert-danger">Terjadi kesalahan saat mengirim pesan.</div>');
        },
        complete: function() {
          submitBtn.prop('disabled', false).html(originalText);
        }
      });
    });

    // 5. NAVBAR SCROLL EFFECT
    $(window).scroll(function() {
      if ($(window).scrollTop() > 50) {
        $('.navbar').addClass('scrolled');
      } else {
        $('.navbar').removeClass('scrolled');
      }
      updateActiveStates();
      animateSectionsOnScroll();
    });

    // 6. SMOOTH SCROLLING
    $('a[href*="#"]').on('click', function(e) {
      e.preventDefault();
      var target = this.hash;
      var $target = $(target);
      $('html, body').animate({
        'scrollTop': $target.offset().top - 70
      }, 400, 'swing');
    });

    // 7. SERVICE CARDS INTERACTIVITY
    var serviceData = {
      kost: {
        title: "Penyedia Kost",
        items: [
          { img: "assets/image/kamar1.png", title: "Kamar Kost ", desc: "Kamar nyaman dengan fasilitas lengkap" },
          { img: "assets/image/kamar2.png", title: "Kamar Kost ", desc: "Kamar dengan fasilitas tambahan" },
          { img: "assets/image/kamar3.png", title: "Lokasi gang", desc: "Lokasi" }
        ]
      },
      elektronik: {
        title: "Servis Elektronik",
        items: [
          { img: "assets/image/ww.jpeg", title: "Perbaikan Running text", desc: "Servis dan perbaikan running text" },
          { img: "assets/image/MCB.jpeg", title: "Perbaikan Listrik", desc: "Servis kelistrikan" },
          { img: "assets/image/MODUL.jpeg", title: "Perbaikan modul", desc: "Servis modul pintu otomatis" }
        ]
      },
      manufaktur: {
        title: "Pembuatan Manufaktur",
        items: [
          { img: "assets/image/HANDRAIL.jpeg", title: "Pembatas", desc: "Pembuatan pembatas" },
          { img: "assets/image/manufaktur.jpeg", title: "Outlet", desc: "Pembuatan outlet custom" },
          { img: "assets/image/PAGER.jpeg", title: "Pagar", desc: "Pagar sesuai pesanan" }
        ]
      },
      cctv: {
        title: "Pemasangan CCTV",
        items: [
          { img: "assets/image/CCTV.jpg", title: "CCTV ", desc: "Pemasangan CCTV dan Servis" },
        ]
      }
    };

    $('.service-card').on('click', function() {
      var serviceType = $(this).data('service');
      $('.service-card').removeClass('active');
      $(this).addClass('active');
      showServiceGallery(serviceType);
    });

    function showServiceGallery(serviceType) {
      var service = serviceData[serviceType];
      if (service) {
        $('#galleryTitle').text('Galeri ' + service.title);
        $('#galleryGrid').empty();
        service.items.forEach(function(item) {
          var galleryItem = $('<div class="gallery-item">');
          galleryItem.html(`
            <img src="${item.img}" alt="${item.title}">
            <div class="gallery-overlay">
              <h5>${item.title}</h5>
              <p class="mb-0">${item.desc}</p>
            </div>
          `);
          $('#galleryGrid').append(galleryItem);
        });
        $('#serviceGallery').addClass('active');
        $('html, body').animate({
          scrollTop: $('#serviceGallery').offset().top - 70
        }, 400);
      }
    }

    // 8. SCROLL ANIMATIONS
    function animateSectionsOnScroll() {
      $('.section-hidden').each(function() {
        var elementTop = $(this).offset().top;
        var viewportBottom = $(window).scrollTop() + $(window).height();
        if (elementTop < viewportBottom - 100) {
          $(this).addClass('section-visible');
        }
      });
    }

    // 9. ACTIVE STATES MANAGEMENT
    function updateActiveStates() {
      var scrollPosition = $(window).scrollTop() + 100;
      $('section').each(function() {
        var sectionTop = $(this).offset().top;
        var sectionBottom = sectionTop + $(this).outerHeight();
        var sectionId = $(this).attr('id');
        if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
          $('.nav-link').removeClass('active');
          $('.nav-link[href="#' + sectionId + '"]').addClass('active');
          $('.scroll-dot').removeClass('active');
          $('.scroll-dot[data-section="' + sectionId + '"]').addClass('active');
        }
      });
    }

    // 10. SCROLL DOT CLICK
    $('.scroll-dot').on('click', function() {
      var section = $(this).data('section');
      $('html, body').animate({
        scrollTop: $('#' + section).offset().top - 70
      }, 400);
    });

    // Initialize everything
    initializeLoadingScreen();
    animateSectionsOnScroll();
    updateActiveStates();

    // Video fallback
    setTimeout(function() {
      var heroVideo = document.getElementById('heroVideo');
      if (heroVideo.readyState < 3) {
        $('.video-overlay').css('background', 
          'linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.7) 100%), url("assets/image/ww.jpeg") center/cover no-repeat fixed');
      }
    }, 3000);

    // Auto-refresh statistics every 10 seconds
setInterval(function() {
    loadStatistics();
    console.log('Statistics refreshed automatically');
}, 10000); // 10 detik

  });
</script>

</body>
</html>