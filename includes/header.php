
<style>
        @media (min-width: 992px) {
    .navbar-expand-lg .navbar-collapse {
        min-width: 1000px;}}

    /* Loader */
    .loader {
      width: 150vw;
      height: 100%;
      position: absolute;
      top: 0;
      left: -150vw;
      z-index: 2;
    }

    .txt {
      font-family: tahoma;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%,-50%);
      font-size: 5rem;
      color: black;
      font-weight: bold;
      z-index: 1;
    }

    .ap {
      width: 200px;
      height: 200px;
      display: inline-block;
      position: absolute;
      top: 50%;
      right: -50px;
      transform: rotate(90deg) translateY(-50%);
      transform-origin: top;
    }

    .tr {
      width: 0;
      height: 0;
      border-top: 50vh solid transparent;
      border-left: 50vw solid white;
      border-bottom: 50vh solid transparent;
      position: absolute;
      top: 50%;
      right: 0;
      transform: translateY(-50%);
    }

    .bx {
      width: 100vw;
      height: 100vh;
      background: white;
      position: absolute;
      top: 50%;
      left: 0;
      transform: translateY(-50%);
    }
    
    </style>
  <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Preloader
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <!--<div class="preloader">-->
    <!--        <svg class="svg-loader" xmlns="http://www.w3.org/2000/svg" width="230" height="230">-->
    <!--            <path class="loader__path"-->
    <!--                d="M86.429 40c63.616-20.04 101.511 25.08 107.265 61.93 6.487 41.54-18.593 76.99-50.6 87.643-59.46 19.791-101.262-23.577-107.142-62.616C29.398 83.441 59.945 48.343 86.43 40z"-->
    <!--                fill="none" stroke="#0099cc" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"-->
    <!--                stroke-dasharray="10 10 10 10 10 10 10 432" stroke-dashoffset="77" />-->
    <!--            <path class="loader__plane"-->
    <!--                d="M141.493 37.93c-1.087-.927-2.942-2.002-4.32-2.501-2.259-.824-3.252-.955-9.293-1.172-4.017-.146-5.197-.23-5.47-.37-.766-.407-1.526-1.448-7.114-9.773-4.8-7.145-5.344-7.914-6.327-8.976-1.214-1.306-1.396-1.378-3.79-1.473-1.036-.04-2-.043-2.153-.002-.353.1-.87.586-1 .952-.139.399-.076.71.431 2.22.241.72 1.029 3.386 1.742 5.918 1.644 5.844 2.378 8.343 2.863 9.705.206.601.33 1.1.275 1.125-.24.097-10.56 1.066-11.014 1.032a3.532 3.532 0 0 1-1.002-.276l-.487-.246-2.044-2.613c-2.234-2.87-2.228-2.864-3.35-3.309-.717-.287-2.82-.386-3.276-.163-.457.237-.727.644-.737 1.152-.018.39.167.805 1.916 4.373 1.06 2.166 1.964 4.083 1.998 4.27.04.179.004.521-.076.75-.093.228-1.109 2.064-2.269 4.088-1.921 3.34-2.11 3.711-2.123 4.107-.008.25.061.557.168.725.328.512.72.644 1.966.676 1.32.029 2.352-.236 3.05-.762.222-.171 1.275-1.313 2.412-2.611 1.918-2.185 2.048-2.32 2.45-2.505.241-.111.601-.232.82-.271.267-.058 2.213.201 5.912.8 3.036.48 5.525.894 5.518.914 0 .026-.121.306-.27.638-.54 1.198-1.515 3.842-3.35 9.021-1.029 2.913-2.107 5.897-2.4 6.62-.703 1.748-.725 1.833-.594 2.286.137.46.45.833.872 1.012.41.177 3.823.24 4.37.085.852-.25 1.44-.688 2.312-1.724 1.166-1.39 3.169-3.948 6.771-8.661 5.8-7.583 6.561-8.49 7.387-8.702.233-.065 2.828-.056 5.784.011 5.827.138 6.64.09 8.62-.5 2.24-.67 4.035-1.65 5.517-3.016 1.136-1.054 1.135-1.014.207-1.962-.357-.38-.767-.777-.902-.893z"-->
    <!--                fill="#000033" /></svg>-->
    <!--    </div>-->
    <div class="preloader">
  <!--<div class="txt">Loading...</div>-->
  <div class="loader" id="loader">
    <div class="ap">
      <!--<svg xmlns="http://www.w3.org/2000/svg" height="48" width="48" viewBox="0 0 24 24" fill="currentColor" color="#000033">-->
      <!--  <path d="M22 16v-2l-8.5-5V3.5c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5V9L2 14v2l8.5-2.5V19L8 20.5V22l4-1 4 1v-1.5L13.5 19v-5.5L22 16z" />-->
      <!--</svg>-->
      <img src="assets/images/plane.png" alt="plane">
    </div>
    <div class="tr"></div>
    <div class="bx"></div>
  </div>
