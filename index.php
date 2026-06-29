<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>mishri associates</title>

  <link rel="stylesheet" href="index.css">
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/favicon.png">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />


  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

</head>

<body>
  <!-- ======================== header =========================== -->


  <div class="overlay" id="overlay" onclick="toggleMenu()"></div>

  <header id="header">

    <div class="logo">
      <img src="assets/mishri logo.png">
    </div>

    <nav id="nav">

      <div class="nav-indicator" id="indicator"></div>

      <a href="index.html" class="nav-link active">Home</a>
      <a href="#about-s" class="nav-link">About</a>
      <a href="#service-s" class="nav-link">Services</a>
      <a href="#contact-s" class="nav-link">Contact</a>

    </nav>

    <div class="hamburger" id="hamburger" onclick="toggleMenu()">
      <div></div>
      <div></div>
      <div></div>
    </div>

  </header>



  <!-- ======================== hero slider =========================== -->

  <div class="hero-slider">

    <!-- SLIDE 1 -->
    <div class="hero-slide active">
      <div class="hero-slide-content">

        <div class="hero-text">
          <h1>Secure Every Step of Life with Mishri Associate</h1>
          <p>Trusted insurance plans for your family and future.</p>
          <a href="#faq-s" class="hero-btn">Get Started</a>
        </div>

        <div class="hero-image">
          <div class="hero-image-card">
            <img src="assets/hero-up1.png" alt="Hero Image">
          </div>
        </div>

      </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="hero-slide">
      <div class="hero-slide-content">

        <div class="hero-text">
          <h1 style="padding-bottom: 10px;">Life Protection with Financial Security</h1>
          <p>Safe Investments. Strong Returns.</p>
          <a href="#insurance-plan" class="hero-btn">Explore</a>
        </div>

        <div class="hero-image">
          <div class="hero-image-card">
            <img src="assets/hero-up2.png" alt="Hero Image">
          </div>
        </div>

      </div>
    </div>

    <!-- SLIDE 3 -->
    <div class="hero-slide">
      <div class="hero-slide-content">

        <div class="hero-text">
          <h1 style="padding-bottom: 10px;">Protect What Matters Most with Lifetime Security</h1>
          <p>Mishri Associate gives full financial security.</p>
          <a href="#contact-s" class="hero-btn">Contact</a>
        </div>

        <div class="hero-image">
          <div class="hero-image-card">
            <img src="assets/hero-up3.png" alt="Hero Image">
          </div>
        </div>

      </div>
    </div>

    <!-- DOTS -->
    <div class="hero-dots">
      <div class="hero-dot active"></div>
      <div class="hero-dot"></div>
      <div class="hero-dot"></div>
    </div>

  </div>



  <!-- ======================== Smart Benefits functionality =========================== -->
  <section class="benefits-section" id="benefits">

    <div class="benefits-header">
      <h2>Smart Benefits, Secure Future</h2>
      <p>Reliable protection with modern financial benefits for a safer and more secure future.</p>
    </div>

    <div class="benefits-grid">

      <div class="benefits-card">
        <div class="benefits-icon">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="url(#g)" fill="none" stroke-width="2">
            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6" />
          </svg>
        </div>
        <h3>Trusted Wealth Growth</h3>
        <p>Long-term stable growth with secure financial planning.</p>
      </div>

      <div class="benefits-card">
        <div class="benefits-icon">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="url(#g)" fill="none" stroke-width="2">
            <path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10z" />
          </svg>
        </div>
        <h3>Long-Term Life Security</h3>
        <p>Complete financial security designed for your family’s future and lifelong safety.
          .</p>
      </div>

      <div class="benefits-card">
        <div class="benefits-icon">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="url(#g)" fill="none" stroke-width="2">
            <path d="M13 2L3 14h8l-1 8 11-14h-8l0-6z" />
          </svg>
        </div>
        <h3>Fast Claim Support</h3>
        <p>Fast and smooth claim support with a simple and hassle-free process.
        </p>
      </div>

      <div class="benefits-card">
        <div class="benefits-icon">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="url(#g)" fill="none" stroke-width="2">
            <path d="M3 12h18M12 3v18" />
          </svg>
        </div>
        <h3>Future Growth Returns</h3>
        <p>Balanced investment plans designed for stable growth and secure future returns.
        </p>
      </div>

    </div>

    <!-- gradient defs -->
    <svg width="0" height="0">
      <defs>
        <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#cfb42b" />
          <stop offset="50%" stop-color="#e7612d" />
          <stop offset="100%" stop-color="#cd5593" />
        </linearGradient>
      </defs>
    </svg>

  </section>




  <div class="divider"></div>



  <!-- ======================== about =========================== -->
  <div id="about-s"></div>
  <!-- HERO SECTION -->
  <div class="khus-sec">
    <div class="heroContainer">
      <div class="bgBlob1"></div>
      <div class="bgBlob2"></div>
      <div class="imageSide">
        <div class="mainImgBox">
          <img class="mainImg" src="assets/about.png" alt="Agent" loading="eager" />
          <div class="smallCard">
            <img src="assets/logo2.png" alt="team" loading="lazy" />
          </div>
          <div class="statusBadge">
            <div class="iconCircle">✓</div>
            <div class="badgeInfo">
              <b>Your Insurance Architect</b>
              <span>Quick approvals with trusted financial protection</span>
            </div>
          </div>
        </div>
      </div>
      <div class="textSide">
        <span class="topLabel">About Us</span>
        <h1>Secure Your Dreams with Smart Plans</h1>
        <p class="description">
          We provide trusted insurance solutions designed to protect your dreams and secure your future. Our plans offer comprehensive coverage, financial stability, and peace of mind for you and your family. With reliable protection and flexible options, we help you turn your life goals into a safe and secure reality.

        </p>
        <a href="#faq-s">
          <button class="primaryBtn" aria-label="Get free insurance quote">
            Get your free quote today →
          </button>
        </a>

      </div>
    </div>
  </div>

  <!-- ======================== process =========================== -->

  <div class="process-blob one"></div>
  <div class="process-blob two"></div>

  <!-- =========================
