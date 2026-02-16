<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Herody | Study Abroad Consultation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="https://gostudyin.com/wp-content/uploads/2025/12/si-icon.svg">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <style>
    :root {
      --primary: #1a4b8c;
      --primary-light: #2a6bc5;
      --secondary: #ff6b35;
      --secondary-light: #ff8e5e;
      --accent: #00a896;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
      --success: #28a745;
    }
    
    body {
      font-family: "Segoe UI", "Poppins", sans-serif;
      background-color: #f8f9fa;
      color: var(--dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Hero Section */
    .hero {
      padding: 80px 0 60px;
      background: linear-gradient(135deg, rgba(26, 75, 140, 0.85), rgba(42, 107, 197, 0.85)),
                  url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center;
      background-size: cover;
      color: white;
      text-align: left;
      position: relative;
      min-height: 70vh;
      transition: all 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .hero.form-active {
      min-height: 100vh;
      background: linear-gradient(135deg, rgba(26, 75, 140, 0.95), rgba(42, 107, 197, 0.95)),
                  url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-content {
      transition: all 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
      transform: translateX(0);
      opacity: 1;
    }

    .hero-content.slide-out {
      transform: translateX(-100%);
      opacity: 0;
    }

    .hero h1 {
      font-weight: 800;
      font-size: 3.2rem;
      animation: fadeInUp 1s ease-in-out;
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }
    .hero p {
      font-size: 1.2rem;
      animation: fadeInUp 1.2s ease-in-out;
      margin-bottom: 1.5rem;
    }
    .hero ul {
      margin-top: 15px;
      animation: fadeInUp 1.5s ease-in-out;
      padding-left: 0;
    }
    .hero ul li {
      margin-bottom: 0.8rem;
      font-size: 1.1rem;
    }
    .hero ul li i {
      color: var(--secondary);
      margin-right: 10px;
    }

    /* Start Button */
    .start-button {
      background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
      border: none;
      font-weight: 600;
      padding: 1rem 3rem;
      border-radius: 50px;
      transition: all 0.3s;
      font-size: 1.2rem;
      color: white;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
      animation: pulse 2s infinite;
    }

    .start-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(255, 107, 53, 0.6);
      background: linear-gradient(135deg, var(--secondary-light), var(--secondary));
      color: white;
    }

    @keyframes pulse {
      0% { box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4); }
      50% { box-shadow: 0 8px 25px rgba(255, 107, 53, 0.7); }
      100% { box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4); }
    }

    /* Form Container */
    .form-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0);
      opacity: 0;
      transition: all 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
      width: 90%;
      max-width: 600px;
      z-index: 10;
    }

    .form-container.active {
      transform: translate(-50%, -50%) scale(1);
      opacity: 1;
    }

    /* Form Card */
    .card-form {
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
      overflow: hidden;
    }

    .card-form-header {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      color: white;
      padding: 2rem;
      text-align: center;
      position: relative;
    }

    .card-form-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
      transform: translateX(-100%);
      transition: transform 0.6s;
    }

    .card-form:hover .card-form-header::before {
      transform: translateX(100%);
    }

    .card-form-header h4 {
      margin: 0;
      font-weight: 700;
      font-size: 1.5rem;
    }

    .step-indicator {
      display: flex;
      justify-content: center;
      margin-top: 1rem;
      gap: 0.5rem;
    }

    .step-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transition: all 0.3s;
    }

    .step-dot.active {
      background: var(--secondary);
      transform: scale(1.2);
    }

    .card-form-body {
      padding: 2.5rem;
    }

    .form-step {
      display: none;
      animation: fadeInRight 0.5s ease-in-out;
    }

    .form-step.active {
      display: block;
    }

    .form-label {
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 0.5rem;
      font-size: 1rem;
    }

    .form-control, .form-select {
      border-radius: 12px;
      padding: 1rem;
      border: 2px solid var(--light-gray);
      transition: all 0.3s;
      font-size: 1rem;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.25rem rgba(26, 75, 140, 0.15);
      transform: translateY(-2px);
    }

    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      border: none;
      font-weight: 600;
      padding: 1rem 2rem;
      border-radius: 12px;
      transition: all 0.3s;
      font-size: 1.1rem;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(26, 75, 140, 0.3);
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
    }

    .btn-secondary {
      background: var(--gray);
      border: none;
      font-weight: 600;
      padding: 1rem 2rem;
      border-radius: 12px;
      transition: all 0.3s;
      font-size: 1.1rem;
    }

    .btn-secondary:hover {
      background: var(--dark);
      transform: translateY(-2px);
    }

    /* Thank You Section */
    .thank-you {
      text-align: center;
      padding: 3rem 2rem;
      display: none;
    }

    .thank-you.active {
      display: block;
      animation: zoomIn 0.8s ease-in-out;
    }

    .thank-you-icon {
      font-size: 5rem;
      color: var(--success);
      margin-bottom: 2rem;
      animation: bounce 2s infinite;
    }

    .thank-you h2 {
      color: var(--success);
      font-weight: 700;
      margin-bottom: 1rem;
    }

    /* Animations */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes zoomIn {
      from { opacity: 0; transform: scale(0.5); }
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes bounce {
      0%, 20%, 53%, 80%, 100% { transform: translateY(0); }
      40%, 43% { transform: translateY(-30px); }
      70% { transform: translateY(-15px); }
      90% { transform: translateY(-4px); }
    }

    /* Celebration Animation */
    .celebration {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1000;
    }

    .confetti {
      position: absolute;
      width: 10px;
      height: 10px;
      background: var(--secondary);
      animation: confetti-fall 3s linear infinite;
    }

    @keyframes confetti-fall {
      0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
      100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }

    /* Partners Slideshow */
    .partners {
      padding: 3rem 0;
      background-color: white;
    }
    
    .partners h3 {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
    }
    
    .partners-slideshow {
      position: relative;
      width: 100%;
      margin: 0 auto;
      overflow: hidden;
    }
    
    .partners-track {
      display: flex;
      animation: scroll 10s linear infinite;
      gap: 60px;
      align-items: center;
      width: 200%;
    }
    
    .partners-track:hover {
      animation-play-state: paused;
    }
    
    .partner-logo {
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: all 0.4s ease;
      min-width: 200px;
      height: 120px;
    }
    
    .partner-logo:hover {
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0 8px 25px rgba(26, 75, 140, 0.2);
      background: white;
    }
    
    .partner-logo img {
      max-height: 80px;
      max-width: 180px;
      object-fit: contain;
      filter: grayscale(70%) opacity(0.8);
      transition: all 0.4s ease;
    }
    
    .partner-logo:hover img {
      filter: grayscale(0%) opacity(1);
      transform: scale(1.1);
    }
    
    @keyframes scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    
    /* Add gradient fade effects */
    .partners-slideshow::before,
    .partners-slideshow::after {
      content: '';
      position: absolute;
      top: 0;
      width: 100px;
      height: 100%;
      z-index: 2;
      pointer-events: none;
    }
    
    .partners-slideshow::before {
      left: 0;
      background: linear-gradient(to right, white, transparent);
    }
    
    .partners-slideshow::after {
      right: 0;
      background: linear-gradient(to left, white, transparent);
    }
    
    /* Mobile responsive adjustments */
    @media (max-width: 768px) {
      .partners-track {
        animation-duration: 25s;
        gap: 40px;
      }
      
      .partner-logo {
        min-width: 160px;
        height: 100px;
        padding: 15px;
      }
      
      .partner-logo img {
        max-height: 60px;
        max-width: 140px;
      }
    }
    
    @media (max-width: 576px) {
      .partners-track {
        animation-duration: 20s;
        gap: 30px;
      }
      
      .partner-logo {
        min-width: 140px;
        height: 80px;
        padding: 10px;
      }
      
      .partner-logo img {
        max-height: 50px;
        max-width: 120px;
      }
    }

    /* Stats */
    .stats {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      padding: 5rem 20px;
      color: white;
      text-align: center;
      position: relative;
      z-index: 2;
    }
    .stats h3 {
      font-weight: 700;
      margin-bottom: 3rem;
      font-size: 1.8rem;
    }
    .stats h2 {
      font-size: 2.8rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
    }
    .stats p {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    /* Testimonial */
    .testimonial {
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      padding: 4rem 3rem;
      text-align: center;
      border-radius: 15px;
      margin: 5rem 0;
      color: white;
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
      position: relative;
      overflow: hidden;
    }
    .testimonial::before {
      content: '"';
      position: absolute;
      top: -30px;
      left: 20px;
      font-size: 12rem;
      color: rgba(255,255,255,0.1);
      font-family: Georgia, serif;
    }
    .testimonial h4 {
      font-weight: 700;
      margin-bottom: 2rem;
      position: relative;
      z-index: 1;
    }
    .testimonial p {
      font-size: 1.2rem;
      line-height: 1.8;
      margin-bottom: 2rem;
      position: relative;
      z-index: 1;
      font-style: italic;
    }
    .testimonial strong {
      position: relative;
      z-index: 1;
    }

    /* Roadmap Section */
    .roadmap-section {
      padding: 60px 0;
      background-color: #f8f9fa;
    }
    
    .section-title {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 40px;
      text-align: center;
    }
    
    .roadmap-card {
      background: white;
      border-radius: 10px;
      padding: 25px;
      height: 100%;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: transform 0.3s;
      border-top: 4px solid var(--primary);
      margin-bottom: 20px;
    }
    
    .roadmap-card:hover {
      transform: translateY(-5px);
    }
    
    .roadmap-card i {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 15px;
    }
    
    .roadmap-card h5 {
      color: var(--primary);
      font-weight: 600;
      margin-bottom: 15px;
    }
    
    /* Carousel Fixes */
    .carousel {
      position: relative;
      padding: 0 60px;
    }
    
    .carousel-control-prev, .carousel-control-next {
      width: 50px;
      height: 50px;
      background-color: var(--primary);
      border-radius: 50%;
      top: 50%;
      transform: translateY(-50%);
      opacity: 0.9;
      position: absolute;
      z-index: 10;
      border: none;
    }
    
    .carousel-control-prev:hover, .carousel-control-next:hover {
      background-color: var(--primary-light);
      opacity: 1;
    }
    
    .carousel-control-prev {
      left: -50px;
    }
    
    .carousel-control-next {
      right: -50px;
    }
    
    .carousel-control-prev-icon, .carousel-control-next-icon {
      width: 20px;
      height: 20px;
    }
    
    .carousel-indicators {
      bottom: -50px;
      margin-bottom: 0;
    }
    
    .carousel-indicators button {
      background-color: var(--primary);
      width: 12px;
      height: 12px;
      border-radius: 50%;
      margin: 0 5px;
      border: none;
    }
    
    .carousel-indicators .active {
      background-color: var(--secondary);
    }

    /* Footer */
    footer {
      background: var(--dark);
      color: white;
      padding: 2rem 0;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .hero {
        text-align: center;
        padding: 50px 15px;
        min-height: auto;
      }
      .hero h1 {
        font-size: 2.2rem;
      }
      .hero p {
        font-size: 1rem;
      }
      .hero ul li {
        font-size: 1rem;
      }
      
      .form-container {
        width: 95%;
        max-width: none;
        padding: 0 10px;
      }
      
      .card-form {
        border-radius: 15px;
      }
      
      .card-form-header {
        padding: 1.5rem;
      }
      
      .card-form-header h4 {
        font-size: 1.2rem;
      }
      
      .card-form-body {
        padding: 2rem 1.5rem;
      }
      
      .form-control, .form-select {
        padding: 0.9rem;
        border-radius: 10px;
      }
      
      .btn-primary, .btn-secondary {
        padding: 0.9rem 1.5rem;
        font-size: 1rem;
        border-radius: 10px;
      }
      
      .start-button {
        padding: 1rem 2rem;
        font-size: 1.1rem;
      }
      
      .thank-you-icon {
        font-size: 4rem;
      }

      .stats {
        padding: 3rem 20px;
      }
      .stats h3 {
        font-size: 1.5rem;
      }
      .stats h2 {
        font-size: 2.2rem;
      }
      
      .testimonial {
        padding: 2.5rem 1.5rem;
        margin: 3rem 15px;
        border-radius: 20px;
      }
      .testimonial p {
        font-size: 1.1rem;
      }
      
      .roadmap-section {
        padding: 40px 15px;
      }
      
      .partners img {
        max-height: 50px;
        margin: 15px 20px;
      }
      
      .carousel {
        padding: 0;
        margin: 0 -15px;
      }
      
      .carousel-inner {
        padding: 0 15px;
      }
      
      .carousel-control-prev, .carousel-control-next {
        display: none;
      }
      
      .carousel-indicators {
        bottom: -40px;
      }
      
      .roadmap-card {
        margin-bottom: 25px;
        padding: 25px 20px;
        text-align: center;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      }
    }

    @media (max-width: 576px) {
      .hero {
        padding: 40px 10px;
      }
      .hero h1 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
      }
      
      .form-container {
        width: 98%;
        padding: 0 5px;
      }
      
      .card-form-header {
        padding: 1.2rem;
      }
      
      .card-form-body {
        padding: 1.5rem 1rem;
      }
      
      .start-button {
        padding: 0.9rem 1.8rem;
        font-size: 1rem;
      }
    }
     .consent-section {
      background: linear-gradient(135deg, rgba(26, 75, 140, 0.05), rgba(42, 107, 197, 0.05));
      border-radius: 12px;
      padding: 1.5rem;
      margin-top: 1.5rem;
      border: 1px solid rgba(26, 75, 140, 0.1);
    }
    
    .consent-header {
      font-size: 0.9rem;
      color: var(--dark);
      line-height: 1.6;
      margin-bottom: 1.25rem;
    }
    
    .consent-header a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }
    
    .consent-header a:hover {
      color: var(--primary-light);
      text-decoration: underline;
    }
    
    .consent-checkbox {
      display: flex;
      align-items: start;
      margin-bottom: 1rem;
      padding: 0.75rem;
      border-radius: 8px;
      transition: all 0.3s;
      cursor: pointer;
    }
    
    .consent-checkbox:hover {
      background: rgba(26, 75, 140, 0.05);
    }
    
    .consent-checkbox input[type="checkbox"] {
      width: 20px;
      height: 20px;
      min-width: 20px;
      margin-right: 0.75rem;
      margin-top: 0.15rem;
      cursor: pointer;
      accent-color: var(--primary);
    }
    
    .consent-checkbox label {
      font-size: 0.9rem;
      color: var(--dark);
      line-height: 1.5;
      cursor: pointer;
      margin: 0;
      user-select: none;
    }
    /* Add this to your existing CSS */
    #submitBtn:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }
    
    .consent-checkbox input[type="checkbox"]:required + label::after {
        content: " *";
        color: red;
    }
    
    /* Optional: Style for required consent message */
    .consent-required {
        color: #dc3545;
        font-size: 0.9rem;
        margin-top: 0.5rem;
        display: none;
    }
    
    .consent-required.show {
        display: block;
    }
    .hero-logo {
        height: 70px;   /* desktop default */
        width: auto;
    }
    
    /* Mobile view */
    @media (max-width: 576px) {
        .hero-logo {
            height: 45px;
        }
    }
 /* Destination Costs hover effect */
  .bg-white.rounded.shadow-sm {
    transition: all 0.3s ease;
    border-left: 4px solid var(--primary);
  }
  
  .bg-white.rounded.shadow-sm:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
  }
  
  .country-icon {
    opacity: 0.9;
  }
  
  @media (max-width: 768px) {
    .country-icon {
      font-size: 2rem !important;
      width: 45px !important;
    }
    
    .fw-bold.fs-5 {
      font-size: 1.1rem !important;
    }
    
    .bg-white.rounded.shadow-sm {
      padding: 20px 15px !important;
    }
  }
  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero container-fluid" id="heroSection">
  <div class="container">
    <div class="row align-items-center">
      <!-- Left Text -->
      <div class="col-lg-8 mx-auto hero-content" id="heroContent">
        <div class="text-center">
          <img src="{{asset('images/studyIn_logo.png')}}" alt="GoStudyIn Logo" class="mb-4 hero-logo">
          <h1>Simplify your study abroad journey</h1>
          <p class="mt-3">
               Join 1.3M+ students globally who’ve trusted our guidance. 
            Whether you're just starting to explore or already know your dream destination, our certified counsellors are here to help.
          </p>
          <p>Let us help you turn your ambitions into reality.</p>
          <ul class="list-unstyled d-inline-block text-start">
            <li><i class="fas fa-star"></i> Rated 4.9/5 by over 62,000 students</li>
            <li><i class="fas fa-graduation-cap"></i> 18+ years of experience helping students like you</li>
            <li><i class="fas fa-trophy"></i> Recognised by the 2021 PIEoneer Awards</li>
          </ul>
          <div class="mt-4">
            <button class="start-button" onclick="startForm()">
              <i class="fas fa-rocket me-2"></i>Start Your Journey
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Container -->
  <div class="form-container" id="formContainer">
    <div class="card card-form">
      <div class="card-form-header">
        <h4 id="formTitle">Personal Information</h4>
        <div class="step-indicator">
          <div class="step-dot active" id="step1"></div>
          <div class="step-dot" id="step2"></div>
          <div class="step-dot" id="step3"></div>
          <div class="step-dot" id="step4"></div>
        </div>
      </div>
      <div class="card-form-body">
        @php
            $teamSlug = $team->team_slug ?? 'default-team';
        @endphp
        
        <form id="multiStepForm" action="{{ url("/studyIn/submit") }}" method="POST">
            @csrf
          <!-- Step 1:  Personal Information -->
          <div class="form-step active" id="formStep1">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">First Name <span style="color:red">*</span></label>
                <input type="text" name="first_name" class="form-control" placeholder="Enter Your First Name" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Last Name <span style="color:red">*</span></label>
                <input type="text" name="last_name" class="form-control" placeholder="Enter Your Last Name" required>
              </div>
              <div class="col-12 mb-3">
                <label class="form-label">Email <span style="color:red">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="Enter Your Email" required>
              </div>
              <div class="col-12 mb-3">
                <label class="form-label">Mobile <span style="color:red">*</span></label>
                <div class="input-group">
                  <select name="country_code" class="form-select" style="max-width: 165px;">
                        <option value="+91" selected>🇮🇳 +91 (India)</option>
                        <option value="+93">🇦🇫 +93 (Afghanistan)</option>
                        <option value="+355">🇦🇱 +355 (Albania)</option>
                        <option value="+213">🇩🇿 +213 (Algeria)</option>
                        <option value="+376">🇦🇩 +376 (Andorra)</option>
                        <option value="+244">🇦🇴 +244 (Angola)</option>
                        <option value="+1-268">🇦🇬 +1-268 (Antigua & Barbuda)</option>
                        <option value="+54">🇦🇷 +54 (Argentina)</option>
                        <option value="+374">🇦🇲 +374 (Armenia)</option>
                        <option value="+61">🇦🇺 +61 (Australia)</option>
                        <option value="+43">🇦🇹 +43 (Austria)</option>
                        <option value="+994">🇦🇿 +994 (Azerbaijan)</option>
                        <option value="+1-242">🇧🇸 +1-242 (Bahamas)</option>
                        <option value="+973">🇧🇭 +973 (Bahrain)</option>
                        <option value="+880">🇧🇩 +880 (Bangladesh)</option>
                        <option value="+1-246">🇧🇧 +1-246 (Barbados)</option>
                        <option value="+375">🇧🇾 +375 (Belarus)</option>
                        <option value="+32">🇧🇪 +32 (Belgium)</option>
                        <option value="+501">🇧🇿 +501 (Belize)</option>
                        <option value="+229">🇧🇯 +229 (Benin)</option>
                        <option value="+975">🇧🇹 +975 (Bhutan)</option>
                        <option value="+591">🇧🇴 +591 (Bolivia)</option>
                        <option value="+387">🇧🇦 +387 (Bosnia & Herzegovina)</option>
                        <option value="+267">🇧🇼 +267 (Botswana)</option>
                        <option value="+55">🇧🇷 +55 (Brazil)</option>
                        <option value="+673">🇧🇳 +673 (Brunei)</option>
                        <option value="+359">🇧🇬 +359 (Bulgaria)</option>
                        <option value="+226">🇧🇫 +226 (Burkina Faso)</option>
                        <option value="+257">🇧🇮 +257 (Burundi)</option>
                        <option value="+855">🇰🇭 +855 (Cambodia)</option>
                        <option value="+237">🇨🇲 +237 (Cameroon)</option>
                        <option value="+1">🇨🇦 +1 (Canada)</option>
                        <option value="+238">🇨🇻 +238 (Cape Verde)</option>
                        <option value="+236">🇨🇫 +236 (Central African Rep.)</option>
                        <option value="+56">🇨🇱 +56 (Chile)</option>
                        <option value="+86">🇨🇳 +86 (China)</option>
                        <option value="+57">🇨🇴 +57 (Colombia)</option>
                        <option value="+269">🇰🇲 +269 (Comoros)</option>
                        <option value="+242">🇨🇬 +242 (Congo - Brazzaville)</option>
                        <option value="+243">🇨🇩 +243 (Congo - Kinshasa)</option>
                        <option value="+506">🇨🇷 +506 (Costa Rica)</option>
                        <option value="+225">🇨🇮 +225 (Côte d’Ivoire)</option>
                        <option value="+385">🇭🇷 +385 (Croatia)</option>
                        <option value="+53">🇨🇺 +53 (Cuba)</option>
                        <option value="+357">🇨🇾 +357 (Cyprus)</option>
                        <option value="+420">🇨🇿 +420 (Czechia)</option>
                        <option value="+45">🇩🇰 +45 (Denmark)</option>
                        <option value="+253">🇩🇯 +253 (Djibouti)</option>
                        <option value="+1-767">🇩🇲 +1-767 (Dominica)</option>
                        <option value="+1-809">🇩🇴 +1-809 (Dominican Republic)</option>
                        <option value="+593">🇪🇨 +593 (Ecuador)</option>
                        <option value="+20">🇪🇬 +20 (Egypt)</option>
                        <option value="+503">🇸🇻 +503 (El Salvador)</option>
                        <option value="+240">🇬🇶 +240 (Equatorial Guinea)</option>
                        <option value="+291">🇪🇷 +291 (Eritrea)</option>
                        <option value="+372">🇪🇪 +372 (Estonia)</option>
                        <option value="+251">🇪🇹 +251 (Ethiopia)</option>
                        <option value="+679">🇫🇯 +679 (Fiji)</option>
                        <option value="+358">🇫🇮 +358 (Finland)</option>
                        <option value="+33">🇫🇷 +33 (France)</option>
                        <option value="+241">🇬🇦 +241 (Gabon)</option>
                        <option value="+220">🇬🇲 +220 (Gambia)</option>
                        <option value="+995">🇬🇪 +995 (Georgia)</option>
                        <option value="+49">🇩🇪 +49 (Germany)</option>
                        <option value="+233">🇬🇭 +233 (Ghana)</option>
                        <option value="+30">🇬🇷 +30 (Greece)</option>
                        <option value="+1-473">🇬🇩 +1-473 (Grenada)</option>
                        <option value="+502">🇬🇹 +502 (Guatemala)</option>
                        <option value="+224">🇬🇳 +224 (Guinea)</option>
                        <option value="+245">🇬🇼 +245 (Guinea-Bissau)</option>
                        <option value="+592">🇬🇾 +592 (Guyana)</option>
                        <option value="+509">🇭🇹 +509 (Haiti)</option>
                        <option value="+504">🇭🇳 +504 (Honduras)</option>
                        <option value="+852">🇭🇰 +852 (Hong Kong)</option>
                        <option value="+36">🇭🇺 +36 (Hungary)</option>
                        <option value="+354">🇮🇸 +354 (Iceland)</option>
                        <option value="+62">🇮🇩 +62 (Indonesia)</option>
                        <option value="+98">🇮🇷 +98 (Iran)</option>
                        <option value="+964">🇮🇶 +964 (Iraq)</option>
                        <option value="+353">🇮🇪 +353 (Ireland)</option>
                        <option value="+972">🇮🇱 +972 (Israel)</option>
                        <option value="+39">🇮🇹 +39 (Italy)</option>
                        <option value="+1-876">🇯🇲 +1-876 (Jamaica)</option>
                        <option value="+81">🇯🇵 +81 (Japan)</option>
                        <option value="+962">🇯🇴 +962 (Jordan)</option>
                        <option value="+7">🇰🇿 +7 (Kazakhstan)</option>
                        <option value="+254">🇰🇪 +254 (Kenya)</option>
                        <option value="+686">🇰🇮 +686 (Kiribati)</option>
                        <option value="+965">🇰🇼 +965 (Kuwait)</option>
                        <option value="+996">🇰🇬 +996 (Kyrgyzstan)</option>
                        <option value="+856">🇱🇦 +856 (Laos)</option>
                        <option value="+371">🇱🇻 +371 (Latvia)</option>
                        <option value="+961">🇱🇧 +961 (Lebanon)</option>
                        <option value="+266">🇱🇸 +266 (Lesotho)</option>
                        <option value="+231">🇱🇷 +231 (Liberia)</option>
                        <option value="+218">🇱🇾 +218 (Libya)</option>
                        <option value="+423">🇱🇮 +423 (Liechtenstein)</option>
                        <option value="+370">🇱🇹 +370 (Lithuania)</option>
                        <option value="+352">🇱🇺 +352 (Luxembourg)</option>
                        <option value="+853">🇲🇴 +853 (Macau)</option>
                        <option value="+389">🇲🇰 +389 (North Macedonia)</option>
                        <option value="+261">🇲🇬 +261 (Madagascar)</option>
                        <option value="+265">🇲🇼 +265 (Malawi)</option>
                        <option value="+60">🇲🇾 +60 (Malaysia)</option>
                        <option value="+960">🇲🇻 +960 (Maldives)</option>
                        <option value="+223">🇲🇱 +223 (Mali)</option>
                        <option value="+356">🇲🇹 +356 (Malta)</option>
                        <option value="+692">🇲🇭 +692 (Marshall Islands)</option>
                        <option value="+222">🇲🇷 +222 (Mauritania)</option>
                        <option value="+230">🇲🇺 +230 (Mauritius)</option>
                        <option value="+52">🇲🇽 +52 (Mexico)</option>
                        <option value="+691">🇫🇲 +691 (Micronesia)</option>
                        <option value="+373">🇲🇩 +373 (Moldova)</option>
                        <option value="+377">🇲🇨 +377 (Monaco)</option>
                        <option value="+976">🇲🇳 +976 (Mongolia)</option>
                        <option value="+382">🇲🇪 +382 (Montenegro)</option>
                        <option value="+212">🇲🇦 +212 (Morocco)</option>
                        <option value="+258">🇲🇿 +258 (Mozambique)</option>
                        <option value="+95">🇲🇲 +95 (Myanmar)</option>
                        <option value="+264">🇳🇦 +264 (Namibia)</option>
                        <option value="+674">🇳🇷 +674 (Nauru)</option>
                        <option value="+977">🇳🇵 +977 (Nepal)</option>
                        <option value="+31">🇳🇱 +31 (Netherlands)</option>
                        <option value="+64">🇳🇿 +64 (New Zealand)</option>
                        <option value="+505">🇳🇮 +505 (Nicaragua)</option>
                        <option value="+227">🇳🇪 +227 (Niger)</option>
                        <option value="+234">🇳🇬 +234 (Nigeria)</option>
                        <option value="+47">🇳🇴 +47 (Norway)</option>
                        <option value="+968">🇴🇲 +968 (Oman)</option>
                        <option value="+92">🇵🇰 +92 (Pakistan)</option>
                        <option value="+680">🇵🇼 +680 (Palau)</option>
                        <option value="+507">🇵🇦 +507 (Panama)</option>
                        <option value="+675">🇵🇬 +675 (Papua New Guinea)</option>
                        <option value="+595">🇵🇾 +595 (Paraguay)</option>
                        <option value="+51">🇵🇪 +51 (Peru)</option>
                        <option value="+63">🇵🇭 +63 (Philippines)</option>
                        <option value="+48">🇵🇱 +48 (Poland)</option>
                        <option value="+351">🇵🇹 +351 (Portugal)</option>
                        <option value="+974">🇶🇦 +974 (Qatar)</option>
                        <option value="+40">🇷🇴 +40 (Romania)</option>
                        <option value="+7">🇷🇺 +7 (Russia)</option>
                        <option value="+250">🇷🇼 +250 (Rwanda)</option>
                        <option value="+1-869">🇰🇳 +1-869 (Saint Kitts & Nevis)</option>
                        <option value="+1-758">🇱🇨 +1-758 (Saint Lucia)</option>
                        <option value="+1-784">🇻🇨 +1-784 (Saint Vincent)</option>
                        <option value="+685">🇼🇸 +685 (Samoa)</option>
                        <option value="+378">🇸🇲 +378 (San Marino)</option>
                        <option value="+239">🇸🇹 +239 (São Tomé & Príncipe)</option>
                        <option value="+966">🇸🇦 +966 (Saudi Arabia)</option>
                        <option value="+221">🇸🇳 +221 (Senegal)</option>
                        <option value="+381">🇷🇸 +381 (Serbia)</option>
                        <option value="+248">🇸🇨 +248 (Seychelles)</option>
                        <option value="+232">🇸🇱 +232 (Sierra Leone)</option>
                        <option value="+65">🇸🇬 +65 (Singapore)</option>
                        <option value="+421">🇸🇰 +421 (Slovakia)</option>
                        <option value="+386">🇸🇮 +386 (Slovenia)</option>
                        <option value="+677">🇸🇧 +677 (Solomon Islands)</option>
                        <option value="+252">🇸🇴 +252 (Somalia)</option>
                        <option value="+27">🇿🇦 +27 (South Africa)</option>
                        <option value="+82">🇰🇷 +82 (South Korea)</option>
                        <option value="+34">🇪🇸 +34 (Spain)</option>
                        <option value="+94">🇱🇰 +94 (Sri Lanka)</option>
                        <option value="+249">🇸🇩 +249 (Sudan)</option>
                        <option value="+597">🇸🇷 +597 (Suriname)</option>
                        <option value="+268">🇸🇿 +268 (Eswatini)</option>
                        <option value="+46">🇸🇪 +46 (Sweden)</option>
                        <option value="+41">🇨🇭 +41 (Switzerland)</option>
                        <option value="+963">🇸🇾 +963 (Syria)</option>
                        <option value="+886">🇹🇼 +886 (Taiwan)</option>
                        <option value="+992">🇹🇯 +992 (Tajikistan)</option>
                        <option value="+255">🇹🇿 +255 (Tanzania)</option>
                        <option value="+66">🇹🇭 +66 (Thailand)</option>
                        <option value="+228">🇹🇬 +228 (Togo)</option>
                        <option value="+676">🇹🇴 +676 (Tonga)</option>
                        <option value="+1-868">🇹🇹 +1-868 (Trinidad & Tobago)</option>
                        <option value="+216">🇹🇳 +216 (Tunisia)</option>
                        <option value="+90">🇹🇷 +90 (Turkey)</option>
                        <option value="+993">🇹🇲 +993 (Turkmenistan)</option>
                        <option value="+688">🇹🇻 +688 (Tuvalu)</option>
                        <option value="+256">🇺🇬 +256 (Uganda)</option>
                        <option value="+380">🇺🇦 +380 (Ukraine)</option>
                        <option value="+971">🇦🇪 +971 (United Arab Emirates)</option>
                        <option value="+44">🇬🇧 +44 (United Kingdom)</option>
                        <option value="+1">🇺🇸 +1 (United States)</option>
                        <option value="+598">🇺🇾 +598 (Uruguay)</option>
                        <option value="+998">🇺🇿 +998 (Uzbekistan)</option>
                        <option value="+678">🇻🇺 +678 (Vanuatu)</option>
                        <option value="+58">🇻🇪 +58 (Venezuela)</option>
                        <option value="+84">🇻🇳 +84 (Vietnam)</option>
                        <option value="+967">🇾🇪 +967 (Yemen)</option>
                        <option value="+260">🇿🇲 +260 (Zambia)</option>
                        <option value="+263">🇿🇼 +263 (Zimbabwe)</option>
                    </select>
                  <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile Number" required>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nationality <span style="color:red">*</span></label>
                    <select name="NationalityString" class="form-control" required>
                      <option value="">Select your nationality</option>
                      <option value="India">India</option>
                      <option value="Afghanistan">Afghanistan</option>
                      <option value="Albania">Albania</option>
                      <option value="Algeria">Algeria</option>
                      <option value="American Samoa">American Samoa</option>
                      <option value="Andorra">Andorra</option>
                      <option value="Angola">Angola</option>
                      <option value="Anguilla">Anguilla</option>
                      <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                      <option value="Argentina">Argentina</option>
                      <option value="Armenia">Armenia</option>
                      <option value="Aruba">Aruba</option>
                      <option value="Australia">Australia</option>
                      <option value="Austria">Austria</option>
                      <option value="Azerbaijan">Azerbaijan</option>
                      <option value="The Bahamas">The Bahamas</option>
                      <option value="Bahrain">Bahrain</option>
                      <option value="Bangladesh">Bangladesh</option>
                      <option value="Barbados">Barbados</option>
                      <option value="Belarus">Belarus</option>
                      <option value="Belgium">Belgium</option>
                      <option value="Belize">Belize</option>
                      <option value="Benin">Benin</option>
                      <option value="Bermuda">Bermuda</option>
                      <option value="Bhutan">Bhutan</option>
                      <option value="Bolivia">Bolivia</option>
                      <option value="Bonaire">Bonaire</option>
                      <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                      <option value="Botswana">Botswana</option>
                      <option value="Brazil">Brazil</option>
                      <option value="British Indian Ocean">British Indian Ocean</option>
                      <option value="Brunei Darussalam">Brunei Darussalam</option>
                      <option value="Bulgaria">Bulgaria</option>
                      <option value="Burkina Faso">Burkina Faso</option>
                      <option value="Burundi">Burundi</option>
                      <option value="Cambodia">Cambodia</option>
                      <option value="Cameroon">Cameroon</option>
                      <option value="Canada">Canada</option>
                      <option value="Canary Islands">Canary Islands</option>
                      <option value="Cape Verde">Cape Verde</option>
                      <option value="Cayman Islands">Cayman Islands</option>
                      <option value="Central African Republic">Central African Republic</option>
                      <option value="Chad">Chad</option>
                      <option value="Channel Islands">Channel Islands</option>
                      <option value="Chile">Chile</option>
                      <option value="China">China</option>
                      <option value="Christmas Island">Christmas Island</option>
                      <option value="Cocos Island">Cocos Island</option>
                      <option value="Colombia">Colombia</option>
                      <option value="Comoros">Comoros</option>
                      <option value="Congo">Congo</option>
                      <option value="Cook Islands">Cook Islands</option>
                      <option value="Costa Rica">Costa Rica</option>
                      <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                      <option value="Croatia">Croatia</option>
                      <option value="Cuba">Cuba</option>
                      <option value="Curacao">Curacao</option>
                      <option value="Cyprus">Cyprus</option>
                      <option value="Czech Republic">Czech Republic</option>
                      <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                      <option value="Denmark">Denmark</option>
                      <option value="Djibouti">Djibouti</option>
                      <option value="Dominica">Dominica</option>
                      <option value="Dominican Republic">Dominican Republic</option>
                      <option value="East Timor">East Timor</option>
                      <option value="Ecuador">Ecuador</option>
                      <option value="Egypt">Egypt</option>
                      <option value="El Salvador">El Salvador</option>
                      <option value="Equatorial Guinea">Equatorial Guinea</option>
                      <option value="Eritrea">Eritrea</option>
                      <option value="Estonia">Estonia</option>
                      <option value="Eswatini">Eswatini</option>
                      <option value="Ethiopia">Ethiopia</option>
                      <option value="Falkland Islands">Falkland Islands</option>
                      <option value="Faroe Islands">Faroe Islands</option>
                      <option value="Fiji">Fiji</option>
                      <option value="Finland">Finland</option>
                      <option value="France">France</option>
                      <option value="French Guiana">French Guiana</option>
                      <option value="French Polynesia">French Polynesia</option>
                      <option value="Gabon">Gabon</option>
                      <option value="The Gambia">The Gambia</option>
                      <option value="Georgia">Georgia</option>
                      <option value="Germany">Germany</option>
                      <option value="Ghana">Ghana</option>
                      <option value="Gibraltar">Gibraltar</option>
                      <option value="Greece">Greece</option>
                      <option value="Greenland">Greenland</option>
                      <option value="Grenada">Grenada</option>
                      <option value="Guadeloupe">Guadeloupe</option>
                      <option value="Guam">Guam</option>
                      <option value="Guatemala">Guatemala</option>
                      <option value="Guernsey">Guernsey</option>
                      <option value="Guinea">Guinea</option>
                      <option value="Guinea-Bissau">Guinea-Bissau</option>
                      <option value="Guyana">Guyana</option>
                      <option value="Haiti">Haiti</option>
                      <option value="Honduras">Honduras</option>
                      <option value="Hong Kong">Hong Kong</option>
                      <option value="Hungary">Hungary</option>
                      <option value="Iceland">Iceland</option>
                      <option value="Indonesia">Indonesia</option>
                      <option value="Iran">Iran</option>
                      <option value="Iraq">Iraq</option>
                      <option value="Ireland">Ireland</option>
                      <option value="Isle of Man">Isle of Man</option>
                      <option value="Israel">Israel</option>
                      <option value="Italy">Italy</option>
                      <option value="Jamaica">Jamaica</option>
                      <option value="Japan">Japan</option>
                      <option value="Jersey">Jersey</option>
                      <option value="Jordan">Jordan</option>
                      <option value="Kazakhstan">Kazakhstan</option>
                      <option value="Kenya">Kenya</option>
                      <option value="Kiribati">Kiribati</option>
                      <option value="North Korea">North Korea</option>
                      <option value="South Korea">South Korea</option>
                      <option value="Kosovo">Kosovo</option>
                      <option value="Kuwait">Kuwait</option>
                      <option value="Kyrgyzstan">Kyrgyzstan</option>
                      <option value="Laos">Laos</option>
                      <option value="Latvia">Latvia</option>
                      <option value="Lebanon">Lebanon</option>
                      <option value="Lesotho">Lesotho</option>
                      <option value="Liberia">Liberia</option>
                      <option value="Libya">Libya</option>
                      <option value="Liechtenstein">Liechtenstein</option>
                      <option value="Lithuania">Lithuania</option>
                      <option value="Luxembourg">Luxembourg</option>
                      <option value="Macau">Macau</option>
                      <option value="Macedonia">Macedonia</option>
                      <option value="Madagascar">Madagascar</option>
                      <option value="Malawi">Malawi</option>
                      <option value="Malaysia">Malaysia</option>
                      <option value="Maldives">Maldives</option>
                      <option value="Mali">Mali</option>
                      <option value="Malta">Malta</option>
                      <option value="Marshall Islands">Marshall Islands</option>
                      <option value="Martinique">Martinique</option>
                      <option value="Mauritania">Mauritania</option>
                      <option value="Mauritius">Mauritius</option>
                      <option value="Mayotte">Mayotte</option>
                      <option value="Mexico">Mexico</option>
                      <option value="Micronesia">Micronesia</option>
                      <option value="Moldova">Moldova</option>
                      <option value="Monaco">Monaco</option>
                      <option value="Mongolia">Mongolia</option>
                      <option value="Montenegro">Montenegro</option>
                      <option value="Montserrat">Montserrat</option>
                      <option value="Morocco">Morocco</option>
                      <option value="Mozambique">Mozambique</option>
                      <option value="Myanmar">Myanmar</option>
                      <option value="Namibia">Namibia</option>
                      <option value="Nauru">Nauru</option>
                      <option value="Nepal">Nepal</option>
                      <option value="Netherlands">Netherlands</option>
                      <option value="New Caledonia">New Caledonia</option>
                      <option value="New Zealand">New Zealand</option>
                      <option value="Nicaragua">Nicaragua</option>
                      <option value="Niger">Niger</option>
                      <option value="Nigeria">Nigeria</option>
                      <option value="Niue">Niue</option>
                      <option value="Norfolk Island">Norfolk Island</option>
                      <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                      <option value="Norway">Norway</option>
                      <option value="Oman">Oman</option>
                      <option value="Pakistan">Pakistan</option>
                      <option value="Palau">Palau</option>
                      <option value="Palestine">Palestine</option>
                      <option value="Panama">Panama</option>
                      <option value="Papua New Guinea">Papua New Guinea</option>
                      <option value="Paraguay">Paraguay</option>
                      <option value="Peru">Peru</option>
                      <option value="Philippines">Philippines</option>
                      <option value="Pitcairn Islands">Pitcairn Islands</option>
                      <option value="Poland">Poland</option>
                      <option value="Portugal">Portugal</option>
                      <option value="Puerto Rico">Puerto Rico</option>
                      <option value="Qatar">Qatar</option>
                      <option value="Reunion">Reunion</option>
                      <option value="Romania">Romania</option>
                      <option value="Russian Federation">Russian Federation</option>
                      <option value="Rwanda">Rwanda</option>
                      <option value="Saint Barthelemy">Saint Barthelemy</option>
                      <option value="Saint Helena">Saint Helena</option>
                      <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                      <option value="Saint Lucia">Saint Lucia</option>
                      <option value="Saint Martin">Saint Martin</option>
                      <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                      <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                      <option value="Samoa">Samoa</option>
                      <option value="San Marino">San Marino</option>
                      <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                      <option value="Saudi Arabia">Saudi Arabia</option>
                      <option value="Senegal">Senegal</option>
                      <option value="Serbia">Serbia</option>
                      <option value="Seychelles">Seychelles</option>
                      <option value="Sierra Leone">Sierra Leone</option>
                      <option value="Singapore">Singapore</option>
                      <option value="Slovakia">Slovakia</option>
                      <option value="Slovenia">Slovenia</option>
                      <option value="Solomon Islands">Solomon Islands</option>
                      <option value="Somalia">Somalia</option>
                      <option value="South Africa">South Africa</option>
                      <option value="South Sudan">South Sudan</option>
                      <option value="Spain">Spain</option>
                      <option value="Sri Lanka">Sri Lanka</option>
                      <option value="Sudan">Sudan</option>
                      <option value="Suriname">Suriname</option>
                      <option value="Swaziland">Swaziland</option>
                      <option value="Sweden">Sweden</option>
                      <option value="Switzerland">Switzerland</option>
                      <option value="Syria">Syria</option>
                      <option value="Taiwan">Taiwan</option>
                      <option value="Tajikistan">Tajikistan</option>
                      <option value="Tanzania">Tanzania</option>
                      <option value="Thailand">Thailand</option>
                      <option value="Timor-Leste">Timor-Leste</option>
                      <option value="Togo">Togo</option>
                      <option value="Tokelau">Tokelau</option>
                      <option value="Tonga">Tonga</option>
                      <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                      <option value="Tunisia">Tunisia</option>
                      <option value="Turkey">Turkey</option>
                      <option value="Turkmenistan">Turkmenistan</option>
                      <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                      <option value="Tuvalu">Tuvalu</option>
                      <option value="Uganda">Uganda</option>
                      <option value="Ukraine">Ukraine</option>
                      <option value="United Arab Emirates">United Arab Emirates</option>
                      <option value="United Kingdom">United Kingdom</option>
                      <option value="United States">United States</option>
                      <option value="Uruguay">Uruguay</option>
                      <option value="Uzbekistan">Uzbekistan</option>
                      <option value="Vanuatu">Vanuatu</option>
                      <option value="Vatican City">Vatican City</option>
                      <option value="Venezuela">Venezuela</option>
                      <option value="Vietnam">Vietnam</option>
                      <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                      <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                      <option value="Wallis and Futuna">Wallis and Futuna</option>
                      <option value="Western Sahara">Western Sahara</option>
                      <option value="Yemen">Yemen</option>
                      <option value="Zambia">Zambia</option>
                      <option value="Zimbabwe">Zimbabwe</option>
                    </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">City <span style="color:red">*</span></label>
                    <select name="city" class="form-control" >
                      <option value="">Select City</option>
                      <option value="">None</option>
                      <option value="4">New Delhi Connaught Place</option>
                      <option value="5">Bengaluru - MG Road</option>
                      <option value="9">Chennai</option>
                      <option value="17">Mumbai - Bandra</option>
                      <option value="128012">Pune</option>
                      <option value="128016">Coimbatore</option>
                      <option value="128040">Jaipur</option>
                      <option value="128044">Ahmedabad</option>
                      <option value="128050">Lucknow</option>
                      <option value="128052">Hyderabad</option>
                      <option value="128059">Kolkata</option>
                      <option value="128060">Kochi</option>
                      <option value="128062">Chandigarh</option>
                      <option value="128084">Gurugram</option>
                      <option value="128085">Thane</option>
                      <option value="128089">Nagpur</option>
                      <option value="128091">Indore</option>
                      <option value="128093">Vijayawada</option>
                      <option value="128097">New Delhi Nehru Place</option>
                      <option value="128103">Luthiana</option>
                      <option value="128105">Mumbai - Andheri</option>
                      <option value="128106">Mysore</option>
                      <option value="128107">Vadodara</option>
                      <option value="128116">Calicut (Kozhikode)</option>
                      <option value="128122">Bengaluru - J.P. Nagar</option>
                      <option value="128123">Amritsar</option>
                      <option value="128124">Noida</option>
                      <option value="128125">New Delhi Rajouri Garden</option>
                      <option value="128126">Bhubaneswar</option>
                    </select>
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-primary">
               <a href="{{ url('studyIn')}}" style="color:white; text-decoration:none;">Cancel</a> 
              </button>
              <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                Next <i class="fas fa-arrow-right ms-2"></i>
              </button>
            </div>
          </div>

          <!-- Step 2: Study Preferences  -->
          <div class="form-step" id="formStep2">
            <div class="row">
             <div class="col-md-6 mb-3">
                <label class="form-label">Preferred Intake <span style="color:red">*</span></label>
                    <select name="YearOfStudy" class="form-control" required>
                        <option value="">Select the Year</option>
                        <option value="Oct/Nov/Dec 2025">Oct/Nov/Dec 2025</option>
                        <option value="Jan/Feb/Mar 2026">Jan/Feb/Mar 2026</option>
                        <option value="Apr/May/Jun 2026">Apr/May/Jun 2026</option>
                        <option value="Jul/Aug/Sep 2026">Jul/Aug/Sep 2026</option>
                        <option value="Oct/Nov/Dec 2026">Oct/Nov/Dec 2026</option>
                        <option value="Jan/Feb/Mar 2027">Jan/Feb/Mar 2027</option>
                        <option value="Apr/May/Jun 2027">Apr/May/Jun 2027</option>
                        <option value="Jul/Aug/Sep 2027">Jul/Aug/Sep 2027</option>
                        <option value="Oct/Nov/Dec 2027">Oct/Nov/Dec 2027</option>
                        <option value="Jan/Feb/Mar 2028">Jan/Feb/Mar 2028</option>
                        <option value="Apr/May/Jun 2028">Apr/May/Jun 2028</option>
                        <option value="Jul/Aug/Sep 2028">Jul/Aug/Sep 2028</option>
                        <option value="Oct/Nov/Dec 2028">Oct/Nov/Dec 2028</option>
                        <option value="Jan/Feb/Mar 2029">Jan/Feb/Mar 2029</option>
                        <option value="Apr/May/Jun 2029">Apr/May/Jun 2029</option>
                    </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Preferred Course <span style="color:red">*</span></label>
                    <select name="studyType" class="form-control" required>
                        <option value="">Select your study level</option>
                        <option value="4">Undergraduate</option>
                        <option value="5">Postgraduate</option>
                        <option value="6">PHD</option>
                        <option value="11">Diploma</option>
                        <option value="14">A-Level</option>
                        <option value="18">Boarding School</option>
                        <option value="19">Masters</option>
                        <option value="21">Foundation</option>
                        <option value="22">Bachelor</option>
                        <option value="24">Summer Course</option>
                        <option value="25">IELTS at SI-UK</option>
                        <option value="26">English Study (ELT/EFL)</option>
                        <option value="27">Other</option>
                        <option value="29">IGCSE</option>
                        <option value="31">IB</option>
                        <option value="40">Certificate</option>
                    </select>
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                <i class="fas fa-arrow-left me-2"></i>Back
              </button>
              <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                Next <i class="fas fa-arrow-right ms-2"></i>
              </button>
            </div>
          </div>
          
          <!-- Step 3: Education Details-->
          <div class="form-step" id="formStep3">
            <div class="row">
              <div class="col-md-6 mb-3">
                  <label class="form-label">Field Of Study <span style="color:red">*</span></label>
                  <select class="form-control" >
                      <option value="">Select Field of Study</option>
                      <option value="B.Tech">B.Tech</option>
                      <option value="B.Sc">B.Sc</option>
                      <option value="Other Studies">Other Studies</option>
                  </select>
               </div>

              <div class="col-md-6 mb-3">
                  <label class="form-label">CGPA <span style="color:red">*</span></label>
                  <input type="number" class="form-control" placeholder="Enter CGPA" >
               </div>
               
              <div class="col-md-6 mb-3">
                  <label class="form-label">IELTS Score <span style="color:red">*</span></label>
                  <select class="form-control" >
                      <option value="">Select IELTS Score</option>
                      <option value="Not Started">Not Started</option>
                      <option value="5.5 - 6.5">5.5 - 6.5</option>
                      <option value="7.0 - 8.0">7.0 - 8.0</option>
                      <option value="8.0 - 9.0">8.0 - 9.0</option>
                  </select>
               </div>
             </div>
              <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                <i class="fas fa-arrow-left me-2"></i>Back
              </button>
              <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                Next <i class="fas fa-arrow-right ms-2"></i>
              </button>
            </div>
          </div>

          <!-- Step 4: Study Destination & Course-->
          <div class="form-step" id="formStep4">
            <div class="row">
              <div class="col-md-6 mb-3">
                  <label class="form-label">Study Destination <span style="color:red">*</span></label>
                    <select name="country" id="country" class="form-control" required>
                      <option value="">Select Country</option>
                      <option value="United Kingdom">United Kingdom</option>
                      <option value="Ireland">Ireland</option>
                      <option value="Canada">Canada</option>
                      <option value="United Arab Emirates">United Arab Emirates</option>
                      <!--<option value="Malaysia">Malaysia</option>-->
                      <option value="Australia">Australia</option>
                      <!--<option value="Grenada">Grenada</option>-->
                      <option value="United States">United States</option>
                      <!--<option value="Hong Kong">Hong Kong</option>-->
                      <!--<option value="Switzerland">Switzerland</option>-->
                      <!--<option value="China">China</option>-->
                      <!--<option value="Cyprus">Cyprus</option>-->
                      <option value="France">France</option>
                      <option value="Germany">Germany</option>
                      <!--<option value="Malta">Malta</option>-->
                      <!--<option value="Mauritius">Mauritius</option>-->
                      <!--<option value="Netherlands">Netherlands</option>-->
                      <option value="New Zealand">New Zealand</option>
                      <!--<option value="Singapore">Singapore</option>-->
                      <!--<option value="Gibraltar">Gibraltar</option>-->
                      <!--<option value="India">India</option>-->
                      <!--<option value="Italy">Italy</option>-->
                      <!--<option value="Sweden">Sweden</option>-->
                      <!--<option value="Thailand">Thailand</option>-->
                    </select>
              </div>
            
              <div class="col-md-6 mb-3">
                <label class="form-label">Desired Course <span style="color:red">*</span></label>
                    <select name="DesiredCourseType" class="form-control" required>
                        <option value="">Select your field of interest</option>
                        <option value="2">Accounting</option>
                        <option value="3">Aerospace Engineering</option>
                        <option value="4">Architecture</option>
                        <option value="5">Banking</option>
                        <option value="6">Brand development</option>
                        <option value="7">Business</option>
                        <option value="8">Civil engineering</option>
                        <option value="9">Computer science</option>
                        <option value="10">Curating</option>
                        <option value="11">Development studies</option>
                        <option value="12">Economics</option>
                        <option value="13">Education</option>
                        <option value="14">Electrical engineering</option>
                        <option value="15">Fashion</option>
                        <option value="16">Film</option>
                        <option value="17">Finance</option>
                        <option value="18">Fine Art</option>
                        <option value="19">Hospitality</option>
                        <option value="20">HR management</option>
                        <option value="21">Journalism</option>
                        <option value="22">Law</option>
                        <option value="23">Linguistics</option>
                        <option value="24">LLM</option>
                        <option value="25">Management</option>
                        <option value="26">Marketing</option>
                        <option value="27">Math</option>
                        <option value="28">MBA</option>
                        <option value="29">Mechanical engineering</option>
                        <option value="30">Media</option>
                        <option value="31">Music</option>
                        <option value="32">Pharmacy</option>
                        <option value="33">Politics</option>
                        <option value="34">Sculpture</option>
                        <option value="35">Sports science</option>
                        <option value="36">TESOL</option>
                        <option value="37">Textiles</option>
                        <option value="38">Tourism</option>
                        <option value="39">Translation</option>
                        <option value="40">Interpretation</option>
                        <option value="41">Art Management</option>
                        <option value="42">Design</option>
                        <option value="43">Performing Art</option>
                        <option value="44">Visual Art</option>
                        <option value="45">Psychology</option>
                        <option value="46">Sociology</option>
                        <option value="47">Literature</option>
                        <option value="48">Drama and Theatre</option>
                        <option value="49">International Relations</option>
                        <option value="50">Museum and Gallery</option>
                        <option value="51">Medicine</option>
                        <option value="52">Veterinary</option>
                        <option value="53">Dentistry</option>
                        <option value="57">Fashion Management</option>
                        <option value="58">Hotel Management</option>
                        <option value="59">Nursing</option>
                        <option value="60">Physiotherapy</option>
                        <option value="61">Engineering</option>
                        <option value="62">Language School</option>
                        <option value="63">Not Decided</option>
                        <option value="64">Animal Science</option>
                        <option value="67">Anthropology</option>
                        <option value="68">Arts</option>
                        <option value="69">Biological Sciences</option>
                        <option value="70">Biology</option>
                        <option value="71">Building</option>
                        <option value="72">Business Studies</option>
                        <option value="73">Chemistry / Biochemistry</option>
                        <option value="74">Cinematic and Photography</option>
                        <option value="75">Communication and Information Science</option>
                        <option value="76">Culinary Arts</option>
                        <option value="77">Design Studies</option>
                        <option value="78">Drama</option>
                        <option value="79">Education Studies</option>
                        <option value="80">English Studies</option>
                        <option value="81">Geography: Environmental Science</option>
                        <option value="82">Health Studies</option>
                        <option value="83">History</option>
                        <option value="84">Landscape Design</option>
                        <option value="86">Literary Studies</option>
                        <option value="87">Management Studies</option>
                        <option value="88">Materials Science</option>
                        <option value="89">Media Studies</option>
                        <option value="90">Modern Languages and European Studies</option>
                        <option value="91">Nutrition</option>
                        <option value="92">Pharmacology, Toxicology & Pharmacy</option>
                        <option value="93">Planning (Urban, Rural & Regional)</option>
                        <option value="94">Social Policy</option>
                        <option value="95">Social Work</option>
                        <option value="96">Software Engineering</option>
                        <option value="97">Tourism, Transport & Travel</option>
                        <option value="98">Not decided</option>
                        <option value="16062">Biotechnology</option>
                        <option value="16063">Chemistry</option>
                        <option value="20062">Photography</option>
                        <option value="20063">Physics</option>
                        <option value="20064">Act</option>
                        <option value="20065">Aeronautics and Astronautics</option>
                        <option value="20066">Architecture design</option>
                        <option value="20067">Art</option>
                        <option value="20068">Art, History, Sociology</option>
                        <option value="20069">Bio medicine</option>
                        <option value="20070">Biomedical science</option>
                        <option value="20071">Communication media studies</option>
                        <option value="20072">Development economics/education</option>
                        <option value="20073">Farming</option>
                        <option value="20074">Flower design</option>
                        <option value="20075">Food economics and marketing</option>
                        <option value="20076">Foundation</option>
                        <option value="20077">Information technology</option>
                        <option value="20078">International</option>
                        <option value="20079">International politics</option>
                        <option value="20080">Internet engineering</option>
                        <option value="20081">Language</option>
                        <option value="20082">Language Study</option>
                        <option value="20083">Mechatronics</option>
                        <option value="20084">Philosophy</option>
                        <option value="20085">Phycology</option>
                        <option value="20086">Politics International Relations</option>
                        <option value="20087">Prediction engineering</option>
                        <option value="20088">Science</option>
                        <option value="20089">Sightseeing business</option>
                        <option value="20090">Social study</option>
                        <option value="20091">dance movement / psychotherapy</option>
                        <option value="20092">MBBS</option>
                        <option value="20093">medical</option>
                        <option value="20094">Msc finance</option>
                        <option value="20095">Finance Management</option>
                        <option value="20096">mechanical</option>
                        <option value="20097">Aeronautical engineering</option>
                        <option value="20098">food science</option>
                        <option value="20099">computer animation and visual effects</option>
                        <option value="20100">design in art</option>
                        <option value="20101">psychology</option>
                        <option value="20102">human resource</option>
                        <option value="20103">MS</option>
                        <option value="20104">Ms in cs</option>
                        <option value="20105">MS mech</option>
                        <option value="20106">law and finance</option>
                        <option value="20107">dental and public health</option>
                        <option value="20108">business management</option>
                        <option value="20109">Theatre</option>
                        <option value="20110">Engineering in computer science</option>
                        <option value="20111">Architecture</option>
                        <option value="20112">Business Analytics</option>
                        <option value="20113">Business Entrepreneurship</option>
                        <option value="20114">Chemical Engineering</option>
                        <option value="20115">Entrepreneurship</option>
                        <option value="20116">Hospitality and Tourism</option>
                        <option value="20117">Hospitality Management</option>
                        <option value="20118">International Business</option>
                        <option value="20119">International Tourism Management</option>
                        <option value="20120">Intl Marketing Management</option>
                        <option value="20121">IR</option>
                        <option value="20122">Marketing Management</option>
                        <option value="20123">Marketing management/Retail Marketing</option>
                        <option value="20124">MBA Entrepreneurship</option>
                        <option value="20125">Medical Engineer</option>
                        <option value="20126">Msc Finance</option>
                        <option value="20127">MSc Internation Business Management</option>
                        <option value="20128">MSc Intl Financial Management</option>
                        <option value="20129">MSc Management</option>
                        <option value="20130">Msc Marketing</option>
                        <option value="20131">Political Science or Physiotherapy</option>
                        <option value="20132">Public Health Policy</option>
                        <option value="20133">Science Chemistry</option>
                        <option value="20134">Strategic Foresight/Future Studies</option>
                        <option value="20135">Tourism Management</option>
                        <option value="20136">M.S</option>
                        <option value="20137">mass communication</option>
                        <option value="20138">Schooling</option>
                        <option value="20139">MCA</option>
                        <option value="20140">Engineering</option>
                        <option value="20141">literature</option>
                        <option value="20142">Masters</option>
                        <option value="20143">Bio technology</option>
                        <option value="20144">electronics</option>
                        <option value="20145">Business</option>
                        <option value="20146">designer</option>
                        <option value="20147">Agriculture</option>
                        <option value="20148">Postgraduate</option>
                        <option value="20150">PHD</option>
                        <option value="20151">bio</option>
                        <option value="20152">MIM</option>
                        <option value="20153">Charted accountant</option>
                        <option value="20154">M.Tech</option>
                        <option value="20155">Msc</option>
                        <option value="20156">chemistry</option>
                        <option value="20157">entrepreneurship</option>
                        <option value="20158">masters in dental</option>
                        <option value="20159">automobile</option>
                        <option value="20160">management</option>
                        <option value="20161">Information management</option>
                        <option value="20162">HCI</option>
                        <option value="20163">CIVIL</option>
                        <option value="20164">Electronic English</option>
                        <option value="20165">Pathology Immunology of infection</option>
                        <option value="20166">Innovation and entrepreneurship management</option>
                        <option value="20167">English</option>
                        <option value="20168">language EFL 3 months</option>
                        <option value="20169">Logistics and Supply chain</option>
                        <option value="20170">Computer Engineering, English Management</option>
                        <option value="20171">Film media</option>
                        <option value="20172">Postgraduate of Public Policy</option>
                        <option value="20174">Medical Science, Neuroscience</option>
                        <option value="20175">English Language</option>
                        <option value="20176">Nutrition food</option>
                        <option value="20177">Polymer Science and Technology</option>
                        <option value="20178">PhD. Food Science and Nutrition</option>
                        <option value="20179">Radio and Television, Com Arts</option>
                        <option value="20180">Marketing and Psychology</option>
                        <option value="20181">Business short term</option>
                        <option value="20182">Engineering, Data Science, Management</option>
                        <option value="20183">Business, Marketing</option>
                        <option value="20184">IT</option>
                        <option value="20185">Doctor, IT</option>
                        <option value="20186">MSC Real Estate</option>
                        <option value="20187">Biological Science</option>
                        <option value="20188">Faculty of Political Science</option>
                        <option value="20189">English Summer Course</option>
                        <option value="20190">Language Course</option>
                        <option value="20191">Financial</option>
                        <option value="20192">Business, Computer Engineering</option>
                        <option value="20193">Biochemistry, Medicine</option>
                        <option value="20194">Architectural and Planning</option>
                        <option value="20195">Financial, Computer Engineering</option>
                        <option value="20196">Computer Engineering</option>
                        <option value="20197">International Relation</option>
                        <option value="20198">Pharmaceutical Sciences, Chemistry</option>
                        <option value="20199">Education, Environment</option>
                        <option value="20200">MBA, Journalism</option>
                        <option value="20201">MBA, IR</option>
                        <option value="20202">Urban Management, BIM</option>
                        <option value="20203">Industrial and Organization Psychology</option>
                        <option value="20204">MIS, IT Management</option>
                        <option value="20205">International Relation, Global Study</option>
                        <option value="20206">Marketing, Management, HR</option>
                        <option value="20207">Business, Management, Marketing</option>
                        <option value="20208">Mathematics</option>
                        <option value="20209">Art, Kindergarten Education</option>
                        <option value="20210">Special Need Child Education</option>
                        <option value="20212">HR, IR</option>
                        <option value="20213">Political Science, Philosophy</option>
                        <option value="20214">Interior Design</option>
                        <option value="20215">BBA /Arts</option>
                        <option value="20216">Economic</option>
                        <option value="20217">Electrical Engineering</option>
                        <option value="20218">A Level</option>
                        <option value="20219">Environmental</option>
                        <option value="20221">Biomedical Engineering</option>
                        <option value="20222">Matialis Engineering</option>
                        <option value="20223">Medicinal</option>
                        <option value="20224">I R</option>
                        <option value="20225">MBA Marketing</option>
                        <option value="20227">MBA and Engineering /Got full MBA Scholarship at work</option>
                        <option value="20228">Public Health</option>
                        <option value="20229">Management/Accounting</option>
                        <option value="20230">Language (EFL) 3 months</option>
                        <option value="20231">Physiology/Biochemistry</option>
                        <option value="20232">MBA/Business</option>
                        <option value="20233">MBA/Foundation</option>
                        <option value="20234">Public Finance MPA/ Got scholarship from Gov.</option>
                        <option value="20235">Human Resource Management</option>
                        <option value="20236">Fashion Design</option>
                        <option value="20237">Management/Political Science</option>
                        <option value="20238">Material Science Engineering</option>
                        <option value="20239">Summer Course (1month)</option>
                        <option value="20240">Boarding School</option>
                        <option value="20241">Graphic, Branding Design</option>
                        <option value="20242">Medical Robot</option>
                        <option value="20243">History</option>
                        <option value="20244">Architect</option>
                        <option value="20245">Costume, theatre design at Arts Bournemouth/Birmingham</option>
                        <option value="20246">Medicine at UCL, King's College, Nottingham</option>
                        <option value="20247">Veterinary at Royal Holloway (Ask for info via Email)</option>
                        <option value="20248">Summer Course (1month)</option>
                        <option value="20249">Bell Cambridge/ EFL 3 Months</option>
                        <option value="20251">Clinical Psychology</option>
                        <option value="20252">Marketing, Management, MICE</option>
                        <option value="20253">Engineering or MBA</option>
                        <option value="20254">Engineering (Chemical English) or MBA</option>
                        <option value="20255">MBA and Management</option>
                        <option value="20256">Applied Science</option>
                        <option value="20257">Computer Engineering (Postgraduate)</option>
                        <option value="20258">Computer Science, HCI</option>
                        <option value="20259">English course</option>
                        <option value="20260">Investment and wealth management</option>
                        <option value="20261">Communication/media</option>
                        <option value="20262">Medical Sciences</option>
                        <option value="20263">Plant</option>
                        <option value="20264">Plant science</option>
                        <option value="20265">Marine Science</option>
                        <option value="20266">Logistic</option>
                        <option value="20267">Business, Financial Engineering</option>
                        <option value="20268">Accounting, management</option>
                        <option value="20269">Media, Politics, Public Policy, Management</option>
                        <option value="20270">Engineering, Architectural</option>
                        <option value="20271">Art & Design</option>
                        <option value="20272">Pharmacy</option>
                        <option value="20273">Marine Biology, Forensic Psychology</option>
                        <option value="20274">General English</option>
                        <option value="20275">Language, Pre Master</option>
                        <option value="20276">Engineering</option>
                        <option value="20277">Microbiology</option>
                        <option value="20278">Management, Finance</option>
                        <option value="20279">Language in Canada/New Zealand (2 months)</option>
                        <option value="20280">Criminology Social Science</option>
                        <option value="20281">Computer Engineering/ IT</option>
                        <option value="20282">Image Processing</option>
                        <option value="20283">Data Science/Machine Learning Imperials/Oxford/Cambridge/UCL</option>
                        <option value="20284">Economics/Social Sciences</option>
                        <option value="20285">English and literature</option>
                        <option value="20286">Summer course</option>
                        <option value="20287">English Program</option>
                        <option value="20289">Food safety / water management</option>
                        <option value="20290">Mechanical Engineering, MBA</option>
                        <option value="20291">BSc Physiotherapy</option>
                        <option value="20292">BSc Physiotherapy (Pre-Registration)</option>
                        <option value="20293">LLB</option>
                        <option value="20294">GDL</option>
                        <option value="20295">LPC</option>
                        <option value="20296">BPTC</option>
                        <option value="20297">Social, political & behavioural sciences</option>
                        <option value="20298">Media, Communications & Creative arts</option>
                        <option value="20299">Education & Teaching</option>
                        <option value="20300">Creative and Professional Writing</option>
                        <option value="20301">Undergraduate</option>
                        <option value="20302">Test</option>
                        <option value="20303">2 year LLB</option>
                        <option value="20304">3 year LLB</option>
                        <option value="20305">MBBS graduate entry</option>
                        <option value="20306">BSc Pharmacy</option>
                        <option value="20307">MPharm</option>
                        <option value="20308">biomedical</option>
                        <option value="20309">Casa 1</option>
                        <option value="20310">casa</option>
                        <option value="20311">Geography</option>
                        <option value="20312">BSc Occupational Therapy</option>
                        <option value="20313">MSc Occupational Therapy (pre-reg)</option>
                        <option value="20314">Accounting & Finance</option>
                        <option value="20315">Agriculture & Forestry</option>
                        <option value="20316">Archaeology</option>
                        <option value="20317">Art, Performing Arts & Design</option>
                        <option value="20318">Business & Management</option>
                        <option value="20319">Communication & Media Studies</option>
                        <option value="20320">Earth & Marine Sciences</option>
                        <option value="20321">Economics & Econometrics</option>
                        <option value="20322">Electrical & Electronic Engineering</option>
                        <option value="20323">General Engineering</option>
                        <option value="20324">Geology</option>
                        <option value="20325">Geology, Environmental, Earth & Marine Sciences</option>
                        <option value="20326">History, Philosophy & Theology</option>
                        <option value="20327">Languages, Literature & Linguistics</option>
                        <option value="20328">Mathematics & Statistics</option>
                        <option value="20329">Mechanical & Aerospace Engineering</option>
                        <option value="20330">Medicine & Dentistry</option>
                        <option value="20331">Other Health</option>
                        <option value="20332">Physics & Astronomy</option>
                        <option value="20333">Politics & International Studies (Incl Development Studies)</option>
                        <option value="20334">Sport Science</option>
                        <option value="20335">Veterinary Science</option>
                        <option value="20336">retail</option>
                        <option value="20337">retail management</option>
                        <option value="20338">MSc Physiotherapy (Pre-registration)</option>
                        <option value="20339">BSc Psychology</option>
                        <option value="20340">MSc Psychology</option>
                        <option value="20341">DPsych</option>
                        <option value="20342">Arts Management</option>
                        <option value="20343">Climate Change and Sustainability</option>
                        <option value="20344">International Relations</option>
                        <option value="20345">Veterinary Medicine</option>
                        <option value="20346">Podiatry</option>
                        <option value="20347">Optometry</option>
                        <option value="20348">Artificial Intelligence</option>
                        <option value="20349">Forensic Science</option>
                        <option value="20350">Midwifery</option>
                        <option value="20351">Primary Education</option>
                        <option value="20352">Public Relations</option>
                        <option value="20353">Robotics</option>
                        <option value="20354">Speech and Language Therapy</option>
                        <option value="20355">Zoology</option>
                    </select>
              </div>
            </div>
            <div class="consent-section">
              <p class="consent-header">
                StudyIn uses the contact information you provide to help schedule your free counselling session. 
                You may unsubscribe anytime. Please refer to our 
                <a href="#" target="_blank">privacy policy</a> for information on how to unsubscribe.
              </p>
              
              <div class="consent-checkbox">
                <input type="checkbox" name="consent_communication" id="consent1" value="1">
                <label for="consent1">
                  I'm happy to receive communication and useful resources related to my study preferences 
                  and event interests from StudyIn.
                </label>
              </div>
              
              <div class="consent-checkbox">
                <input type="checkbox" name="consent_institutions" id="consent2" value="1">
                <label for="consent2">
                  I'm happy to receive messages from participating institutions related to my StudyIn 
                  events registration.
                </label>
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-secondary" onclick="prevStep(4)">
                <i class="fas fa-arrow-left me-2"></i>Back
              </button>
              <button type="submit" class="btn btn-primary" id="submitBtn" onclick="submitForm(event)">
                <i class="fas fa-paper-plane me-2"></i>
                    <span id="submitBtnText">Submit</span>
              </button>
            </div>
          </div>
        </form>

        <!-- Thank You Section -->
        <div class="thank-you" id="thankYou">
          <div class="thank-you-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <h2>Thank You!</h2>
          <p class="lead">Your application has been submitted successfully!</p>
          <p>Our team is assessing your eligibility, We will reach out soon.</p>
          <div class="mt-4">
            <button class="btn btn-primary" onclick="goBackToHero()">
              <i class="fas fa-rocket me-2"></i>Go Back
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Celebration Animation -->
  <div class="celebration" id="celebration"></div>
