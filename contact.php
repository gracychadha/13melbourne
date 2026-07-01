<?php
require("admin/db/config.php");

session_start();

$registrationSuccessMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($first_name && $last_name && $email && $phone && $message) {
        $new_first_name = mysqli_real_escape_string($db, htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8'));
        $new_last_name = mysqli_real_escape_string($db, htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8'));
        $new_email = mysqli_real_escape_string($db, htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
        $new_phone = mysqli_real_escape_string($db, htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'));
        // $new_subject = mysqli_real_escape_string($db, htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'));
        $new_message = mysqli_real_escape_string($db, htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

        $insertQuery = "INSERT INTO contact_us (first_name,last_name, email, phone, message) VALUES ('$new_first_name', '$new_last_name', '$new_email', '$new_phone', '$new_message')";

        if ($db->query($insertQuery) === TRUE) {
            $_SESSION['registrationSuccessMessage'] = "<strong>Cheers!</strong> for reaching out! We've got your message and will be in touch ASAP. Stay tuned!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $errorMessage = "Error: " . $insertQuery . "<br>" . $db->error;
        }
    } else {
        $errorMessage = "Please fill in all fields correctly.";
    }
}

$registrationSuccessMessage = isset($_SESSION['registrationSuccessMessage']) ? $_SESSION['registrationSuccessMessage'] : '';
unset($_SESSION['registrationSuccessMessage']);
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Contact Us | 13 Melbourne Airport Taxi</title>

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
    <link rel="canonical" href="https://13melbourneairporttaxi.com/contact.php" />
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
                <h4>Contact Us</h4>
                <!-- <h2>Feel your journey <br> with <span>Ridek!</span></h2> -->
                <!-- <p>Everything your taxi business <br>needs is already here! </p> -->
            </div>
        </div>
    </section>


    <section class="contact-section bd-bottom padding">
        <div class="map"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-details-wrap">
                        <div class="contact-title">
                            <h2>Have Any <span>Questions?</span></h2>
                            <p style="text-align:justify;"> We're always happy to assist! Whether you need help more
                                information, or just want to share your thoughts, feel free to reach out. Our team is
                                ready to provide you with the support you need-fast and easy. </p>
                        </div>
                        <ul class="contact-details">
                            <li><i class="fas fa-map-marker-alt"></i><span style="color:#222;">45 Direction, Drive
                                    Tarneit, 3029 Victoria </span></li>
                            <li><i class="fas fa-envelope"></i><a
                                    href="mailto:info@bookcabsmelbourne.com">info@bookcabsmelbourne.com
                                </a></li>
                            <li><i class="fas fa-phone-volume"></i><a href="tel:+61 481003690">+61 481003690</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-form">
                        <!-- Display success or error message -->
                        <?php if ($registrationSuccessMessage): ?>
                            <div class="alert alert-success"><?php echo $registrationSuccessMessage; ?></div>
                        <?php endif; ?>
                        <?php if ($errorMessage): ?>
                            <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
                        <?php endif; ?>

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="" class="form-horizontal">
                            <div class="contact-title">

                                <h2>Get in Touch With Us <span></span></h2>
                            </div>
                            <div class="contact-form-group">
                                <div class="form-field">

                                    <input type="text" id="firstname" name="first_name" class="form-control"
                                        placeholder="First Name" required>

                                </div>
                                <div class="form-field">
                                    <input type="text" id="lastname" name="last_name" class="form-control"
                                        placeholder="Last Name" required>
                                </div>
                                <div class="form-field">
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="Enter Email" required>
                                </div>
                                <div class="form-field">
                                    <!-- <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone Number" required> -->

                                    <input name="phone" class="form-control"
                                        title="Please enter a valid phone number (10 digits, starting with 6, 7, 8, or 9)"
                                        placeholder="Enter Mobile" required="required">
                                </div>
                                <div class="form-field message">
                                    <textarea id="message" name="message" cols="30" rows="4" class="form-control"
                                        placeholder="Message"></textarea>
                                </div>
                                <div class="form-field">
                                    <button id="submit" class="default-btn" type="submit">Send Message</button>
                                </div>
                            </div>
                            <div id="form-messages" class="alert" role="alert"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/.contact-section-->

    <div class="map-wrapper pt-90">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.4156456803767!2d144.6702939746406!3d-37.827154234801355!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad68eeb73ae920f%3A0x1b6f315f01fe83b5!2s45%20Direction%20Dr%2C%20Tarneit%20VIC%203029%2C%20Australia!5e0!3m2!1sen!2sin!4v1733383087878!5m2!1sen!2sin"
            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div><!-- /#google-map -->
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
    <script src="assets/js/contact.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>