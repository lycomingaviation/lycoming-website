<?php
include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/class.session.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/class.commen.php';

global $database, $db;

?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from themeim.com/demo/flynext/home by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 10 Aug 2025 02:42:04 GMT -->

<head>
    <meta charset="UTF-8" />
    <!-- Basic SEO -->
    <title>Pilot Training in India | DGCA Approved - Lycoming Aviation</title>
    <meta name="description" content="Lycoming Aviation, offers DGCA-approved pilot training in India, including CPL, PPL, and ground classes. Learn from experienced commercial pilots in Chennai, Salem, and Coimbatore. Enroll now.">
    <meta name="keywords" content="Lycoming Aviation, pilot training in India, pilot training Chennai, DGCA approved aviation academy, commercial pilot license course, CPL training India, aviation academy Chennai, Salem pilot training, Coimbatore aviation institute, DGCA pilot training academy">
    <meta name="author" content="Lycoming Aviation">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= BASE_URL ?>">

    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />

    <!-- Open Graph (Facebook, LinkedIn) -->
    <meta property="og:title" content="Pilot Training in India | Lycoming Aviation">
    <meta property="og:description" content="Lycoming Aviation, is a DGCA-approved aviation academy in India offering CPL, PPL, and ground classes led by experienced commercial pilots.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= BASE_URL ?>">
    <meta property="og:image" content="<?= BASE_URL ?>assets/images/og-image.png">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Pilot Training in India | Lycoming Aviation">
    <meta name="twitter:description" content="DGCA-approved pilot training in India from Lycoming Aviation. Chennai, Salem, and Coimbatore.">
    <meta name="twitter:image" content="<?= BASE_URL ?>assets/images/og-image.png">
    <meta name="twitter:site" content="@LycomingAviation">

    <!-- Sitemap -->
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= BASE_URL ?>sitemap.xml">

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="https://www.facebook.com">
    <link rel="dns-prefetch" href="https://www.instagram.com">
    <link rel="dns-prefetch" href="https://www.linkedin.com">
    <link rel="dns-prefetch" href="https://www.twitter.com">


    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- fontawesome css link -->
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <!-- bootstrap css link -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- favicon -->
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <!-- swipper css link -->
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <!-- lightcase css links -->
    <link rel="stylesheet" href="assets/css/lightcase.css">
    <!-- odometer css link -->
    <link rel="stylesheet" href="assets/css/odometer.css">
    <!-- line-awesome-icon css -->
    <link rel="stylesheet" href="assets/css/icomoon.css">
    <!-- line-awesome-icon css -->
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <!-- animate.css -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- aos.css -->
    <link rel="stylesheet" href="assets/css/aos.css">
    <!-- nice select css -->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!-- main style css link -->
    <link rel="stylesheet" href="assets/css/style.css">
  
</head>

<body>


    <div class="page-wrapper">