</section>

<!-- Partners -->
<section class="partners container-fluid">
  <div class="container">
    <h3>250+ Global University Partners</h3>
    
    <div class="partners-slideshow">
      <div class="partners-track">
        <!-- First complete set -->
        <div class="partner-logo">
          <img src="{{ asset('images/soas.png') }}" alt="SOAS University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-westminster--logo.jpg') }}" alt="University of Westminster" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/brookes-logo-800x450.png') }}" alt="Oxford Brookes University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/Pearson_Logo_2025.jpg') }}" alt="Pearson" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/Uni-Exeter-logo-portrait-1.png') }}" alt="University of Exeter" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-bath-logo.png') }}" alt="University of Bath" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-essex-logo-1200x1200.png') }}" alt="University of Essex" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-kent.png') }}" alt="University of Kent" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/escape-studio.jpg') }}" alt="Escape Studios" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-surrey.png') }}" alt="University of Surrey" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/University-of-Stirling.png') }}" alt="University of Stirling" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-york.png') }}" alt="University of York" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/canterbury-university.png') }}" alt="Canterbury University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/lancaster-university.png') }}" alt="Lancaster University" loading="lazy">
        </div>
        
        <!-- Duplicate set for seamless loop -->
        <div class="partner-logo">
          <img src="{{ asset('images/soas.png') }}" alt="SOAS University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-westminster--logo.jpg') }}" alt="University of Westminster" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/brookes-logo-800x450.png') }}" alt="Oxford Brookes University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/Pearson_Logo_2025.jpg') }}" alt="Pearson" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/Uni-Exeter-logo-portrait-1.png') }}" alt="University of Exeter" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-bath-logo.png') }}" alt="University of Bath" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-essex-logo-1200x1200.png') }}" alt="University of Essex" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-of-kent.png') }}" alt="University of Kent" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/escape-studio.jpg') }}" alt="Escape Studios" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-surrey.png') }}" alt="University of Surrey" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/University-of-Stirling.png') }}" alt="University of Stirling" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/university-york.png') }}" alt="University of York" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/canterbury-university.png') }}" alt="Canterbury University" loading="lazy">
        </div>
        <div class="partner-logo">
          <img src="{{ asset('images/lancaster-university.png') }}" alt="Lancaster University" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="stats container-fluid">
  <div class="container">
    <h3 class="text-center mb-5">We've assisted 1.3M+ students achieve their dream of studying abroad</h3>
    <div class="row g-4">
      <div class="col-md-3 col-6">
        <h2>99.95%</h2>
        <p>Visas approved</p>
      </div>
      <div class="col-md-3 col-6">
        <h2>1.3M+</h2>
        <p>Students assisted</p>
      </div>
      <div class="col-md-2 col-6">
        <h2>100+</h2>
        <p>Global offices</p>
      </div>
      <div class="col-md-2 col-6">
        <h2>2006</h2>
        <p>Established</p>
      </div>
      <div class="col-md-2 col-6">
        <h2>250+</h2>
        <p>Universities partnered</p>
      </div>
    </div>
  </div>
