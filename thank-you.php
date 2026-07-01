<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Thank You | 13 Melbourne Airport Taxi</title>

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/line-awesome.min.css">
    <link rel="stylesheet" href="assets/css/keyframe-animation.css">
    <link rel="stylesheet" href="assets/css/jquery.datetimepicker.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/venobox.min.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/elements.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/slider.css">
    <link rel="stylesheet" href="assets/css/blog.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href='https://fonts.googleapis.com/css?family=Space Grotesk' rel='stylesheet'>
</head>

<body>

    <!-- Header Start -->
    <header class="main-header">
        <?php
        require_once('header.php')
            ?>

        <!-- Header End-->
        <div class="nav-menu-wrapper">
            <!-- Navbar Start -->
            <?php
            require_once('nav-bar.php')
                ?>
            <!-- Navbar End -->
        </div>

    </header>
    <!-- Header End -->

    <!--/.popupsearch-box-->
    <div id="searchbox-overlay"></div>
    <div id="popup-sidebox" class="popup-sidebox">
        <?php
        require_once('side-popup.php')
            ?>
    </div>
    <!--/.popup-sidebox-->
    <div id="sidebox-overlay"></div>

    <section class="page-header">
        <div class="page-header-shape"></div>
        <div class="container">
            <div class="page-header-info">
                <h4>Thank You</h4>
                <!-- <h2>Feel your journey <br> with <span>Ridek!</span></h2> -->
                <!-- <p>Everything your taxi business <br>needs is already here! </p> -->
            </div>
        </div>
    </section>
    <!--/.page-header-->

    <section class="service-details bg-grey padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 sm-padding">
                    <div class="service-details-info" style="text-align:center;">
                        <?php
                        if (isset($_GET['id'])) {
                            $a = base64_decode($_GET['id']);
                            echo "<h2>Thank You, $a!</h2>";
                            echo ' <h3><i class="far fa-check-circle" style="color:#fad52e; padding-left:20px;"></i> <span style="padding-left:5px;">Booking Received</span> </h3>';
                            echo "<p style='text-align:center;'>Thank you for booking with us! We have received and confirmed your booking inquiry. Our team will contact you shortly</p>";
                        } else {
                            echo "<h1>Thank You!</h1>";
                            echo "<p>Your booking was successful. We will contact you shortly.</p>";
                        }
                        ?>


                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--/.service-details-->
    <footer class="footer-section">

        <!-- Call Now Start -->
        <?php
        require_once('call-now.php')
            ?>
        <!-- Call Now End -->

        <!-- Footer Top  Start-->
        <?php
        include('footer-top.php')
            ?>
        <!-- Footer Top End -->
        <div class="copyright-wrap">
            <!-- Footer Bottom  start-->
            <?php
            require_once('footer-bottom.php')
                ?>

            <!-- footer bottom end -->
        </div>

    </footer>
    <!--/.footer-section-->

    <div id="scrollup">
        <button id="scroll-top" class="scroll-to-top">
            <i class="las la-arrow-up"></i>
        </button>
    </div>
    <!--scrollup-->


    <!--/.dl-cursor-->

    <!--jQuery Lib-->
    <script src="assets/js/vendor/jquary-3.6.0.min.js"></script>
    <script src="assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>
    <script src="assets/js/vendor/jquery.ajaxchimp.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>
    <script src="assets/js/vendor/popper.min.js"></script>
    <script src="assets/js/vendor/swiper.min.js"></script>
    <script src="assets/js/vendor/jquery.datetimepicker.full.js"></script>
    <script src="assets/js/vendor/jquery.nice-select.min.js"></script>
    <script src="assets/js/vendor/venobox.min.js"></script>
    <script src="assets/js/vendor/smooth-scroll.js"></script>
    <script src="assets/js/vendor/wow.min.js"></script>
    <script src="assets/js/main.js"></script>


    <script>
        // Redirect to the home page after 5 seconds
        setTimeout(function () {
            window.location.href = 'index.php';
        }, 5000);
    </script>
</body>

</html>