</div>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Preloader
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Header
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    
<!-- Premium Scrolling Ticker -->
<style>
    .event-ticker-wrapper {
        width: 100%;
        background: #6a3de8;
        color: #fff;
        height: 40px; /* Fixed height for predictable offset */
        display: flex;
        align-items: center;
        overflow: hidden;
        position: relative;
        z-index: 1001;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .ticker-content {
        display: flex;
        white-space: nowrap;
        animation: ticker 30s linear infinite;
        align-items: center;
    }
    .ticker-item {
        padding-right: 50px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .ticker-item i {
        color: #ffcc00;
        font-size: 16px;
    }
    @keyframes ticker {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    /* Adjust header section to be below the ticker */
    .header-section {
        top: 40px !important; /* Height of the ticker */
    }
    
    @media (max-width: 991px) {
        .event-ticker-wrapper {
            height: 35px;
            font-size: 11px;
        }
        .header-section {
            top: 35px !important;
        }
    }
</style>

<div class="event-ticker-wrapper">
    <div class="ticker-content">
        <div class="ticker-item"><i class="fas fa-plane"></i> Join the Aviation Seminar 2026 in Chennai on 12th April 2026!</div>
        <div class="ticker-item"><i class="fas fa-ticket-alt"></i> Limited seats available – Book your ticket now for only Rs 299!</div>
        <div class="ticker-item"><i class="fas fa-star"></i> Empower your aviation career with Lycoming Aviation Academy!</div>
        <!-- Duplicate for seamless loop -->
        <div class="ticker-item"><i class="fas fa-plane"></i> Join the Aviation Seminar 2026 in Chennai on 12th April 2026!</div>
        <div class="ticker-item"><i class="fas fa-ticket-alt"></i> Limited seats available – Book your ticket now for only Rs 299!</div>
        <div class="ticker-item"><i class="fas fa-star"></i> Empower your aviation career with Lycoming Aviation Academy!</div>
    </div>
</div>

<header class="header-section header-section-one">
    <div class="header">
                <div class="header-bottom-area">
                    <div class="container-fluid">
                        <div class="header-menu-content">
                            <nav class="navbar navbar-expand-lg p-0">
                                <a class="site-logo site-title custom-logo" href="home"><img src="assets/images/logo-light.png"
                                        alt="site-logo"></a>
                                <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse"
                                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="fas fa-bars"></span>
                                </button>
                                <div class="collapse navbar-collapse custome-header" id="navbarSupportedContent">
                                    <ul class="navbar-nav main-menu ml-auto">
                                        <li><a href="home">Home</a></li>
                                        <li><a href="about">About Us</a></li>
                                        <li><a href="courses">Courses</a></li>
                                        <li><a href="gallery">Gallery</a></li>
                                        <li><a href="contact">Contact Us</a></li>
                                        <li><a href="event-registration">Event Registration</a></li>
                                    </ul>
                                    <div class="header-right">
                                        <div class="search-bar d-none d-lg-block">
                                            <!-- <a href="#0"><i class="fas fa-search"></i></a> -->
                                            <div class="header-top-search-area">
                                                <form class="header-search-form"
                                                    action="https://gamblingscript.com/search" method="GET">
                                                    <!-- <input type="search" name="keyword" id="header_search"
                                                        placeholder="Search Product...">
                                                    <button class="header-search-btn"><i
                                                            class="fas fa-search"></i></button> -->
                                                </form>
                                            </div>
                                        </div>
                                        <div class="header-action-area">
                                            <a href="register" class="action-btn two"><i
                                                    class="icon-btn-icon"></i></a>
                                            <div class="header-action">
                                                <a href="register" class="btn--base"><i
                                                        class="icon-btn-icon"></i> Register Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Header
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

       <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Scroll-To-Top
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <a href="#" class="scrollToTop">
            <i class="las la-dot-circle"></i>
            <span>Top</span>
        </a>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Scroll-To-Top
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
  let tl = gsap.timeline({
    onComplete: contentShow,
  });

  // Animate plane left -> right
  tl.fromTo(".ap",
    { x: -100 }, // start off-screen left
    { x: window.innerWidth + 100, duration: 2, ease: "power2.inOut" }
  );

  // Animate loader background at same time
  tl.to("#loader", {
    x: "100%",
    duration: 2,
    ease: "power2.in",
  }, "<");

  // Fade out "Loading..." text
  tl.to(".txt", {
    opacity: 0,
    duration: 1,
  }, "-=2");

  function contentShow() {
    gsap.set(".preloader", { display: "none" });
    gsap.set("#page-wrapper", { display: "block" });
    gsap.fromTo("#page-wrapper", { opacity: 0 }, { opacity: 1, duration: 1 });
  }
</script>