</section>
<!-- Replace the existing destination costs section with this one -->

<!-- Destination Costs -->
<section class="container py-5">
  <div class="row">
    <div class="col-12 text-center mb-5">
      <h3 class="fw-bold mb-3" style="color: var(--primary);">Study Destination Costs</h3>
      <p class="text-muted">Approximate annual costs in ₹ lakhs</p>
    </div>
  </div>

  <div class="row">
    <!-- Germany -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇩🇪</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">Germany</h6>
          <!--<p class="mb-0 text-muted small">very affordable</p>-->
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹8 – 15 L</div>
        </div>
      </div>
    </div>

    <!-- France -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇫🇷</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">France</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹10 – 20 L</div>
        </div>
      </div>
    </div>

    <!-- Ireland -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇮🇪</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">Ireland</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹15 – 25 L</div>
        </div>
      </div>
    </div>

    <!-- New Zealand -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇳🇿</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">New Zealand</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹18 – 30 L</div>
        </div>
      </div>
    </div>

    <!-- Dubai (UAE) -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇦🇪</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">Dubai (UAE)</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹18 – 36 L</div>
        </div>
      </div>
    </div>

    <!-- United Kingdom -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇬🇧</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">United Kingdom</h6>
          <!--<p class="mb-0 text-muted small">approx</p>-->
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹25 – 35 L</div>
        </div>
      </div>
    </div>

    <!-- Canada -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇨🇦</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">Canada</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹25 – 40 L</div>
        </div>
      </div>
    </div>

    <!-- Australia -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇦🇺</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">Australia</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹20 – 42 L</div>
        </div>
      </div>
    </div>

    <!-- United States -->
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
        <div class="country-icon fs-3 me-3" style="width: 50px; text-align: center;">🇺🇸</div>
        <div class="flex-grow-1">
          <h6 class="mb-1 fw-semibold">United States</h6>
        </div>
        <div class="text-end">
          <div class="fw-bold fs-5" style="color: var(--primary);">₹30 – 75 L</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Roadmap -->