<?php include_once 'includes/header.php' ?>


        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <section class="banner-section">
            <div class="banner-element" data-aos="fade-left" data-aos-duration="1200">
                <img src="assets/images/element/element-1.png" alt="element">
            </div>
            <div class="banner-element-two">
                <img src="assets/images/element/element-3.png" alt="element">
            </div>
            <div class="banner-element-three">
                <img src="assets/images/element/element-4.png" alt="element">
            </div>
            <div class="banner-element-four">
                <img src="assets/images/element/element-5.png" alt="element">
            </div>
            <div class="banner-social-area">
                <ul class="banner-social">
                    <li><a href="https://www.facebook.com/people/Lycoming-Aviation-Academy/61568844614282/"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://www.instagram.com/lycomingaviation/?igsh=MW5tMHF4NjJ2M3lqcA%3D%3D#"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
            <div class="container-fluid">
                <div class="row justify-content-center align-items-center mb-30-none">
                    <div class="col-xxl-5 col-xl-6 col-lg-12 mb-30">
                        <div class="banner-content" data-aos="fade-right" data-aos-duration="1800">
                            <h2 class="title">Welcome to Lycoming Aviation Academy</h2>
                            <p>To empower the next generation of aviation professionals with the knowledge, skills, and confidence needed to succeed in a competitive global aviation industry — all from a supportive and professional learning environment.</p>
                        </div>
                    </div>
                    <div class="col-xxl-7 col-xl-6 col-lg-6 mb-30">
                        <div class="banner-thumb">
                            <img src="assets/images/element/element-2.png" alt="element">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->








        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Overview
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <div class="overview-section ptb-50">
            <div class="container-fluid">
                <div class="overview-area">
                    <div class="overview-element" data-aos="fade-up" data-aos-duration="1200">
                        <img src="assets/images/element/element-6.png" alt="element">
                    </div>
                    <div class="overview-tab">
                        <nav>
                            <div class="overview-tab-thumb" data-aos="fade-left" data-aos-duration="1200">
                                <img src="assets/images/overview/overview-2.png" alt="overview">
                                <div class="nav-tab-area">
                                    <div class="nav-tab-header">
                                        <span class="sub-title">Events</span>
                                        <h2 class="title">Find the Best Events</h2>
                                    </div>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="private-jet-tab" data-toggle="tab"
                                            data-target="#private-jet" type="button" role="tab"
                                            aria-controls="private-jet" aria-selected="true"><span>01</span> AVIATION EVENT 2024</button>

                                        <button class="nav-link" id="business-jet-tab" data-toggle="tab"
                                            data-target="#business-jet" type="button" role="tab"
                                            aria-controls="business-jet" aria-selected="false"><span>02</span> AVIATION EVENT</button>

                                        <button class="nav-link" id="private-helicopter-tab" data-toggle="tab"
                                            data-target="#private-helicopter" type="button" role="tab"
                                            aria-controls="private-helicopter" aria-selected="false"><span>03</span>
                                            AJK College</button>
                                        <button class="nav-link" id="air-ambulance-tab" data-toggle="tab"
                                            data-target="#air-ambulance" type="button" role="tab"
                                            aria-controls="air-ambulance" aria-selected="false"><span>04</span> EDUCATION Expo</button>
                                    </div>
                                </div>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent" data-aos="fade-right" data-aos-duration="1200">
                            <div class="tab-pane fade show active" id="private-jet" 
                                aria-labelledby="private-jet-tab">
                                <div class="overview-item">
                                    <div class="overview-thumb">
                                        <img src="assets/images/overview/overview-1.png" alt="overview">
                                        <div class="overview-thumb-content">
                                            <h3 class="title"><a href="courses">AVIATION EVENT 2024
                                            </h3>
                                            <p>We are pleased to announce the inaugural aviation event in South India, designed for aspiring pilots, ground staff, cabin crew, Aircraft Maintenance Engineers (AME), Air Traffic Controllers (ATC), and all aviation enthusiasts. </p>
                                        </div>
                                        <div class="overview-btn">
                                                <a href="register" class="custom-btn"><i class="icon-btn-icon-v2"></i>Registe Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="business-jet" role="tabpanel"
                                aria-labelledby="business-jet-tab">
                                <div class="overview-item">
                                    <div class="overview-thumb">
                                        <img src="assets/images/overview/overview-1.png" alt="overview">
                                        <div class="overview-thumb-content">
                                            <h3 class="title"><a href="courses">AVIATION EVENT</a>
                                            </h3>
                                            <p>South India's premier aviation event is here! Join us as we inspire future pilots, ATCs, AMEs, and aviation enthusiasts. Organized by Team Lycoming Pilots. Watch event highlights</p>

                                        </div>
                                        <div class="overview-btn">
                                                <a href="register" class="custom-btn"><i class="icon-btn-icon-v2"></i>Registe Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="private-helicopter" role="tabpanel"
                                aria-labelledby="private-helicopter-tab">
                                <div class="overview-item">
                                    <div class="overview-thumb">
                                        <img src="assets/images/overview/overview-1.png" alt="overview">
                                        <div class="overview-thumb-content">
                                            <h3 class="title"><a href="courses">AJK College</a></h3>
                                            <p>Team Lycoming Aviation is all set to inspire future aviators at AJK College.</p>
                                        </div>
                                        <div class="overview-btn">
                                                <a href="register" class="custom-btn"><i class="icon-btn-icon-v2"></i>Registe Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="air-ambulance" role="tabpanel"
                                aria-labelledby="air-ambulance-tab">
                                <div class="overview-item">
                                    <div class="overview-thumb">
                                        <img src="assets/images/overview/overview-1.png" alt="overview">
                                        <div class="overview-thumb-content">
                                            <h3 class="title"><a href="courses">EDUCATION Expo</a></h3>
                                            <p>Team Lycoming Aviation successfully wrapped up the Education Expo! Inspiring future aviators and guiding them toward exciting aviation careers.</p>
                                        </div>
                                        <div class="overview-btn">
                                                <a href="register" class="custom-btn"><i class="icon-btn-icon-v2"></i>Registe Now</a>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        <!--<div class="overview-section ptb-120">-->
        <!--    <div class="container-fluid">-->
        <!--        <div class="overview-area">-->
        <!--            <div class="overview-element aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">-->
        <!--                <img src="assets/images/element/element-6.png" alt="element">-->
        <!--            </div>-->
        <!--            <div class="overview-tab">-->
        <!--                <nav>-->
        <!--                    <div class="overview-tab-thumb aos-init aos-animate" data-aos="fade-left" data-aos-duration="1200">-->
        <!--                        <img src="assets/images/overview/overview-2.png" alt="overview">-->
        <!--                        <div class="nav-tab-area">-->
        <!--                            <div class="nav-tab-header">-->
        <!--                                <span class="sub-title"><span>#1</span> Private Jet Charter</span>-->
        <!--                                <h2 class="title">Find the Best Service For You</h2>-->
        <!--                            </div>-->
        <!--                            <div class="nav nav-tabs" id="nav-tab" role="tablist">-->
        <!--                                <button class="nav-link" id="private-jet-tab" data-toggle="tab" data-target="#private-jet" type="button" role="tab" aria-controls="private-jet" aria-selected="true"><span>01</span> Private Jet-->
        <!--                                    Charter</button>-->
        <!--                                <button class="nav-link active" id="business-jet-tab" data-toggle="tab" data-target="#business-jet" type="button" role="tab" aria-controls="business-jet" aria-selected="false"><span>02</span> Business-->
        <!--                                    Jet Charter</button>-->
        <!--                                <button class="nav-link" id="private-helicopter-tab" data-toggle="tab" data-target="#private-helicopter" type="button" role="tab" aria-controls="private-helicopter" aria-selected="false"><span>03</span>-->
        <!--                                    Private Helicopter</button>-->
        <!--                                <button class="nav-link" id="air-ambulance-tab" data-toggle="tab" data-target="#air-ambulance" type="button" role="tab" aria-controls="air-ambulance" aria-selected="false"><span>04</span> Air-->
        <!--                                    Ambulance</button>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </nav>-->
        <!--                <div class="tab-content aos-init aos-animate" id="nav-tabContent" data-aos="fade-right" data-aos-duration="1200">-->
        <!--                    <div class="tab-pane fade" id="private-jet" role="tabpanel" aria-labelledby="private-jet-tab">-->
        <!--                        <div class="overview-item">-->
        <!--                            <div class="overview-thumb">-->
        <!--                                <img src="assets/images/overview/overview-1.png" alt="overview">-->
        <!--                                <div class="overview-thumb-content">-->
        <!--                                    <h3 class="title"><a href="service-details.html">Private Jet Charter</a>-->
        <!--                                    </h3>-->
        <!--                                    <p>Trade crowded airports and wasted time for the ease, comfort, and-->
        <!--                                        convenience of travel by private jet.</p>-->
        <!--                                    <div class="overview-btn">-->
        <!--                                        <a href="service-details.html" class="custom-btn"><i class="icon-btn-icon-v2"></i> Book Now</a>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="tab-pane fade show active" id="business-jet" role="tabpanel" aria-labelledby="business-jet-tab">-->
        <!--                        <div class="overview-item">-->
        <!--                            <div class="overview-thumb">-->
        <!--                                <img src="assets/images/overview/overview-1.png" alt="overview">-->
        <!--                                <div class="overview-thumb-content">-->
        <!--                                    <h3 class="title"><a href="service-details.html">Business Jet Charter</a>-->
        <!--                                    </h3>-->
        <!--                                    <p>Trade crowded airports and wasted time for the ease, comfort, and-->
        <!--                                        convenience of travel by private jet.</p>-->
        <!--                                    <div class="overview-btn">-->
        <!--                                        <a href="service-details.html" class="custom-btn"><i class="icon-btn-icon-v2"></i> Book Now</a>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="tab-pane fade" id="private-helicopter" role="tabpanel" aria-labelledby="private-helicopter-tab">-->
        <!--                        <div class="overview-item">-->
        <!--                            <div class="overview-thumb">-->
        <!--                                <img src="assets/images/overview/overview-1.png" alt="overview">-->
        <!--                                <div class="overview-thumb-content">-->
        <!--                                    <h3 class="title"><a href="service-details.html">Private Helicopter</a></h3>-->
        <!--                                    <p>Trade crowded airports and wasted time for the ease, comfort, and-->
        <!--                                        convenience of travel by private jet.</p>-->
        <!--                                    <div class="overview-btn">-->
        <!--                                        <a href="service-details.html" class="custom-btn"><i class="icon-btn-icon-v2"></i> Book Now</a>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="tab-pane fade" id="air-ambulance" role="tabpanel" aria-labelledby="air-ambulance-tab">-->
        <!--                        <div class="overview-item">-->
        <!--                            <div class="overview-thumb">-->
        <!--                                <img src="assets/images/overview/overview-1.png" alt="overview">-->
        <!--                                <div class="overview-thumb-content">-->
        <!--                                    <h3 class="title"><a href="service-details.html">Air Ambulance</a></h3>-->
        <!--                                    <p>Trade crowded airports and wasted time for the ease, comfort, and-->
        <!--                                        convenience of travel by private jet.</p>-->
        <!--                                    <div class="overview-btn">-->
        <!--                                        <a href="service-details.html" class="custom-btn"><i class="icon-btn-icon-v2"></i> Book Now</a>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Overview
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Statistics
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <section class="statistics-section bg-overlay-black ptb-50 bg_img" data-background="assets/images/bg/bg-2.png">
            <div class="container">
                <div class="statistics-area">
                    <div class="row mb-30-none">
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-30">
                            <div class="statistics-item">
                                <div class="statistics-content">
                                    <div class="odo-area">
                                        <h3 class="odo-title odometer" data-odometer-final="95">0</h3>
                                    </div>
                                    <p>Professional Pilots</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-30">
                            <div class="statistics-item">
                                <div class="statistics-content">
                                    <div class="odo-area">
                                        <h3 class="odo-title odometer" data-odometer-final="68">0</h3>
                                    </div>
                                    <p>Jet Airplanes</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-30">
                            <div class="statistics-item">
                                <div class="statistics-content">
                                    <div class="odo-area">
                                        <h3 class="odo-title odometer" data-odometer-final="7">0</h3>
                                    </div>
                                    <p>Training centers across the world</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-30">
                            <div class="statistics-item" data-aos="zoom-in" data-aos-duration="1200">
                                <div class="statistics-content">
                                    <div class="odo-area">
                                        <h3 class="odo-title odometer" data-odometer-final="195">0</h3>
                                    </div>
                                    <p>Directions</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Statistics
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Brand
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

        <div class="brand-section ptb-50">
            <h2 class="text-center">We have tie-up with world-class training
                centres all over the world</h2>
            <div class="container pt-50">

                <div class="row justify-content-center mt-10-none mb-10-none">
                    <div class="col-xl-12 text-center">
                        <div class="brand-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/indian.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/southafrica.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/philippines.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/canada.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/uae.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/australia.png" alt="brand">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand-item">
                                        <img src="assets/images/flags/germany.png" alt="brand">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Brand
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Blog
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <section class="blog-section ptb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-12 text-center">
                        <div class="section-header">
                            <h2 class="section-title">What we Do?</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center mb-30-none">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <img src="assets/images/blog/blog-1.png" alt="blog">
                            </div>
                            <div class="blog-content">

                                <h3 class="title"><a href="ground-class-details">DGCA Ground Classes</a></h3>
                                <p>All airlines are warming up for the next round of hiring,
                                    which is poised to create thousands of new jobs in skilled
                                    trades such as Pilots, Cabin Crews, AMEs, besides a large
                                    number of Ground staff.</p>
                                <div class="blog-btn">
                                    <a href="ground-class-details">Read More <i class="icon-Group-2361 ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <img src="assets/images/blog/blog-2.png" alt="blog">
                            </div>
                            <div class="blog-content">

                                <h3 class="title"><a href="ground-staff-details">Ground staff</a>
                                </h3>
                                <p>Ground staff are essential to smooth airport and airline operations. They handle check-ins, baggage, aircraft guidance, and safety protocols before takeoff and after landing</p>
                                <div class="blog-btn">
                                    <a href="ground-staff-details">Read More <i class="icon-Group-2361 ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <img src="assets/images/blog/blog-3.png" alt="blog">
                            </div>
                            <div class="blog-content">

                                <h3 class="title"><a href="cabin-crew-details">Cabin crew</a></h3>
                                <p>
                                    All airlines are warming up for the next round of hiring, which is
                                    poised to create thousands of new jobs in skilled trades such as pilots
                                    , cabin crew, aircraft maintenance engineers besides a large number
                                    of ground staff.</p>
                                <div class="blog-btn">
                                    <a href="cabin-crew-details">Read More <i class="icon-Group-2361 ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <img src="assets/images/blog/computer.jpg" alt="blog">
                            </div>
                            <div class="blog-content">

                                <h3 class="title"><a href="computer-number">Computer Number</a></h3>
                                <p>The Computer Number is a unique ID issued by the DGCA in India to pilots and aspiring pilots. It is a mandatory requirement for appearing in DGCA exams and obtaining a CPL or other aviation-related licenses.</p>
                                <div class="blog-btn">
                                    <a href="computer-number">Read More <i class="icon-Group-2361 ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Blog
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Feature
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <!--<section class="feature-section page-wrapper-two ptb-50">-->
        <!--    <div class="container">-->
        <!--        <div class="row justify-content-center">-->
        <!--            <div class="col-xl-12 text-center">-->
        <!--                <div class="section-header">-->
        <!--                    <h2 class="section-title">From Hangar to Horizon:-->
        <!--                        Student Stories</h2>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="feature-area">-->
        <!--            <div class="row justify-content-center m-0">-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-world-svgrepo-com"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">NEPOLEON M</h3>-->
        <!--                            <p>Lycoming Aviation Academy in Salem is a great place to pursue your pilot dreams. The team includes experienced pilots (Sai, Manoj, Imran, Salauddin), instructors, and ground staff.</p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-money-svgrepo-com-1"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">VIJAY M</h3>-->
        <!--                            <p>Top-notch training with experienced pilots and a welcoming environment. Computer numbers are processed easily, ensuring a smooth journey for aspiring aviation professionals!-->

        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-briefcase"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">MANJUNITHY M</h3>-->
        <!--                            <p>Lycoming Aviation Academy is a great place to learn and build a strong foundation for a career in aviation. With experienced pilots, skilled instructors, and dedicated ground staff, the academy offers a supportive environment for aspiring pilots.</p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-note"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">KAVIYA RAMESH</h3>-->
        <!--                            <p>Great place to start my career..-->

        <!--                                Its very helpful for those who are eagerly looking forward to start their career as cabin crew, pilot, etc..-->

        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-job-announcement"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">SRIKANTH HBK</h3>-->
        <!--                            <p>Nice gesture good courtesy excellent coaching humble n respectful staffs</p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 p-0">-->
        <!--                    <div class="feature-item">-->
        <!--                        <div class="feature-icon">-->
        <!--                            <i class="icon-coolest-job"></i>-->
        <!--                        </div>-->
        <!--                        <div class="feature-content">-->
        <!--                            <h3 class="title">HARI HARAN</h3>-->
        <!--                            <p>Hi, This institution are very helpful to grow up our education and careers...</p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Feature
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Client
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~--><section class="client-section ptb-50 bg_img" data-background="assets/images/bg/bg-5.png">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-xl-12 text-center">
                <div class="section-header">
                    <span class="sub-title"><span>Testimonial</span></span>
                    <h2 class="section-title">Our Customer Feedback</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-12">
                <div class="client-slider-two">
                    <div class="swiper-wrapper">