HEADER
========================= -->

  <div class="process-header">

    <h2>Our Insurance Process</h2>

    <div class="process-divider"></div>

    <p>
      A simple, transparent and guided insurance journey
      designed to secure every stage of your future.
    </p>

  </div>

  <!-- =========================
PROCESS CONTAINER
========================= -->

  <div class="process-container">

    <!-- SVG CURVE -->

    <svg
      class="process-svg"
      viewBox="0 0 200 2100"
      preserveAspectRatio="none">

      <defs>

        <linearGradient
          id="processGradient"
          x1="0"
          y1="0"
          x2="0"
          y2="1">

          <stop offset="0%" stop-color="#cd5593" />
          <stop offset="50%" stop-color="#e7612d" />
          <stop offset="100%" stop-color="#cfb42b" />

        </linearGradient>

      </defs>

      <!-- BASE -->

      <path
        class="process-path-base"

        d="M100 0
      C200 140,0 280,100 420
      C200 560,0 700,100 840
      C200 980,0 1120,100 1260
      C200 1400,0 1540,100 1680
      C200 1820,0 1960,100 2100" />

      <!-- PROGRESS -->

      <path
        class="process-path-progress"
        id="processProgress"

        d="M100 0
      C200 140,0 280,100 420
      C200 560,0 700,100 840
      C200 980,0 1120,100 1260
      C200 1400,0 1540,100 1680
      C200 1820,0 1960,100 2100" />

    </svg>

    <!-- STEP 1 -->

    <div class="process-step active">

      <div class="process-card">

        <div class="process-badge">STEP 01</div>

        <div class="process-icon">01</div>

        <h3> Knowing Your Requirements</h3>

        <p>
          We understand your financial goals, family needs, and future protection priorities. This helps us identify the right insurance solution for you.
        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 2 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 02</div>

        <div class="process-icon">02</div>

        <h3>Guiding Best Plan as per Your Requirement</h3>

        <p>
          Our experts suggest the most suitable insurance plans based on your budget and coverage needs. We ensure you get clear and simple guidance at every step.

        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 3 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 03</div>

        <div class="process-icon">03</div>

        <h3> Options for Best Suitable Plans</h3>

        <p>
          We provide multiple plan options from trusted insurance providers for better comparison. This helps you choose a policy that perfectly matches your expectations.

        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 4 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 04</div>

        <div class="process-icon">04</div>

        <h3>Choosing Plan</h3>

        <p>
          Select the insurance plan that offers the right balance of benefits, coverage, and affordability. We assist you in making a confident and informed decision.
        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 5 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 05</div>

        <div class="process-icon">05</div>

        <h3>Submit Documents</h3>

        <p>
          Share the required documents and application details for policy processing. Our team helps make the documentation process quick and hassle-free.

        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 6 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 06</div>

        <div class="process-icon">06</div>

        <h3> Get Approval</h3>

        <p>
          After verification, your insurance application is reviewed and approved by the provider. We keep you updated throughout the approval process.

        </p>

      </div>

      <div class="process-dot"></div>

    </div>

    <!-- STEP 7 -->

    <div class="process-step">

      <div class="process-card">

        <div class="process-badge">STEP 07</div>

        <div class="process-icon">07</div>

        <h3>Start Protection</h3>

        <p>
          Once approved, your insurance coverage becomes active and your protection begins. Enjoy peace of mind knowing your future is secured.

        </p>

      </div>

      <div class="process-dot"></div>

    </div>

  </div>
  <!-- ======================== achivements =========================== -->

  <section class="achievements-section">
    <div class="achievements-header">
      <h2>Our Growth & Achievements</h2>
      <p>A glimpse into our milestones, awards, and memorable moments from our journey. Each achievement reflects our hard work, dedication, and commitment to excellence, with every picture telling a story of success and growth.
      </p>
    </div>

    <div class="achievements-grid">
      <!-- 13 Images -->
      <div class="grid-item item-1"><img src="assets/achivement/gallary-photo7.jpeg" alt="Achievement 1"></div>
      <div class="grid-item item-2"><img src="assets/achivement/gallary-photo2.jpeg" alt="Achievement 2"></div>
      <div class="grid-item item-3"><img src="assets/achivement/gallary-photo12.jpeg" alt="Achievement 3"></div>
      <div class="grid-item item-4"><img src="assets/achivement/gallary-photo11.jpeg" alt="Achievement 4"></div>
      <div class="grid-item item-5"><img src="assets/achivement/gallary-photo16.jpeg" alt="Achievement 5"></div>
      <div class="grid-item item-6"><img src="assets/achivement/gallary-photo9.jpeg" alt="Achievement 6"></div>
      <div class="grid-item item-7"><img src="assets/achivement/gallary-photo10.jpeg" alt="Achievement 7"></div>
      <div class="grid-item item-8"><img src="assets/achivement/gallary-photo5.jpeg" alt="Achievement 8"></div>
      <div class="grid-item item-9"><img src="assets/achivement/gallary-photo6.jpeg" alt="Achievement 9"></div>
      <div class="grid-item item-10"><img src="assets/achivement/gallary-photo17.jpeg" alt="Achievement 10"></div>
      <div class="grid-item item-6"><img src="assets/achivement/gallary-photo8.jpeg" alt="Achievement 11"></div>
      <div class="grid-item item-12"><img src="assets/achivement/gallary-photo13.jpeg" alt="Achievement 12"></div>
      <div class="grid-item item-13"><img src="assets/achivement/gallary-photo15.jpeg" alt="Achievement 13"></div>
    </div>
  </section>




  <div class="divider"></div>


  <!-- ======================== let's work =========================== -->
  <section class="collaboration-section">
    <div class="content-wrapper">
      <div class="visual-side">
        <div class="interactive-card-wrapper" id="leftWrapper">
          <div class="main-circle">
            <div class="lic-hands">
              <i class="fa-solid fa-hands-holding-circle"></i>
            </div>
            <div class="floating-badge badge-1">
              <i class="fa-solid fa-shield-halved"></i><span>Trust</span>
            </div>
            <div class="floating-badge badge-2">
              <i class="fa-solid fa-chart-line"></i><span>Growth</span>
            </div>
            <div class="floating-badge badge-3">
              <i class="fa-solid fa-users"></i><span>Unity</span>
            </div>
          </div>
        </div>
      </div>
      <div class="text-side" id="rightWrapper">
        <span class="tagline">Unlock Growth Opportunities</span>
        <h1 class="main-title">
          Collaborate <br /><span class="highlight">With Us</span>
        </h1>
        <p class="description">
          Combine the trusted heritage and strong reputation of Mishri Associate with your dedication and hard work to build a truly secure and rewarding future. By joining us as a professional partner or advisor, you become part of a mission that creates financial stability, trust, and long-term value for families. Together, we can expand opportunities, strengthen lives, and bring positive transformation across the nation.

        </p>
        <div class="benefits-mini-grid">
          <div class="mini-card">
            <i class="fa-solid fa-wallet"></i>
            <span>Financial Lifetime Growth</span>
          </div>
          <div class="mini-card">
            <i class="fa-solid fa-award"></i>
            <span>Wealth for Lifetime</span>
          </div>
        </div>
        <div class="cta-group">
          <a href="#contact-s" class="btn btn-primary">
            <span>Join Our Network</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>


        </div>
      </div>
    </div>
  </section>

  <!-- ======================== Blog = popular insurance plan =========================== -->

  <section class="insurance-section" id="insurance-plan" style="padding-bottom: 200px;">

    <div class="sticky-area">

      <div class="main-heading" id="mainHeading">

        <h2 style="padding-top: 15px;">
          Trusted Insurance Plans
        </h2>

        <div class="header-divider"></div>

        <p>
          Designed to protect every stage of your life
        </p>

      </div>

      <div class="content-wrapper">

        <!-- IMAGE -->

        <div class="image-side">

          <div class="image-card" id="imageCard">

            <img id="planImage" src="">

            <div class="image-overlay"></div>

            <div class="overlay-content">

              <h4 id="overlayTitle"></h4>

              <p id="overlaySub"></p>

            </div>

            <div class="badge">
              Trusted By 12K+ Families
            </div>

          </div>

        </div>

        <!-- CONTENT -->

        <div class="right-side">

          <div id="contentBox"></div>

          <div class="progress">

            <span class="active"></span>
            <span></span>
            <span></span>
            <span></span>

          </div>

        </div>

      </div>

    </div>

  </section>
  <div id="service-s"></div>
  <!-- ======================== service  =========================== -->
  <div class="services-container">
    <!-- HEADER SECTION -->
    <div class="services-header">
      <div class="header-top">
        <i class="fas fa-shield-alt"></i> OUR SERVICES
      </div>
      <h2>Insurance, Investment & Loan Solutions</h2>
      <div class="header-divider"></div>
      <p>We provide complete financial security and peace of mind through our range of life insurance and protection
        plans. From prequalification to close, we guide you through every step with clarity and expertise.</p>
    </div>

    <!-- SERVICES GRID -->
    <div class="services-grid">
      <!-- Service 1: Family Protection -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-shield-heart"></i>
        </div>
        <h3>Jeevan Anand</h3>
        <p>A perfect blend of protection and savings that secures your family’s future while helping you build long-term wealth with bonus benefits.</p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 2: Income Replacement -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-chart-line"></i>
        </div>
        <h3>Jeevan Labh</h3>
        <p>A smart savings plan that supports children’s education, marriage planning, retirement goals, and wealth creation with tax benefits.
        </p>
        <!--  <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 3: Medical Emergencies -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-coins"></i>
        </div>
        <h3>Jeevan Utsav</h3>
        <p>A guaranteed income plan that offers lifelong financial security, yearly benefits, and strong future protection for your family.</p>
        <!--  <a href="#" class="read-more">Learn More</a> -->
      </div>


      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-child-reaching"></i>
        </div>
        <h3>Kanyadan Policy</h3>
        <p>A special savings and protection plan designed to secure your daughter’s education, marriage, and future dreams with financial stability.</p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 6: Wealth Creation -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-user-shield"></i>
        </div>
        <h3>Pension Policy</h3>
        <p>A secure retirement plan that helps you build a steady income for the future and enjoy a financially independent and stress-free life after retirement.</p>
        <!--    <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-sack-dollar"></i>
        </div>
        <h3>Guaranteed Return Policy </h3>
        <p>A safe investment plan that offers fixed and guaranteed returns along with financial security and long-term wealth growth.</p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>


      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
        <h3>Index Plus</h3>
        <p>A market-linked insurance plan that offers life protection along with wealth growth opportunities through equity-based investments for a secure financial future.</p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-chart-pie"></i>
        </div>
        <h3>Mutual Fund</h3>
        <p>A smart investment option that helps grow your wealth by investing in diversified funds managed by financial experts for better future returns.
        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-piggy-bank"></i>
        </div>
        <h3>SIP </h3>
        <p>A disciplined investment plan that allows you to invest small amounts regularly and build long-term wealth with the power of compounding.
        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>




      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-house"></i>
        </div>
        <h3>Home Loan</h3>
        <p>A convenient financing solution that helps you buy, build, or renovate your dream home with affordable EMIs and flexible repayment options.
        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>

      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-wallet"></i>
        </div>
        <h3>Personal Loan </h3>
        <p>A quick and flexible financial solution that helps you manage personal expenses, medical emergencies, travel, education, or other important needs with easy repayment options.
        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>


      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-building-columns"></i>
        </div>
        <h3>Mortgage Loan</h3>
        <p>A secured loan option that allows you to use your property as collateral to get financial support for business, personal, or major financial needs.


        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>


      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-file-shield"></i>
        </div>
        <h3>Term Insurance</h3>
        <p>Get high financial coverage at affordable premiums to protect your family’s future in your absence. A smart way to ensure long-term security and peace of mind for your loved ones.
        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>



      <!-- Service 5: Child Education -->
      <div class="service-card">
        <div class="icon-wrapper">
          <i class="fa-solid fa-heart-circle-plus"></i>
        </div>
        <h3>Mediclaim Policy</h3>
        <p>Stay financially prepared for unexpected medical expenses with comprehensive health coverage. Enjoy quality healthcare support with hospitalization and treatment benefits when you need them most.

        </p>
        <!--   <a href="#" class="read-more">Learn More</a> -->
      </div>



    </div>
  </div>

  <!-- ======================== authorised partner / logo slider =========================== -->


  <div class="logo-slider">
    <div class="logo-slide-track">

      <!-- 6 Logos -->
      <div class="logo-slide"><img src="assets/logo-m/logo1.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo2.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo3.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo4.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo5.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo6.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (6).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (5).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (4).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (3).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (2).png" /></div>

      <!-- duplicate for infinite smooth loop -->
      <div class="logo-slide"><img src="assets/logo-m/logo1.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo2.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo3.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo4.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo5.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/logo6.png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (6).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (5).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (4).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (3).png" /></div>
      <div class="logo-slide"><img src="assets/logo-m/Untitled design (2).png" /></div>

    </div>
  </div>


  <!-- ======================== testimonial =========================== -->
  <div class="khus-sec">
    <!-- TESTIMONIAL SECTION: "What our customers say" -->
    <div class="spreadSection">
      <div class="spreadInner">
        <div class="spreadSticky">
          <div class="spreadHeader">
            <div class="headerBadge">⭐ trusted voices</div>
            <h2>What our customers say</h2>
          </div>
          <div class="cardsStack">
            <div class="premiumPod" id="spreadPod1">
              <div class="podOrnament"></div>
              <div class="quoteSymbol">“</div>
              <div class="starRating">★★★★★</div>
              <div class="reviewText">
                Very professional and trustworthy insurance agent. Explained every policy clearly and helped us choose
                the
                best plan. Quick response, excellent service, and full support during claim process. Highly recommended
                for Mishri Associate, Mediclaim & Vehicle Insurance.
              </div>
              <div class="reviewerRow">
                <div class="avatarInit">HS</div>
                <div class="reviewerDetails">
                  <div class="reviewerName">Harshit Shah</div>
                  <div class="reviewerBadge">VERIFIED CUSTOMER</div>
                </div>
              </div>
            </div>
            <div class="premiumPod" id="spreadPod2">
              <div class="podOrnament"></div>
              <div class="quoteSymbol">“</div>
              <div class="starRating">★★★★★</div>
              <div class="reviewText">
                Best insurance service experience. Very supportive, honest, and helpful agent. Fast process and
                excellent
                guidance. Truly a partner you can rely on for all insurance needs!
              </div>
              <div class="reviewerRow">
                <div class="avatarInit">KM</div>
                <div class="reviewerDetails">
                  <div class="reviewerName">Kamlesh Modi</div>
                  <div class="reviewerBadge">HAPPY CLIENT</div>
                </div>
              </div>
            </div>
            <div class="premiumPod" id="spreadPod3">
              <div class="podOrnament"></div>
              <div class="quoteSymbol">“</div>
              <div class="starRating">★★★★★</div>
              <div class="reviewText">
                I am extremely satisfied with the service provided by Mishri Associate Insurance Services. They guided
                me
                properly for my insurance planning and always responded quickly. A reliable and genuine insurance
                advisor.
              </div>
              <div class="reviewerRow">
                <div class="avatarInit">JP</div>
                <div class="reviewerDetails">
                  <div class="reviewerName">Jimmy Parekh</div>
                  <div class="reviewerBadge">PREMIUM POLICYHOLDER</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- ======================== faq =========================== -->
  <div class="khus-sec" id="faq-s">
    <!-- FAQ SECTION -->
    <div class="faqSection">
      <h2 class="faqTitle">Frequently Asked Questions</h2>
      <div class="faqSub">Everything you need to know about our insurance</div>
      <div class="faqGrid">
        <div class="faqItem">
          <button class="faqQuestion"><span>What types of insurance do you offer?</span><span
              class="faqIcon">+</span></button>
          <div class="faqAnswer">
            <p>We provide health, life, motor, home, and travel insurance. All plans are flexible, affordable, and
              designed to match your personal needs with 24/7 claim support.</p>
          </div>
        </div>
        <div class="faqItem">
          <button class="faqQuestion"><span>How quickly can I get a claim approved?</span><span
              class="faqIcon">+</span></button>
          <div class="faqAnswer">
            <p>Most claims are approved within 24–48 hours. Our digital process allows real-time tracking and dedicated
              assistance to ensure a smooth experience.</p>
          </div>
        </div>
        <div class="faqItem">
          <button class="faqQuestion"><span>Are your insurance plans customizable?</span><span
              class="faqIcon">+</span></button>
          <div class="faqAnswer">
            <p>Absolutely! You can adjust coverage, deductibles, and add riders to create a plan that fits your exact
              needs without paying for extras you don't need.</p>
          </div>
        </div>
        <div class="faqItem">
          <button class="faqQuestion"><span>How do I get a free quote?</span><span class="faqIcon">+</span></button>
          <div class="faqAnswer">
            <p>Simply click the "Get your free quote today →" button, fill in a few basic details, and receive
              personalized rates within minutes — no obligations, completely free.</p>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- /* ======================================= contact ======================================= */ -->
  <div id="contact-s"></div>
  <section class="contact-section">

    <!-- BLUR EFFECTS -->

    <div class="contact-blur contact-blur1"></div>
    <div class="contact-blur contact-blur2"></div>

    <div class="contact-container">

      <!-- TOP -->

      <div class="contact-top">

        <div class="contact-badge">
          ✨ Trusted Insurance Services
        </div>

        <h1 class="contact-title">
          Let’s Secure Your <br>
          Family’s Future
        </h1>

        <p class="contact-description">
          Get expert insurance guidance, premium planning,
          investment consultation, and long-term financial
          protection solutions specially crafted for you.
        </p>

      </div>

      <!-- GRID -->

      <div class="contact-grid">

        <!-- LEFT -->

        <div class="contact-info">

          <h2 class="contact-info-title">
            Contact Information
          </h2>

          <p class="contact-info-text">
            Have questions regarding insurance policies,
            claims, investment plans, or premium calculations?
            Our experts are always ready to assist you.
          </p>

          <!-- CARD -->

          <div class="contact-card">

            <!-- PHONE -->
            <div class="contact-icon">
              <i class="fa-solid fa-phone-volume"></i>
            </div>

            <div class="contact-card-content">
              <h4>Phone Number</h4>
              <p>+91 7359734545</p>
              <p>+91 9033898803</p>
            </div>

          </div>

          <!-- CARD -->

          <div class="contact-card">

            <!-- EMAIL -->
            <div class="contact-icon">
              <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="contact-card-content">
              <h4>Email Address</h4>
              <p>kishanshah2@gmail.com</p>
            </div>

          </div>

          <!-- CARD -->

          <div class="contact-card">

            <!-- LOCATION -->
            <div class="contact-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>

            <div class="contact-card-content">
              <h4>Office Address</h4>
              <p>110, Shyamak complex, near Kamdhenu Complex, Panjara Pol, Ambawadi, Ahmedabad, Gujarat 380015</p>
              <h4>Branch Address</h4>
              <p>Branch-2/837,4/5 Floor,Jeevan Vikas Building on Satellite Road, near the Jhansi Ki Rani Statue,Satellite Road in Ahmedabad.</p>
            </div>

          </div>

        </div>

        <!-- RIGHT -->

        <div class="contact-form-wrapper">

          <form class="contact-form" method="POST" action="submit-form.php">

            <h2 class="contact-form-title">
              Send Us a Message
            </h2>

            <p class="contact-form-text">
              Fill out the form below and our advisor
              will contact you shortly with the best solution.
            </p>

            <!-- INPUTS -->

            <div class="contact-input-grid">

              <input type="text" placeholder="Your Full Name" name="full_name"
                class="contact-input">

              <input type="email" placeholder="Email Address" name="email" class="contact-input">

            </div>

            <div class="contact-input-grid">

              <input type="tel" placeholder="Phone Number" name="phone" class="contact-input">

              <input type="text" placeholder="Insurance Plan Type" name="plan_type" class="contact-input">

            </div>

            <textarea class="contact-textarea" name="message" placeholder="Write your message here..."></textarea>

            <button type="submit" class="contact-btn">
              Send Message →
            </button>

          </form>

        </div>

      </div>

    </div>

  </section>


  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/919033898803" class="whatsapp-float" target="_blank">
    <i class="fa-brands fa-whatsapp"></i>
  </a>


  <!-- ======================== footer =========================== -->
  <footer class="footer">
    <div class="wave">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path
          d="M321.39,56.44C196.57,97.7,0,28.35,0,28.35V0H1200V27.35s-251.82,63.69-394.4,42.35C659.97,47.07,528.47-12.28,321.39,56.44Z"
          class="shape-fill"></path>
      </svg>
    </div>
    <div class="deco-circle circle1"></div>
    <div class="deco-circle circle2"></div>
    <div class="deco-circle circle3"></div>
    <div class="footer-container">
      <div class="footer-logo">
        <h2>Our<span>Advisor</span></h2>
        <p>
          Secure your future with trusted insurance plans, financial protection, and
          expert guidance designed for your family and dreams.
        </p>
        <div class="socials">
          <a href="https://www.facebook.com/share/1DspaDGaKh/"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.threads.com/@kishaninsurancearchitect"><i class="fab fa-instagram"></i></a>
          <!-- <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a> -->
        </div>
      </div>
      <div class="footer-links">
        <h3>Quick Links</h3>
        <ul>
          <li>
            <a href="index.html"><i class="fas fa-chevron-right fa-xs"></i>Home</a>
          </li>
          <li>
            <a href="#service-s"><i class="fas fa-chevron-right fa-xs"></i>Services</a>
          </li>
          <li>
            <a href="#about-s"><i class="fas fa-chevron-right fa-xs"></i>About Us</a>
          </li>
          <li>
            <a href="#contact-s"><i class="fas fa-chevron-right fa-xs"></i>Contact Us</a>
          </li>
        </ul>
      </div>
      <div class="footer-links">
        <h3>Services</h3>
        <ul>
          <li>
            <p><i class="fas fa-dot-circle fa-xs"></i> Jeevan labh</p>
          </li>
          <li>
            <p><i class="fas fa-dot-circle fa-xs"></i> Pension policy</p>
          </li>
          <li>
            <p><i class="fas fa-dot-circle fa-xs"></i> Home loan</p>
          </li>
          <li>
            <p><i class="fas fa-dot-circle fa-xs"></i> Personal loan</p>
          </li>
        </ul>
      </div>
      <!-- <div class="footer-links newsletter">
        <h3>Newsletter</h3>
        <p>
          Subscribe for latest insurance updates, investment tips, and financial
          news.
        </p>
        <div class="input-box">
          <input type="email" placeholder="Your email address" />
          <button><i class="fas fa-paper-plane"></i></button>
        </div>
      </div> -->
    </div>
    <div class="footer-bottom">
      <p>© 2026 Mishri Advisor. All Rights Reserved.</p>
      <div class="footer-bottom-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms & Conditions</a>
        <a href="#">Support</a>
      </div>
    </div>
  </footer>


  <script src="index.js"></script>


</body>

</html>