<section class="roadmap-section">
  <div class="container">
    <h2 class="section-title">Your Roadmap with StudyIn</h2>
    
    <div id="roadmapCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#roadmapCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#roadmapCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#roadmapCarousel" data-bs-slide-to="2"></button>
      </div>
      
      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="row g-4">
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-comments"></i>
                <h5>Free Consultation</h5>
                <p>Discuss your aspirations and evaluate your profile to identify universities that align with your goals.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-list-check"></i>
                <h5>Shortlist Universities & Colleges</h5>
                <p>Receive a curated list of universities and courses based on your profile and preferences.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-file-lines"></i>
                <h5>Application Review</h5>
                <p>Each section of your application will be thoroughly assessed for accuracy and completeness.</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="carousel-item">
          <div class="row g-4">
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-file-signature"></i>
                <h5>SOP & LOR Review</h5>
                <p>Your statement of purpose and recommendation letters will be reviewed for coherence, impact, and alignment.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-folder-open"></i>
                <h5>Documents Review</h5>
                <p>Your transcripts and other essential documents will be carefully assessed to ensure they are submitted accurately and error-free.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-award"></i>
                <h5>Scholarship Advice</h5>
                <p>Gain comprehensive insights from our experienced counselors on eligible grants and scholarships.</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="carousel-item">
          <div class="row g-4">
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-handshake"></i>
                <h5>Handpick Offer</h5>
                <p>Get assistance in accepting an offer that best aligns with your academic and career aspirations and goals.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-passport"></i>
                <h5>Student VISA Support</h5>
                <p>Receive support after admission, including securing and obtaining a student visa.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="roadmap-card">
                <i class="fas fa-user-graduate"></i>
                <h5>Post-Arrival Support</h5>
                <p>Get ongoing assistance even after you arrive at your destination, ensuring a smooth transition to your new academic journey.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <button class="carousel-control-prev" type="button" data-bs-target="#roadmapCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#roadmapCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
