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


<!-- Mirrored from themeim.com/demo/flynext/deals.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 10 Aug 2025 02:43:15 GMT -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Lycoming Aviation</title>
    <meta name="description"
        content="Explore the gallery of Lycoming Aviation showcasing our training programs, facilities, and aviation events in Chennai and Salem.">
    <meta name="keywords"
        content="Lycoming Aviation Gallery, Lycoming Aviation Photos, Pilot Training Images, Cabin Crew Training Gallery, Aviation School Chennai, Aviation School Salem, CPL Training India, Flight Simulator Photos">
    <meta name="author" content="Lycoming Aviation">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= BASE_URL ?>gallery">

    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="Gallery | Lycoming Aviation">
    <meta property="og:description"
        content="Discover moments from our aviation training programs, classrooms, aircrafts, and events at Lycoming Aviation.">
    <meta property="og:image" content="<?= BASE_URL ?>assets/images/og-image.jpg">
    <meta property="og:url" content="<?= BASE_URL ?>gallery">
    <meta property="og:type" content="website">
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

    <style>
        .gallery-tabs {
            display: inline-block;
            background: #fff;
            border-radius: 40px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
            padding: 8px 16px;
            overflow: auto !important;
        }

        .gallery-tab-btn {
            border: none;
            background: transparent;
            color: #222;
            font-weight: 600;
            font-size: 1rem;
            padding: 10px 24px;
            border-radius: 30px;
            margin: 0 2px;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
        }

        .gallery-tab-btn.active,
        .gallery-tab-btn:hover {
            background: linear-gradient(313deg, #ac99dc 0%, #ac99dc 41%, #ac99dc 100%);
            color: #fff;
        }
    </style>
</head>

<body>


    <div class="page-wrapper">

<?php include_once 'includes/header.php' ?>

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
        <section class="banner-section inner-banner-section bg-overlay-black bg_img"
            data-background="assets/images/bg/inner-bg.png">
            <div class="container-fluid">
                <div class="row justify-content-center align-items-center">
                    <div class="col-xl-12 text-center">
                        <div class="banner-content">
                            <h1 class="title">Our
                                Gallery</h1>
                            <div class="breadcrumb-area">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="home">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Our
                                            Gallery</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

        <section class="charter-section pt-120 pb-80">
            <div class="container">

<?php
                // Fetch events
                $sql = "SELECT id, eventName, uploadType FROM tbl_event ORDER BY id ASC";
                $result = $database->query($sql);

                $events = [];
                if ($result && $database->num_rows($result) > 0) {
                    while ($row = $database->fetch_array($result)) {
                        $events[] = $row;
                    }
                }
                ?>

                <div class="gallery-tabs mb-5 text-center">
<?php foreach ($events as $index => $event):
                        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $event['eventName'])); ?>
                        <button class="gallery-tab-btn <?= $index == 0 ? 'active' : '' ?>" data-tab="<?= $slug ?>"
                            data-id="<?= $event['id'] ?>" data-type="<?= $event['uploadType'] ?>">
                            <?= htmlspecialchars($event['eventName']) ?>
                        </button>
<?php endforeach; ?>
                </div>


                <div id="gallery-content" class="row">
<?php
                    // Load first event by default
                    if (!empty($events)) {
                        $firstEvent = $events[0];
                        $eventId = $firstEvent['id'];
                        $uploadType = $firstEvent['uploadType'];

                        // Fetch gallery records with title
                        $galleryQuery = "SELECT id, title FROM tbl_gallery WHERE eventid = $eventId AND status='Active'";
                        $galleryRes = $database->query($galleryQuery);

                        if ($galleryRes && $database->num_rows($galleryRes) > 0) {
                            while ($g = $database->fetch_array($galleryRes)) {

                                if ($uploadType === 'Images') {
                                    $imgRes = $database->query("SELECT imageName FROM tbl_gallery_attachement WHERE galleryIdfk = {$g['id']}");
                                    while ($img = $database->fetch_array($imgRes)) {
                    ?>
                                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms" data-category="nature">
                                            <div class="gallery-page__single">
                                                <div class="gallery-page__img" style="min-width: 100%;">
                                                    <img src="<?= IMAGE_BASE_PATH . $img['imageName']; ?>" alt="" style="min-width: 100%;">
                                                    <!--<div class="classabsolute">-->
                                                    <!--    <h4 class="text-black text-center text-lg font-semibold tracking-wide" style="color:black;">-->
                                                    <!--        <?= htmlspecialchars($g['title']); ?>-->
                                                    <!--    </h4>-->
                                                    <!--</div>-->
                                                    <!-- <div class="gallery-page__icon">
                                                        <a class="img-popup" href="<?= IMAGE_BASE_PATH . $img['imageName']; ?>">
                                                            <span class="fa fa-plus"></span>
                                                        </a>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
<?php
                                    }
                                } elseif ($uploadType === 'Youtube Video Link') {
                                    $linkRes = $database->query("SELECT link FROM tbl_gallery_link WHERE galleryId = {$g['id']}");
                                    while ($lnk = $database->fetch_array($linkRes)) {
                                        parse_str(parse_url($lnk['link'], PHP_URL_QUERY), $ytParams);
                                        $ytId = $ytParams['v'] ?? '';
                                    ?>
                                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms" data-category="video">
                                            <div class="gallery-page__single">
                                                <iframe width="100%" height="250" src="https://www.youtube.com/embed/<?= $ytId; ?>"
                                                    frameborder="0" allowfullscreen></iframe>
                                            </div>
                                        </div>
<?php
                                    }
                                }
                            }
                        }
                    }
                    ?>
                </div>

                <script>
                    document.querySelectorAll('.gallery-tab-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            document.querySelectorAll('.gallery-tab-btn').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');

                            let eventId = this.getAttribute('data-id');
                            let uploadType = this.getAttribute('data-type');

                            // Fetch new gallery content via AJAX
                            fetch('gallery_load.php?eventid=' + eventId + '&type=' + encodeURIComponent(uploadType))
                                .then(res => res.text())
                                .then(html => {
                                    document.getElementById('gallery-content').innerHTML = html;

                                    // Re-init the popup for newly loaded content
                                    $('.img-popup').magnificPopup({
                                        type: 'image',
                                        gallery: {
                                            enabled: true
                                        }
                                    });

                                    // Re-init WOW animations if needed
                                    if (typeof WOW !== 'undefined') {
                                        new WOW().init();
                                    }
                                });
                        });
                    });
                </script>


            </div>
        </section>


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


</body>


<!-- Mirrored from themeim.com/demo/flynext/deals.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 10 Aug 2025 02:43:19 GMT -->

</html>