<?php
                        $sql = "SELECT * FROM `" . TBL_TESTIMONIAL . "` ORDER BY id DESC";
                        $result = $database->query($sql);

                        if ($database->num_rows($result) > 0) {
                            while ($row = $database->fetch_array($result)) {
                                $imagePath = !empty($row['imageName']) 
                                             ? BASE_URL . "api/uploads/" . $row['imageName'] 
                                             : "assets/images/user.png"; // fallback user image
                        ?>
                        <!-- Single Testimonial -->
                        <div class="swiper-slide">
                            <div class="client-item">
                                <div class="client-quote">
                                    <i class="icon-quote"></i>
                                </div>
                                <div class="client-content">
                                    <p><?= htmlspecialchars($row['description']); ?></p>
                                </div>
                                <div class="client-footer">
                                    <div class="client-post-meta">
                                        <div class="user-thumb">
                                            <img src="<?= $imagePath ?>" alt="user">
                                        </div>
                                        <span class="name"><?= htmlspecialchars($row['name']); ?></span>
                                    </div>
<?php if (!empty($row['rating'])): ?>
                                    <span class="ratings">
<?php
                                        $rating = (int)$row['rating'];
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $rating) {
                                                echo '<i class="fas fa-star active"></i>';
                                            } else {
                                                echo '<i class="fas fa-star"></i>';
                                            }
                                        }
                                        ?>
                                    </span>
<?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
<?php
                            }
                        } else {
                            echo "<p class='text-center'>No Testimonials Found</p>";
                        }
                        ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Client
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Footer
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<?php include 'includes/footer.php'; ?>

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Footer
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    </div>




    <!-- jquery -->
    <script src="assets/js/jquery.js"></script>
    <!-- bootstrap js -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- swipper js -->
    <script src="assets/js/swiper.min.js"></script>
    <!-- lightcase js-->
    <script src="assets/js/lightcase.js"></script>
    <!-- odometer js -->
    <script src="assets/js/odometer.min.js"></script>
    <!-- viewport js -->
    <script src="assets/js/viewport.jquery.js"></script>
    <!-- progress js -->
    <script src="assets/js/circle-progress.min.js"></script>
    <!-- aos js file -->
    <script src="assets/js/aos.js"></script>
    <!-- nice select js -->
    <script src="assets/js/jquery.nice-select.js"></script>
    <!-- main -->
    <script src="assets/js/main.js"></script>


<?php include_once 'includes/event-modal.php'; ?>
</body>


<!-- Mirrored from themeim.com/demo/flynext/home by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 10 Aug 2025 02:42:34 GMT -->

</html>