</section>

<!-- Testimonial -->
<section class="container">
  <div class="testimonial">
    <h4>What Our Students Say</h4>
    <p class="mt-3">
      "StudyIn has been a crucial part of my UK journey. They assisted me in obtaining my bachelor's degree in August 2010 and more; they also helped me secure admission to a top design university in London for my master's.  
      The counsellors at StudyIn offered personalised support to each applicant, helping us in each and every step including the final stage of obtaining our CAS letter once we receive the offer."
    </p>
    <strong>- Nidhi Agarwal, MSc Design Innovation, Loughborough University</strong>
  </div>
</section>

<!-- Footer -->
<footer class="text-center" style="padding: 2.5rem 0;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <p class="mb-0" style="font-size: 0.95rem;">© 2026 Herody | All Rights Reserved</p>
      </div>
      <div class="col-md-4 text-md-end text-center mb-3 mb-md-0">
        <a href="{{ url('studyIn/privacy-policy') }}" 
           style="color: #fff; text-decoration: none; font-size: 0.95rem; transition: opacity 0.3s;"
           onmouseover="this.style.opacity='0.8'"
           onmouseout="this.style.opacity='1'">
          <i class="fas fa-shield-alt me-2"></i>Privacy Policy
        </a>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let currentStep = 1;
const totalSteps = 4;

