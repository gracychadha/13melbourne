<?php
session_start();
require_once('admin/db/config.php');
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$registrationSuccessMessage = "";
$errorMessage = "";

// Google reCAPTCHA Verification
if (isset($_POST['g-recaptcha-response'])) {
    $recaptcha = $_POST['g-recaptcha-response'];
    // Fetch the secret key from the database
    $query2 = "SELECT secret_key FROM google_captcha";
    $result2 = mysqli_query($db, $query2);
    if ($result2) {
        $row2 = mysqli_fetch_assoc($result2);
        $secret_key = $row2['secret_key'];
    } else {
        die("Error fetching secret key: " . mysqli_error($db));
    }
    // Verify reCAPTCHA
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
        . $secret_key . '&response=' . $recaptcha;
    $response = file_get_contents($url);
    $response = json_decode($response);
    // Check the Google response
    if ($response && $response->success == true) {
        $msg = "Google reCAPTCHA verified";
    } else {
        $msg = "Error in Google reCAPTCHA verification";
    }
} else {
    $msg = "reCAPTCHA not submitted.";
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passenger_name = $_POST['passenger_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $vehicle = $_POST['vehicle'] ?? '';
    $total_passenger = $_POST['total_passenger'] ?? '';
    $pick_up = $_POST['pick_up'] ?? '';
    $drop_off = $_POST['drop_off'] ?? '';
    $book_date = $_POST['book_date'] ?? '';
    $book_time = $_POST['book_time'] ?? '';

    $pickup_lat = $_POST['pickup_lat'] ?? '';
    $pickup_lng = $_POST['pickup_lng'] ?? '';
    $drop_lat = $_POST['drop_lat'] ?? '';
    $drop_lng = $_POST['drop_lng'] ?? '';

    if (!empty($book_time)) {
        $time_12hr = date("h:i A", strtotime($book_time)); // convert 24-hour -> 12-hour
    } else {
        $time_12hr = "";
    }
    $message = $_POST['message'] ?? '';

    // Check if the required fields are filled (excluding the optional message field)
    if ($passenger_name && $email && $mobile && $vehicle && $total_passenger && $pick_up && $drop_off && $book_date && $book_time) {
        $new_passenger_name = mysqli_real_escape_string($db, htmlspecialchars($passenger_name, ENT_QUOTES, 'UTF-8'));
        $new_email = mysqli_real_escape_string($db, htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
        $new_phone = mysqli_real_escape_string($db, htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8'));
        $new_vehicle = mysqli_real_escape_string($db, htmlspecialchars($vehicle, ENT_QUOTES, 'UTF-8'));
        $new_total_passenger = mysqli_real_escape_string($db, htmlspecialchars($total_passenger, ENT_QUOTES, 'UTF-8'));
        $new_pick_up = mysqli_real_escape_string($db, htmlspecialchars($pick_up, ENT_QUOTES, 'UTF-8'));
        $new_drop_off = mysqli_real_escape_string($db, htmlspecialchars($drop_off, ENT_QUOTES, 'UTF-8'));
        $new_book_date = mysqli_real_escape_string($db, htmlspecialchars($book_date, ENT_QUOTES, 'UTF-8'));
        $new_book_time = mysqli_real_escape_string($db, htmlspecialchars($time_12hr, ENT_QUOTES, 'UTF-8'));

        $pickup_lat = mysqli_real_escape_string($db, $pickup_lat);
        $pickup_lng = mysqli_real_escape_string($db, $pickup_lng);
        $drop_lat = mysqli_real_escape_string($db, $drop_lat);
        $drop_lng = mysqli_real_escape_string($db, $drop_lng);

        // Check if a message was provided, and sanitize it if so
        $new_message = '';
        if ($message) {
            $new_message = mysqli_real_escape_string($db, htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        }

        // Prepare the SQL query: include 'message' only if it is not empty
        $insertQuery = "INSERT INTO tour_booking (
  passenger_name, email, mobile, vehicle, total_passenger,
  pick_up, drop_off, book_date, book_time,
  pickup_lat, pickup_lng, drop_lat, drop_lng
)
VALUES (
  '$new_passenger_name', '$new_email', '$new_phone', '$new_vehicle',
  '$new_total_passenger', '$new_pick_up', '$new_drop_off',
  '$new_book_date', '$new_book_time',
  '$pickup_lat', '$pickup_lng', '$drop_lat', '$drop_lng'
)
";

        if ($db->query($insertQuery) === TRUE) {
            $_SESSION['registrationSuccessMessage'] = "<strong>Cheers!</strong> for reaching out! We've got your message and will be in touch ASAP. Stay tuned!";


        } else {
            $errorMessage = "Database Error: " . $db->error;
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
    <meta name="description"
        content="Experience the Best Cab Service in Melbourne with Book Cabs Melbourne. Enjoy reliable, comfortable, and affordable transportation to Melbourne Airport.">
    <meta name="author" content="">
    <meta name="robots" content="index, follow">
    <meta name="keywords"
        content="best cab service in Melbourne, best taxi service melbourne, best taxi in melbourne, taxi to melbourne airport, corporate taxi services melbourne" />

    <title>Best Cab Service in Melbourne | Book Cabs Melbourne</title>

    <meta property="og:title" content="Book Cabs Melbourne | Best Cab Service in Melbourne" />
    <meta property="og:site_name" content="Book Cabs Melbourne">
    <meta property="og:url" content="https://13melbourneairporttaxi.com/">
    <meta property="og:description"
        content="Book Cabs Melbourne, the best cab service in Melbourne, offers reliable, affordable, and comfortable airport transfers with professional drivers." />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="https://13melbourneairporttaxi.com/assets/img/home-image/taxi-car.png" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Book Cabs Melbourne | Best Cab Service in Melbourne">
    <meta name="twitter:description"
        content="Book Cabs Melbourne, the best cab service in Melbourne, offers reliable, affordable, and comfortable airport transfers with professional drivers.">
    <meta name="twitter:image" content="https://13melbourneairporttaxi.com/assets/img/home-image/taxi-car.png">
    <meta name="twitter:url" content="https://13melbourneairporttaxi.com/">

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <link rel="canonical" href="https://13melbourneairporttaxi.com" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="dns-prefetch" href="//fonts.gstatic.com" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
    <link href='https://fonts.googleapis.com/css?family=Space Grotesk' rel='stylesheet'>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.21/jquery.datetimepicker.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.21/jquery.datetimepicker.full.min.js"></script>

    <!-- Include Flatpickr JS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- Toast -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <style>
        .iti {
            width: 100%;
        }

        .taxi-strip {
            width: 100%;
            height: 20px;
            background: repeating-linear-gradient(90deg,
                    #f6d221 0,
                    #f6d221 20px,
                    #000 20px,
                    #000 40px);
        }

        .taxi-strip1 {
            width: 100%;
            height: 20px;
            background: repeating-linear-gradient(90deg,
                    #000 0,
                    #000 20px,
                    #f6d221 20px,
                    #f6d221 40px);
        }
    </style>
    <!-- schema of seo -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "LocalBusiness",
            "name": "Book Cabs Melbourne",
            "url": "https://13melbourneairporttaxi.com/",
            "logo": "https://13melbourneairporttaxi.com/assets/img/logo/13-melbourne-taxi-logo.svg",
            "image": "https://13melbourneairporttaxi.com/assets/img/banner/airport-taxi-banner.jpg",
            "description": "Reliable taxi services in Melbourne with affordable pricing and fast service.",
            "telephone": "+61410810385",
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 37.7577,
                "longitude": 144.6980
            },
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Tarneit",
                "addressRegion": "VIC",
                "streetAddress": "45 Direction, Drive Tarneit",
                "postalCode": "3029",
                "addressCountry": "AU"
            },
            "openingHours": [
                "24/7"
            ]
        }
    </script>


    <!-- Google Tag Manager -->
    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-P92B8ZKS');
    </script>
    <!-- End Google Tag Manager -->
</head>

<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P92B8ZKS" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    <?php if (isset($_SESSION['success'])) { ?>
        <script>
            const notyf = new Notyf({
                position: {
                    x: 'center',
                    y: 'top'
                },
                types: [
                    {
                        type: 'success',
                        background: '#4dc76f', // Change background color
                        textColor: '#FFFFFF',  // Change text color
                        dismissible: false,
                        duration: 3000
                    }
                ]
            });
            notyf.success("<?php echo $_SESSION['success']; ?>");
        </script>
        <?php
        unset($_SESSION['success']);
        ?>
    <?php } ?>

    <?php if (isset($_SESSION['error'])) { ?>
        <script>
            const notyf = new Notyf({
                position: {
                    x: 'center',
                    y: 'top'
                },
                types: [
                    {
                        type: 'error',
                        background: '#ff1916',
                        textColor: '#FFFFFF',
                        dismissible: false,
                        duration: 3000
                    }
                ]
            });
            notyf.error("<?php echo $_SESSION['error']; ?>");
        </script>
        <?php
        unset($_SESSION['error']);
        ?>
    <?php } ?>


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

    <div class="slider-section">
        <div class="main-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="slider-img"><img src="assets/img/slider/Slider1.jpg" alt="img" class="kenburns"
                            style="animation-duration: 12000ms; "></div>
                    <div class="car-holder">
                        <img src="assets/img/home-image/taxi-car.png" alt="car" data-animation="car-animation"
                            data-duration="1.5s">
                        <div class="shape">
                            <div data-animation="slide-in-bottom" data-duration="1.5s" data-delay="0.3s"></div>
                            <div data-animation="fade-in" data-duration="1.5s" data-delay="0.2s"></div>
                            <div data-animation="slide-in-top" data-duration="1.5s" data-delay="0.5s"></div>
                        </div>
                    </div>
                    <div class="slider-content-wrap d-flex align-items-center text-left">
                        <div class="container">
                            <div class="slider-content">
                                <div class="slider-caption medium">
                                    <div class="inner-layer">
                                        <h6 class="hero-sub-title wow fadeInUp" data-wow-delay=".25s"
                                            style="visibility: visible; animation-delay: 0.25s; animation-name: fadeInUp;">
                                            <span style="color:#fad522; font-size:60px;"> BOOK </span>INSTANT CABS
                                            <br> <span align="center" style="color:#ffffff;">& ARRIVE ON TIME
                                            </span>

                                        </h6>
                                    </div>
                                </div>
                                <div class="slider-caption big">
                                    <div class="inner-layer">
                                        <div data-animation="fade-in-bottom" data-delay="0.5s">BOOK <span
                                                id="heading-line">TAXI</span><br>ANYTIME, ANYWHERE



                                        </div>
                                    </div>
                                </div>

                                <div class="slider-btn">
                                    <a href="book-now.php"
                                        style="animation-delay: 0.9s;border-radius: 40px;padding: 15px 22px 15px 22px; font-weight:700; font-size:16px;"
                                        class="default-btn" data-animation="fade-in-bottom" data-delay="0.9s">Book Now
                                        &nbsp; <i class="fas fa-arrow-right"></i></a>
                                    <a href="tel:+61410810385"
                                        style="animation-delay: 0.9s;border-radius: 40px;padding: 15px 22px 15px 22px; font-weight:700; font-size:16px; margin-left:10px;"
                                        class="default-btn" data-animation="fade-in-bottom" data-delay="0.9s">Call Us
                                        &nbsp; <i class="fas fa-arrow-right"></i></a>

                                </div>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="slider-img"><img src="assets/img/slider/Slider2.jpg" alt="img" class="kenburns"
                            style="animation-duration: 12000ms; "></div>
                    <div class="car-holder">
                        <img src="assets/img/home-image/taxi-car.png" alt="car" data-animation="car-animation"
                            data-duration="1.5s">
                        <div class="shape">
                            <div data-animation="slide-in-bottom" data-duration="1.5s" data-delay="0.3s"></div>
                            <div data-animation="fade-in" data-duration="1.5s" data-delay="0.2s"></div>
                            <div data-animation="slide-in-top" data-duration="1.5s" data-delay="0.5s"></div>
                        </div>
                    </div>
                    <div class="slider-content-wrap d-flex align-items-center text-left">
                        <div class="container">
                            <div class="slider-content">
                                <div class="slider-caption medium">
                                    <div class="inner-layer">
                                        <h6 class="hero-sub-title wow fadeInUp" data-wow-delay=".25s"
                                            style="visibility: visible; animation-delay: 0.25s; animation-name: fadeInUp;">
                                            <span style="color:#fad522; font-size:60px;">Book </span>RELIABLE CABS
                                            <br> <span align="center" style="color:#fad522;">Taxi Service
                                            </span>
                                        </h6>
                                    </div>
                                </div>
                                <div class="slider-caption big">
                                    <div class="inner-layer">
                                        <div data-animation="fade-in-bottom" data-delay="0.5s">BOOK <span
                                                id="heading-line">RIDE</span><br>ON TIME, EVERY TIME


                                        </div>
                                    </div>
                                </div>
                                <div class="slider-caption small">
                                    <div class="inner-layer">

                                    </div>
                                </div>
                                <div class="slider-btn">
                                    <a href="book-now.php"
                                        style="animation-delay: 0.9s;border-radius: 40px;padding: 15px 22px 15px 22px; font-weight:700; font-size:16px;"
                                        class="default-btn" data-animation="fade-in-bottom" data-delay="0.9s">Book Now
                                        &nbsp; <i class="fas fa-arrow-right"></i></a>
                                    <a href="tel:+61410810385"
                                        style="animation-delay: 0.9s;border-radius: 40px;padding: 15px 22px 15px 22px; font-weight:700; font-size:16px; margin-left:10px;"
                                        class="default-btn" data-animation="fade-in-bottom" data-delay="0.9s">Call Us
                                        &nbsp; <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="slider-controls">
                <div class="slider-control slider-button-prev"><span><i
                            class="las la-long-arrow-alt-left"></i></span>Prev</div>
                <div class="slider-pagination"></div>
                <div class="slider-control slider-button-next">Next<span><i
                            class="las la-long-arrow-alt-right"></i></span>
                </div>
            </div> -->
        </div>
    </div>

    <!--/.slider-section-->
    <div class="taxi-strip"></div>
    <div class="taxi-strip1"></div>



    <section class="booking-section">
        <div class="container">
            <div class="row pos-relative padding">
                <div class="col-lg-4">
                    <div class="booking-car wow fade-in-left" data-wow-delay="200ms"></div>
                </div>
                <div class="col-lg-8">
                    <div class="booking-wrap">

                        <div class="section-heading mb-40 wow fade-in-right" data-wow-delay="200ms">
                            <h4><span></span>Quick &amp; Easy Booking</h4>
                            <h2>Book Your Taxi Online Instantly!! </h2>
                        </div>
                        <!-- Display success or error message -->
                        <?php if ($registrationSuccessMessage): ?>
                            <div id="successMessage" class="alert alert-success">
                                <?php echo $registrationSuccessMessage; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($errorMessage): ?>
                            <div id="errorMessage" class="alert alert-danger"><?php echo $errorMessage; ?></div>
                        <?php endif; ?>

                       
                        <!-- form updated -->
                        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                            <div class="booking-form form-section-container">
                                <div class="form-section">
                                    <div class="strip-title">
                                        <h3 class="text-center bg-dark text-white py-2">1. Enter Your Details</h3>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-user-tie"></i>
                                        <input type="text" id="full-name" name="passenger_name" class="form-control"
                                            placeholder="Enter Full Name" required>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-envelope-open"></i>
                                        <input type="email" id="email" name="email" class="form-control"
                                            placeholder="Enter Email" required>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-solid la-tty" style="color: #2B2B2B;"></i>
                                        <input type="tel" id="phone" name="mobile" class="form-control"
                                            title="Please enter a valid phone number (10 digits, starting with 6, 7, 8, or 9)"
                                            placeholder="Phone Number" required="required">
                                    </div>
                                </div>

                                <div class="form-section">
                                    <div class="strip-title">
                                        <h3 class="text-center bg-dark text-white py-2">2. Choose Fleet</h3>
                                    </div>
                                    <div class="form-field">
                                        <i id="icon-car" class="las la-tags"></i>
                                        <select name="vehicle" id="package-type" class="niceSelect">
                                            <option value="" selected disabled>Vehicle Type*</option>

                                            <option value="Sedan">Sedan Taxi</option>
                                            <option value="Premium">Premium Taxi</option>
                                            <option value="SUV/Wagon">SUV/Wagon Taxi</option>
                                            <option value="Maxi">Maxi Taxi</option>
                                        </select>
                                        <div class="vehicle-images">
                                            <div class="vehicle-card" id="Sedan" data-value="Sedan">
                                                <img src="assets/img/lexas.png" alt="Sedan">
                                                <p>Sedan Taxi</p>
                                            </div>

                                            <div class="vehicle-card" id="Premium" data-value="Premium">
                                                <img src="assets/img/home-image/taxi-car4.png" alt="Premium">
                                                <p>Premium Taxi</p>
                                            </div>

                                            <div class="vehicle-card" id="SUV/Wagon" data-value="SUV/Wagon">
                                                <img src="assets/img/home-image/taxi-car2.png" alt="SUV">
                                                <p>SUV / Wagon</p>
                                            </div>

                                            <div class="vehicle-card" id="Maxi" data-value="Maxi">
                                                <img src="assets/img/home-image/maxi-taxi.png" alt="Maxi">
                                                <p>Maxi Taxi</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="form-section">
                                    <div class="strip-title">
                                        <h3 class="text-center bg-dark text-white py-2">3. Destination</h3>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-user-friends"></i>
                                        <select name="total_passenger" id="passengers" class="niceSelect">
                                            <option value="Number of Passenger" selected="selected" disabled="disabled">
                                                Number of Passenger *</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5 or more</option>
                                        </select>
                                    </div>
                                    <!-- put them hidden dont remove -->
                                    <input type="hidden" name="pickup_lat" id="pickup_lat">
                                    <input type="hidden" name="pickup_lng" id="pickup_lng">

                                    <input type="hidden" name="drop_lat" id="drop_lat">
                                    <input type="hidden" name="drop_lng" id="drop_lng">

                                    <div class="form-field">
                                        <i class="las la-map-marker"></i>
                                        <!-- <input type="text" name="pick_up" class="form-control"
                                        placeholder="Pick of Location*"> -->
                                        <input type="text" id="autocomplete_search" name="pick_up" class="form-control"
                                            placeholder="Pick of Location*">

                                    </div>
                                    <div class="form-field">
                                        <i class="las la-map-marker"></i>
                                        <input type="text" id="autocomplete_search1" name="drop_off"
                                            class="form-control" placeholder="Drop off Location*">
                                        <input type="hidden" id="long" name="long" />
                                        <!-- <input type="text" name="drop_off" class="form-control"
                                        placeholder="Drop off Location*"> -->
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-edit"></i>

                                        <input id="text-area" style="border:1px solid #2B2B2B;" name="message"
                                            class="form-control" placeholder="Driver Note">
                                    </div>

                                </div>
                                <div class="form-section">
                                    <div class="strip-title">
                                        <h3 class="text-center bg-dark text-white py-2">4. When To Book ?</h3>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-calendar"></i>
                                        <input type="text" id="ride-date" onfocus="disablePast_Date()" name="book_date"
                                            class="date-picker" placeholder="MM/DD/YYYY" required>
                                    </div>
                                    <div class="form-field">
                                        <i class="las la-clock"></i>
                                        <div class="form-field">
                                            <input type="text" id="time" name="book_time" style="background-color:#fff;"
                                                class="time-picker" placeholder="00:00 AM" required>

                                        </div>
                                    </div>
                                    <div class="form-field">

                                        <?php

                                        $query3 = "SELECT site_key FROM google_captcha";
                                        $result3 = mysqli_query($db, $query3);
                                        if ($result3) {
                                            $row3 = mysqli_fetch_assoc($result3);
                                            $site_Key = $row3['site_key'];
                                        } else {
                                            echo "Error: " . mysqli_error($db);
                                        }
                                        ?>

                                        <div class="g-recaptcha" data-sitekey="<?php echo $site_Key; ?>"
                                            data-callback="callback" style="border:none;">
                                        </div>
                                    </div>
                                </div>






                                <div class="form-field">
                                    <button id="submit" class="booking-btn" disabled type="submit">Book Now</button>
                                </div>
                            </div>
                            <div id="form-messages" class="alert" role="alert"></div>
                        </form><!-- Booking Form -->
                    </div>
                </div>
            </div>
        </div>
    </section><!--/.booking-section-->




    <section class="about-section padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="about-img">
                        <img class="about-img1 wow fade-in-left" data-wow-delay="200ms"
                            src="assets/img/home-image/aboutus.jpg" alt="img">
                        <img class="about-img2 wow fade-in-bottom" data-wow-delay="400ms"
                            src="assets/img/home-image/aboutus2.jpg" alt="img">
                        <figure class="round-text"><img src="assets/img/experience-text-round.png" alt="img"></figure>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-heading mb-40 wow fade-in-right" data-wow-delay="200ms">
                        <h4><span></span>About Us</h4>
                        <h2>We Provide Trusted Cab Service in Melbourne </h2>
                        <p style="text-align:justify;">Our cab service in Melbourne is reliable, ensuring security,
                            comfort, and consistency. Whether you need a ride for a short trip or on a long journey, our
                            transportation is timely and hassle-free. We offer experienced drivers, clean vehicles, and
                            excellent customer service. Our goal is to provide comfort and convenience for all types of
                            travel. When you need a <a href="taxi-services-in-victoria.php"> Taxi Service In Victoria
                            </a> ,we provide a safe trip every time. Make a booking today for a worry-free
                            travel experience.</p>
                        <br>
                        <ul class="check-list">
                            <li> <i class="far fa-check-circle"></i>Available 24/7, 365 days a year.</li>
                            <li><i class="far fa-check-circle"></i>Pick-up in under 10 minutes.</li>
                            <li><i class="far fa-check-circle"></i>No surcharge on urgent packages.</li>
                        </ul>
                    </div>
                    <a class="default-btn" href="about-us.php">Read More &nbsp;<i class="fas fa-arrow-right"></i></a>

                </div>
            </div>
        </div>
    </section>
    <!--/.about-section-->






    <section class="service-section bg-grey padding">
        <div class="bg-half"></div>
        <div class="container">
            <div class="section-heading text-center mb-40 wow fade-in-bottom" data-wow-delay="200ms">
                <h4 class="text-white"><span></span>Our Services</h4>
                <h2 class="white">Taxi Services in Melbourne</h2>

            </div>
            <!--/.section-heading-->
            <div class="swiper-outside">
                <div class="service-carousel">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="service-item wow fade-in-bottom" data-wow-delay="200ms">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/airporttransfer.jpg" style="width:100%"
                                        alt="img">

                                    <!-- <div class="service-car"><img src="assets/img/home-image/taxi-car.png" alt="car"></div> -->
                                </div>
                                <div class="service-content">
                                    <h3><a href="airport-transfer.php">Airport Transfer</a></h3>
                                    <p style="text-align:justify;">At 13 Melbourne Airport Transfers, we take pride in
                                        providing seamless and stress-free airport transportation services for both
                                        locals and visitors in Melbourne...</p>
                                    <a class="read-more" href="airport-transfer.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item wow fade-in-bottom" data-wow-delay="400ms">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/corporatetravel.jpg" style="width:100%"
                                        alt="img">

                                    <!-- <div class="service-car"><img src="assets/img/home-image/taxi-car.png" alt="car"></div> -->
                                </div>
                                <div class="service-content">
                                    <h3><a href="corporate-travel.php">Corporate Travel</a></h3>
                                    <p style="text-align:justify;">we understand the demands of modern business travel.
                                        Whether you're a busy executive, a corporate team, or a visiting client, our
                                        specialized...</p>
                                    <a class="read-more" href="corporate-travel.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item wow fade-in-bottom" data-wow-delay="600ms">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/citytour.jpg" style="width:100%" alt="img">

                                    <!-- <div class="service-car"><img src="assets/img/home-image/taxi-car.png" alt="car"></div> -->
                                </div>
                                <div class="service-content">
                                    <h3><a href="city-tour-melbourne.php">Melbourne City Tour</a></h3>
                                    <p style="text-align:justify;">Step into the vibrant heart of Australia's cultural
                                        capital with Melbourne City Tours. We invite you to uncover the diverse tapestry
                                        of this captivating city, where art...</p>
                                    <a class="read-more" href="melbourne-city-tour.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/parcel.jpg" style="width:100%" alt="img">

                                </div>
                                <div class="service-content">
                                    <h3><a href="parcel-delivery.php">Parcel Delivery</a></h3>
                                    <p style="text-align:justify;">Need to send a parcel quickly and securely in
                                        Melbourne? Look no further! Book Cabs Melbourne Parcel Delivery offers
                                        reliable and efficient parcel delivery...</p>
                                    <a class="read-more" href="parcel-delivery.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/hoteltransfer.jpg" style="width:100%"
                                        alt="img">

                                </div>
                                <div class="service-content">
                                    <h3><a href="hotel-transfer.php">Hotel Transfer</a></h3>
                                    <p style="text-align:justify;">
                                        At Book Cabs Melbourne, we take the stress out of your travel arrangements
                                        by offering reliable and hassle-free hotel transfers. Whether you're arriving...
                                    </p>
                                    <a class="read-more" href="hotel-transfer.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item">
                                <div class="service-thumb">
                                    <img src="assets/img/home-image/services/servicearea.jpg" style="width:100%"
                                        alt="img">

                                </div>
                                <div class="service-content">
                                    <h3><a href="service-area.php">Service Area</a></h3>
                                    <p style="text-align:justify;">At Book Cabs Melbourne, we take pride in
                                        offering our reliable and professional taxi services to a wide range of
                                        locations in and around Melbourne. Our extensive...</p>
                                    <a class="read-more" href="service-area.php">Read More &nbsp; <i
                                            class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-pagination"></div><!-- Carousel Dots -->
                </div>
                <!-- Carousel Arrows -->
                <div class="swiper-nav swiper-next"><i class="las la-long-arrow-alt-right"></i></div>
                <div class="swiper-nav swiper-prev"><i class="las la-long-arrow-alt-left"></i></div>
            </div>
        </div>
    </section>
    <!--/.service-section-->

    <section class="service-details bg-grey padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 sm-padding">
                    <div class="service-details-info">

                        <h2 style="color:#2B2B2B; text-align:center">Our Awesome Features</h2>
                        <ul class="service-features">
                            <li>
                                <div><i class="las la-shipping-fast"></i></div>
                                <div>
                                    <h3>Safety &amp; Guarantee</h3>
                                    <p style="text-align:justify;">Your safety is our top priority. We maintain the
                                        highest safety standards with regular inspections of our vehicles and ensure
                                        that our drivers follow all traffic laws.</p>
                                </div>
                            </li>
                            <li>
                                <div><i class="las la-taxi"></i></div>
                                <div>
                                    <h3>Quick Pickup Service</h3>
                                    <p style="text-align:justify;">We respect your time. Our drivers are always
                                        punctual, arriving on time to pick you up and getting you to your destination
                                        promptly without hassle, whether it's a casual trip or an important meeting.</p>
                                </div>
                            </li>
                            <li>
                                <div><i class="las la-tachometer-alt"></i></div>
                                <div>
                                    <h3>Affordable Prices</h3>
                                    <p style="text-align:justify;">At our company, we value open and fair pricing. Our
                                        rates are competitive, with no hidden charges. You'll always know the costs
                                        upfront before you head out, with no surprises.</p>
                                </div>
                            </li>
                            <li>
                                <div><i class="las la-user-astronaut"></i></div>
                                <div>
                                    <h3>24/7 Availability</h3>
                                    <p style="text-align:justify;">Our service is available 24/7. Whether it's an
                                        early-morning airport transfer or a late-night city ride, we are always here to
                                        help, offering reliable transportation at any hour of the day or night.</p>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose Us -->


    <section class="testimonial-section " style="background-color: #ecebe3;">
        <div class="container">
            <div class="row align-items-justify">

                <div class="col-lg-6">
                    <div class="section-heading mb-10" style="padding-top:2rem;">
                        <!-- <h4><span></span>About Us</h4> -->
                        <!-- <h2>Ridek Passenger Reviews...</h2> -->
                        <p>We successfully handle tasks of varying complexity, provide long-term guarantees, and
                            continually master new technologies.</p>
                    </div>
                    <div class="swiper-outside testi-pagination">
                        <div class="testimonial-carousel">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">

                                    <div class="testi-item">
                                        <div class="testi-author">
                                            <!-- <div class="author-thumb"><img src="assets/img/comment-1.png" alt="author"></div> -->
                                            <div class="author-info">
                                                <h3>Experience the Best</h3>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                        <p style="text-align:justify;">It's great to have transportation available in
                                            places and at times when it's otherwise hard to find. However, the app has
                                            always been a bit difficult to use, especially with how it works (or
                                            doesn't) with large font phone settings.</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testi-item">
                                        <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                        <div class="testi-author">
                                            <!-- <div class="author-thumb"><img src="assets/img/comment-1.png" alt="author"></div> -->
                                            <div class="author-info">
                                                <h3>Expert Drivers</h3>
                                            </div>
                                        </div><br>
                                        <p style="text-align:justify;">Our expert drivers are the backbone of our
                                            exceptional service. With their experience, skill, dedication to customer
                                            satisfaction, you can trust us to provide you with reliable & skilled
                                            transportation services for a pleasant and comfortable journey.</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testi-item">
                                        <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                        <div class="testi-author">
                                            <!-- <div class="author-thumb"><img src="assets/img/comment-1.png" alt="author"></div> -->
                                            <div class="author-info">
                                                <h3>Many location-marker</h3>
                                            </div>
                                        </div><br>
                                        <p style="text-align:justify;">you have a reliable and efficient transportation
                                            partner for many locations within Melbourne and beyond. Whether you need to
                                            travel within the city or explore regional areas, our taxi service ensures a
                                            comfortable and stress-free ride to your destination of choice.</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testi-item">
                                        <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                        <div class="testi-author">
                                            <!-- <div class="author-thumb"><img src="assets/img/comment-1.png" alt="author"></div> -->
                                            <div class="author-info">
                                                <h3>Experience the Best</h3>
                                            </div>
                                        </div><br>
                                        <p>Good to have transportation available in places and times it is otherwise
                                            hard to find, but the app has always been a bit difficult to use especially
                                            how it works or doesnt with large font phone settings.</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div><!-- Carousel Dots -->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="feature-wrap" style="padding-top:45px;">
                        <div class="section-heading mb-20">
                            <h4 class="white" style="font-size:25px;"><span></span>Why Choose Us!</h4>
                            <h2 style="font-size:30px;" class="white">We are dedicated to provide<span
                                    style="color:#9e9e9e;"> quality service </span></h2>
                            <p style="text-align: justify;" class="white">As a trusted taxi service provider, we take
                                great pride in ensuring that every aspect of your journey is handled with utmost care
                                and professionalism. From the moment you book a ride with us to the completion of your
                                trip, our dedicated team strives to exceed your expectations and make your experience
                                truly exceptional.</p>
                        </div>
                        <!--/.section-heading-->

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/.Why Choose-section-->

    <section class="pricing-section bg-grey " style="padding-top: 40px;">
        <div class="container">
            <div class="section-heading text-center mb-40 wow fade-in-bottom" data-wow-delay="200ms">
                <h4><span></span>Lets Go With Us!</h4>
                <h2>Our Convenient Cabs</h2>

            </div><!--/.section-heading-->

            <!--Tab Menu-->
            <div class="tab-content" id="pricing-tab-content">
                <div class="tab-pane fade show active" id="hybrid-taxi-content" role="tabpanel"
                    aria-labelledby="hybrid-taxi-content">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 sm-padding">
                            <div class="pricing-item">
                                <div class="pricing-head-wrap">
                                    <div class="pricing-car">
                                        <img src="assets/img/lexas.png" alt="car">
                                        <!-- <div class="price">$2.50/km</div> -->
                                    </div>
                                </div>
                                <div class="pricing-head">
                                    <h3><a href="#">Sedan</a></h3>
                                    <span class="location">Melbourne</span>
                                </div>
                                <ul class="pricing-list">
                                    <!-- <li>Baby Car Seater: <span>Yes</span></li> -->
                                    <li>Luggage: <span>Yes</span></li>
                                    <li>Air Conditioner: <span>Yes</span></li>
                                    <li>Passengers: <span>1-4</span></li>
                                    <li><a href="book-now.php" class="default-btn">Book Now &nbsp; <i
                                                class="fas fa-arrow-right"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 sm-padding">
                            <div class="pricing-item">
                                <div class="pricing-head-wrap">
                                    <div class="pricing-car">
                                        <img src="assets/img/home-image/taxi-car4.png" alt="car">
                                        <!-- <div class="price">$3.50/km</div> -->
                                    </div>
                                </div>
                                <div class="pricing-head">
                                    <h3><a href="#">Premium Taxi</a></h3>
                                    <span class="location">Melbourne</span>
                                </div>
                                <ul class="pricing-list">

                                    <!-- <li>Baby Car Seater: <span>Yes</span></li> -->
                                    <li>Luggage: <span>Yes</span></li>
                                    <li>Air Conditioner: <span>Yes</span></li>
                                    <li>Passengers: <span>1-4</span></li>
                                    <li><a href="book-now.php" class="default-btn">Book Now &nbsp; <i
                                                class="fas fa-arrow-right"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 sm-padding">
                            <div class="pricing-item">
                                <div class="pricing-head-wrap">
                                    <div class="pricing-car">
                                        <img src="assets/img/home-image/taxi-car2.png" alt="car">
                                        <!-- <div class="price">$4.50/km</div> -->
                                    </div>
                                </div>
                                <div class="pricing-head">
                                    <h3><a href="#">SUV Wagon</a></h3>
                                    <span class="location">Melbourne</span>
                                </div>
                                <ul class="pricing-list">
                                    <!-- <li>Baby Car Seater: <span>Yes</span></li> -->
                                    <li>Luggage: <span>Yes</span></li>
                                    <li>Air Conditioner: <span>Yes</span></li>
                                    <li>Passengers: <span>1-6</span></li>
                                    <li><a href="book-now.php" class="default-btn">Book Now&nbsp; <i
                                                class="fas fa-arrow-right"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 sm-padding">
                            <div class="pricing-item">
                                <div class="pricing-head-wrap">
                                    <div class="pricing-car">
                                        <img src="assets/img/home-image/maxi-taxi.png" alt="car">
                                        <!-- <div class="price">$3.50/km</div> -->
                                    </div>
                                </div>
                                <div class="pricing-head">
                                    <h3><a href="#">Maxi Taxi</a></h3>
                                    <span class="location">Melbourne</span>
                                </div>
                                <ul class="pricing-list">

                                    <!-- <li>Baby Car Seater: <span>Yes</span></li> -->
                                    <li>Luggage: <span>Yes</span></li>
                                    <li>Air Conditioner: <span>Yes</span></li>
                                    <li>Passengers: <span>1-10</span></li>
                                    <li><a href="book-now.php" class="default-btn">Book Now &nbsp; <i
                                                class="fas fa-arrow-right"></i></a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

            </div><!-- Tab Content -->
        </div>
    </section>
    <br>
    <!--/.pricing-section-->

    <br>
    <br>
    <!--/.download-section-->








    <?php
    require_once('cta-button.php');
    ?>

    <section class="cta-section-2 padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="cta-content">
                        <h4>Book Cabs Melbourne Services!</h4>
                        <h2>Feel your journey with Book Cabs Melbourne!</h2>
                        <a href="book-now.php" class="default-btn">Book Taxi &nbsp; <i
                                class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <ul class="check-list">
                        <li><i class="las la-arrow-right"></i>Easy payment system.</li>
                        <li><i class="las la-arrow-right"></i>Safety is our top priority.</li>
                        <li><i class="las la-arrow-right"></i>Fast and quick pickups.</li>
                        <li><i class="las la-arrow-right"></i>Access Book Cabs Melbourne globally. </li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <div class="cta-men wow fade-in-right" data-wow-delay="200ms"
                        style="visibility: visible; animation-delay: 200ms; animation-name: fade-in-right;"> </div>
                </div>
            </div>
        </div>
    </section>
    <section class="branches-section bg-grey padding">
        <div class="container">
            <div class="row branches-lists">
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="branches-list">
                        <h3>All Type of Transfers</h3>
                        <ul class="check-list">
                            <li><i class="far fa-check-circle"></i> To and From Melbourne Airport</li>
                            <li><i class="far fa-check-circle"></i> Corporate Services</li>
                            <li><i class="far fa-check-circle"></i> Parcel Delivery</li>
                            <li><i class="far fa-check-circle"></i> Group Transfers</li>
                            <li><i class="far fa-check-circle"></i> Family Transfers</li>
                            <li><i class="far fa-check-circle"></i> Wheelchair Taxi Accessible Vehicles</li>
                        </ul>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="branches-list">
                        <h3>Our Specialties</h3>
                        <ul class="check-list">
                            <li><i class="far fa-check-circle"></i> Premium Maxi Cab Taxi Service</li>
                            <li><i class="far fa-check-circle"></i> High Occupancy Vehicles</li>
                            <li><i class="far fa-check-circle"></i> Excellent Customer Service</li>
                            <li><i class="far fa-check-circle"></i>Melbourne Private Tours</li>
                            <li><i class="far fa-check-circle"></i>Reasonable Maxi Cab Melbourne Service</li>

                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="branches-list">
                        <h3>Payment Options</h3>
                        <ul class="check-list">

                            <li><i class="far fa-check-circle"></i>B2B Transaction</li>
                            <li><i class="far fa-check-circle"></i> Cash</li>
                            <li><i class="far fa-check-circle"></i> Eftposs</li>
                            <li><i class="far fa-check-circle"></i> Credit Card</li>
                            <li><i class="far fa-check-circle"></i> Cabcharge</li>
                            <li><i class="far fa-check-circle"></i> Diners club, Motor pass &amp; More</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 sm-padding">
                    <div class="branches-list">
                        <h3>Our Fleets</h3>
                        <ul class="check-list">
                            <li><i class="far fa-check-circle"></i> Sedan Taxi </li>
                            <li><i class="far fa-check-circle"></i> Premium Taxi </li>
                            <li><i class="far fa-check-circle"></i> SUV Wagon 7 seater </li>
                            <li><i class="far fa-check-circle"></i>Maxi taxi (Mini bus) </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- testimonials start -->
    <section class="testimonial-section-2 padding " style="background-color:#222;">
        <div class="container">
            <div class="page-header-info">
                <h4>Testimonials!</h4>
                <h2>What Our<span> Client Say's</span></h2>

            </div>
            <br>
            <div class="swiper-outside testi-pagination">
                <div class="testimonial-carousel-2 swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="testi-item">
                                <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                <p style="text-align:justify;"> "Exceptional service! The driver was punctual and
                                    professional. The car was clean, and I felt safe throughout the journey. Highly
                                    recommend Book Cabs Melbourne !"</p>
                                <div class="testi-author">
                                    <div class="author-thumb"><img src="assets/img/comment-1.png" alt="author"></div>
                                    <div class="author-info">
                                        <h3> Sarah L. <span>Financial .INC</span></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-item">
                                <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                <p style="text-align:justify;"> "I have used Book Cabs Melbourne multiple times
                                    for airport pickups and city tours. They are always on time, and the drivers are
                                    courteous. A great experience every time!"</p>
                                <div class="testi-author">
                                    <div class="author-thumb"><img src="assets/img/comment-2.png" alt="author"></div>
                                    <div class="author-info">
                                        <h3>James T.<span>Financial .INC</span></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-item">
                                <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                <p style="text-align:justify;"> "Booking was easy, and the taxi arrived exactly at the
                                    scheduled time. The driver was friendly and helped with my luggage. A hassle-free
                                    airport transfer. Thank you!"</p>
                                <div class="testi-author">
                                    <div class="author-thumb"><img src="assets/img/comment-3.png" alt="author"></div>
                                    <div class="author-info">
                                        <h3>Emily R.<span>Financial .INC</span></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-item">
                                <div class="quote-icon"><i class="las la-quote-right"></i></div>
                                <p style="text-align:justify;">"We use Book Cabs Melbourne for our corporate
                                    travel needs. Their professionalism and timely service make them our go-to
                                    transportation provider. Highly reliable!"</p>
                                <div class="testi-author">
                                    <div class="author-thumb"><img src="assets/img/comment-3.png" alt="author"></div>
                                    <div class="author-info">
                                        <h3>David P.<span>Financial .INC</span></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination text-center"></div><!-- Carousel Dots -->
            </div>
        </div>
    </section>

    <!-- Testimonial End -->
    <section class="blog-section blog-page bg-grey padding">
        <div class="container">
            <div class="row">
                <span class="section-heading h4">
                    <h4><span></span>FAQ's</h4>
                </span>
                <div class="col-lg-6 sm-padding">
                    <h2>General Frequently Asked Questions</h2>
                    <br>
                    <div class="accordion faq-accordion" id="faq-accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How
                                    do I book a taxi with Book Cabs Melbourne?</button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#faq-accordion">
                                <div class="accordion-body">
                                    <p style="text-align:justify;">Booking with us is quick and easy! You can book a
                                        taxi online at 13melbourneairporttaxi.com or call our customer service team, who
                                        are always ready to help you book and answer your questions.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Do
                                    you provide taxi services for special occasions?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#faq-accordion">
                                <div class="accordion-body">
                                    <p style="text-align:justify;">Yes, we offer taxi services for any kind of special
                                        occasion, including weddings, corporate functions, parties, or more. Just let us
                                        know the details, and we will provide you with transportation tailored to your
                                        needs.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false"
                                    aria-controls="collapseThree">Are the drivers experienced and licensed?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#faq-accordion">
                                <div class="accordion-body">
                                    <p style="text-align:justify;">Yes, all of our drivers are licensed professionals
                                        with years of experience driving in Melbourne. They are familiar with all the
                                        city’s roads and are committed to providing you with a safe and comfortable
                                        ride.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                data-bs-parent="#faq-accordion">
                                <div class="accordion-body">
                                    <p style="text-align:justify;">We accept various payment methods, including credit
                                        cards, debit cards, and cash. You can choose your preferred payment method
                                        either while booking or during your ride.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-6 col-xl-6 col-sm-6">
                    <div class="driver-details">
                        <img src="assets/img/home-image/FAQ.jpg" alt="img">
                        <!-- <div class="experience-box">
                            <h3><span>12+</span>Years Of <br> Experiences!</h3>
                        </div> -->
                    </div>
                </div>
                <!--Sidebar-->
            </div>
        </div>
    </section>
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
    <script src="assets/js/book-ride.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        const phoneInputField = document.querySelector("#phone");
        const phoneInput = window.intlTelInput(phoneInputField, {

            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });
    </script>


    <script>
        // Get user's geolocation using ipinfo.io
        fetch("https://ipinfo.io?token=c6d247fd892286")
            .then((response) => response.json())
            .then((data) => {
                const countryCode = data.country; // Country code is available in the "country" property

                // Set the default country code for the telephone input
                const inputField = document.getElementById("phone");


                // Initialize the International Telephone Input plugin
                window.intlTelInput(inputField, {
                    initialCountry: countryCode,
                });
            })
            .catch((error) => {
                // Handle geolocation errors
                console.error(error);
            });
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhNwrkHffWjGzyxCTHj4aTahHM1Al_u0U&libraries=places&callback=initAutocomplete"
        async defer>
        </script>

    <!-- <script>
        google.maps.event.addDomListener(window, "load", initialize);

        function initialize() {
            var input = document.getElementById("autocomplete_search");
            const options = {
                componentRestrictions: {
                    country: 'AU'
                }
            };

            var autocomplete = new google.maps.places.Autocomplete(input, options);

            autocomplete.addListener("place_changed", function () {
                var place = autocomplete.getPlace();



                $("#lat").val(place.geometry["location"].lat());

                $("#long").val(place.geometry["location"].lng());

            });
        }
    </script>
    <script>
        google.maps.event.addDomListener(window, "load", initialize);

        function initialize() {
            var input = document.getElementById("autocomplete_search1");
            const options = {
                componentRestrictions: {
                    country: 'AU'
                }
            };

            var autocomplete = new google.maps.places.Autocomplete(input, options);

            autocomplete.addListener("place_changed", function () {
                var place = autocomplete.getPlace();


                $("#lat").val(place.geometry["location"].lat());

                $("#long").val(place.geometry["location"].lng());

            });
        }
    </script> -->
    <script>

        function initAutocomplete() {

            const options = {
                componentRestrictions: { country: "AU" },
                fields: ["geometry", "formatted_address"]
            };

            function setupAutocomplete(inputId, latId, lngId) {
                const input = document.getElementById(inputId);
                if (!input) return;

                const autocomplete = new google.maps.places.Autocomplete(input, options);

                autocomplete.addListener("place_changed", function () {
                    const place = autocomplete.getPlace();

                    if (!place.geometry) {
                        alert("Please select a valid location from the list");
                        input.value = "";
                        return;
                    }

                    document.getElementById(latId).value = place.geometry.location.lat();
                    document.getElementById(lngId).value = place.geometry.location.lng();
                });
            }

            // Pickup
            setupAutocomplete("autocomplete_search", "pickup_lat", "pickup_lng");

            // Drop
            setupAutocomplete("autocomplete_search1", "drop_lat", "drop_lng");
        }
    </script>



    <script>
        window.onload = function () {
            var successMessage = document.getElementById('successMessage');
            var errorMessage = document.getElementById('errorMessage');

            // If success message exists, hide it after 5 seconds
            if (successMessage) {
                setTimeout(function () {
                    successMessage.style.display = 'none';
                }, 5000);
            }

            // If error message exists, hide it after 5 seconds
            if (errorMessage) {
                setTimeout(function () {
                    errorMessage.style.display = 'none';
                }, 5000);
            }
        }
    </script>



    <script type="text/javascript">
        function callback() {
            const submitButton = document.getElementById("submit");
            submitButton.removeAttribute("disabled");
        }
    </script>





    <!-- What's App intgration -->

    <!--<script>-->
    <!--    var url = 'https://wati-integration-prod-service.clare.ai/v2/watiWidget.js?1511';-->
    <!--    var s = document.createElement('script');-->
    <!--    s.type = 'text/javascript';-->
    <!--    s.async = true;-->
    <!--    s.src = url;-->
    <!--    var options = {-->
    <!--        "enabled": true,-->
    <!--        "chatButtonSetting": {-->
    <!--            "backgroundColor": "#25d366",-->
    <!--            "ctaText": "Chat with us",-->
    <!--            "borderRadius": "25",-->
    <!--            "marginLeft": "0",-->
    <!--            "marginRight": "50",-->
    <!--            "marginBottom": "18",-->
    <!--            "ctaIconWATI": false,-->
    <!--            "position": "left"-->
    <!--        },-->
    <!--        "brandSetting": {-->
    <!--            "brandName": "Book Cabs Melbourne",-->
    <!--            "brandSubTitle": "undefined",-->
    <!--            "brandImg": "https://www.wati.io/wp-content/uploads/2023/04/Wati-logo.svg",-->
    <!--            "welcomeText": "Hi there!\nHow can I help you?",-->
    <!--            "messageText": "{{page_link}}Hello, %0A I have a question about {{page_link}}",-->
    <!--            "backgroundColor": "#25d366",-->
    <!--            "ctaText": "Chat with us",-->
    <!--            "borderRadius": "25",-->
    <!--            "autoShow": false,-->
    <!--            "phoneNumber": "+61 424124545"-->
    <!--        }-->
    <!--    };-->
    <!--    s.onload = function () {-->
    <!--        CreateWhatsappChatWidget(options);-->
    <!--    };-->
    <!--    var x = document.getElementsByTagName('script')[0];-->
    <!--    x.parentNode.insertBefore(s, x);-->
    <!--</script>-->
    <script>
        function disablePast_Date() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById("ride-date").setAttribute("min", today);
        }
        document.addEventListener("DOMContentLoaded", function () {

            const cards = document.querySelectorAll(".vehicle-card");

            // Listen to NiceSelect dropdown clicks
            document.addEventListener("click", function (e) {

                // only when clicking an option inside nice-select
                if (e.target.matches(".nice-select .option")) {

                    const selectedValue = e.target.getAttribute("data-value");

                    // remove active from all cards
                    cards.forEach(card => card.classList.remove("active"));

                    // add active to matching card
                    cards.forEach(card => {
                        if (card.getAttribute("data-value") === selectedValue) {
                            card.classList.add("active");
                        }
                    });
                }
            });

        });
    </script>








</body>

</html>