const stepTitles = {
  1: "Personal Information",
  2: "Study Preferences",
  3: "Education Details",
  4: "Study Destination & Course"
};

function startForm() {
  const heroSection = document.getElementById('heroSection');
  const heroContent = document.getElementById('heroContent');
  const formContainer = document.getElementById('formContainer');
  
  // Add active class to hero
  heroSection.classList.add('form-active');
  
  // Slide out hero content
  heroContent.classList.add('slide-out');
  
  // Show form after animation
  setTimeout(() => {
    formContainer.classList.add('active');
  }, 400);
}

function nextStep(step) {
  if (validateStep(step)) {
    // Hide current step
    document.getElementById(`formStep${step}`).classList.remove('active');
    
    // Update step indicator
    document.getElementById(`step${step}`).classList.remove('active');
    document.getElementById(`step${step + 1}`).classList.add('active');
    
    // Show next step
    setTimeout(() => {
      document.getElementById(`formStep${step + 1}`).classList.add('active');
      document.getElementById('formTitle').textContent = stepTitles[step + 1];
      currentStep = step + 1;
    }, 200);
  }
}

function prevStep(step) {
  // Hide current step
  document.getElementById(`formStep${step}`).classList.remove('active');
  
  // Update step indicator
  document.getElementById(`step${step}`).classList.remove('active');
  document.getElementById(`step${step - 1}`).classList.add('active');
  
  // Show previous step
  setTimeout(() => {
    document.getElementById(`formStep${step - 1}`).classList.add('active');
    document.getElementById('formTitle').textContent = stepTitles[step - 1];
    currentStep = step - 1;
  }, 200);
}

function validateStep(step) {
  const currentStepElement = document.getElementById(`formStep${step}`);
  const requiredFields = currentStepElement.querySelectorAll('[required]');
  
  for (let field of requiredFields) {
    if (!field.value.trim()) {
      field.focus();
      field.style.borderColor = '#dc3545';
      setTimeout(() => {
        field.style.borderColor = '';
      }, 3000);
      return false;
    }
  }
  return true;
}
// Add this function to check consent before submission
function checkConsent() {
    const consent1 = document.getElementById('consent1');
    const consent2 = document.getElementById('consent2');
    const submitBtn = document.getElementById('submitBtn');
    
    // Enable/disable submit button based on consent
    if (consent1 && consent2) {
        // Enable submit button only if at least one consent is checked
        if (consent1.checked || consent2.checked) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
            submitBtn.style.cursor = 'not-allowed';
        }
    }
}

// Add event listeners to checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const consent1 = document.getElementById('consent1');
    const consent2 = document.getElementById('consent2');
    const submitBtn = document.getElementById('submitBtn');
    
    // Initially disable submit button if both checkboxes are unchecked
    if (consent1 && consent2 && submitBtn) {
        if (!consent1.checked && !consent2.checked) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
            submitBtn.style.cursor = 'not-allowed';
        }
        
        // Add event listeners to checkboxes
        consent1.addEventListener('change', checkConsent);
        consent2.addEventListener('change', checkConsent);
    }
});

// Update the submitForm function to include consent validation
function submitForm(event) {
    event.preventDefault(); // prevent default form submission

    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const consent1 = document.getElementById('consent1');
    const consent2 = document.getElementById('consent2');
    
    // Check if at least one consent is given
    if (!consent1.checked && !consent2.checked) {
        alert('Please provide consent to proceed with your application.');
        consent1.focus();
        return;
    }

    if (!validateStep(4)) return; // stop if validation fails

    // Disable button and show processing
    submitBtn.disabled = true;
    submitBtnText.textContent = "Submitting...";

    const formData = new FormData(document.getElementById('multiStepForm'));

    fetch('{{ url("/studyIn/submit") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
    .then(response => response.json())
    .then(data => {
        // Always reset button
        submitBtn.disabled = false;
        submitBtnText.textContent = "Submit";

        if (data.success && data.type === 'added') {
            // ✅ Show Thank You page
            document.getElementById('formStep4').classList.remove('active');
            setTimeout(() => {
                document.getElementById('thankYou').classList.add('active');
                document.getElementById('formTitle').textContent = "Application Submitted!";
                if (typeof triggerCelebration === "function") triggerCelebration();
            }, 200);

        } else if (data.type === 'exists') {
            // ⚠️ Student already exists → allow resubmission
            alert("Student already exists. Please use a different email or phone.");
            submitBtn.disabled = false; // explicitly re-enable
        } else {
            // ❌ Other errors
            alert("Submission failed: " + data.message);
            submitBtn.disabled = false; // re-enable
        }
    })
    .catch(error => {
        // On network or exception errors → re-enable
        submitBtn.disabled = false;
        submitBtnText.textContent = "Submit";
        console.error('Error:', error);
        alert('An error occurred while submitting the form. Please try again.');
    });
}

// Update the goBackToHero function to reset checkboxes and button state
function goBackToHero() {
    const heroSection = document.getElementById('heroSection');
    const heroContent = document.getElementById('heroContent');
    const formContainer = document.getElementById('formContainer');
    
    // Reset all form fields
    document.getElementById('multiStepForm').reset();
    
    // Reset consent button state
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.6';
    submitBtn.style.cursor = 'not-allowed';
    
    // Hide form container
    formContainer.classList.remove('active');
    
    // Reset hero section
    setTimeout(() => {
        heroSection.classList.remove('form-active');
        heroContent.classList.remove('slide-out');
        
        // Hide thank you and reset form
        document.getElementById('thankYou').classList.remove('active');
        
        // Reset to first step
        for (let i = 1; i <= 4; i++) {
            document.getElementById(`formStep${i}`).classList.remove('active');
            document.getElementById(`step${i}`).classList.remove('active');
            document.getElementById(`step${i}`).style.background = '';
        }
        
        document.getElementById('formStep1').classList.add('active');
        document.getElementById('step1').classList.add('active');
        document.getElementById('formTitle').textContent = stepTitles[1];
        currentStep = 1;
    }, 400);
}

function triggerCelebration() {
  const celebration = document.getElementById('celebration');
  const colors = ['#ff6b35', '#1a4b8c', '#00a896', '#28a745'];
  
  // Create confetti
  for (let i = 0; i < 100; i++) {
    setTimeout(() => {
      const confetti = document.createElement('div');
      confetti.className = 'confetti';
      confetti.style.left = Math.random() * 100 + '%';
      confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
      confetti.style.animationDuration = (Math.random() * 2 + 1) + 's';
      confetti.style.animationDelay = Math.random() * 0.5 + 's';
      
      // Random shapes
      if (Math.random() > 0.5) {
        confetti.style.borderRadius = '50%';
      }
      
      celebration.appendChild(confetti);
      
      // Remove confetti after animation
      setTimeout(() => {
        confetti.remove();
      }, 3000);
    }, i * 20);
  }
}

// Form validation styling
document.addEventListener('DOMContentLoaded', function() {
  const inputs = document.querySelectorAll('.form-control, .form-select');
  
  inputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.style.borderColor = 'var(--primary)';
    });
    
    input.addEventListener('blur', function() {
      if (this.hasAttribute('required') && !this.value.trim()) {
        this.style.borderColor = '#dc3545';
      } else {
        this.style.borderColor = 'var(--success)';
      }
    });
    
    input.addEventListener('input', function() {
      if (this.value.trim()) {
        this.style.borderColor = 'var(--success)';
      }
    });
  });
});

// Prevent form submission
document.getElementById('multiStepForm').addEventListener('submit', function(e) {
  e.preventDefault();
  submitForm();
});
</script>

</body>
</html>