<?php
require("admin/db/config.php");
require_once "vendor/autoload.php";
session_start();



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$registrationSuccessMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    // Validate passenger name (Only alphabets and spaces, min 3 chars, max 50)
    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $first_name)) {
        header('Location: contact-us.php');
        $_SESSION['error'] = "Error: Passenger first name must contain only letters and spaces (3-50 characters).";
        exit();
    }

    // Validate passenger name (Only alphabets and spaces, min 3 chars, max 50)
    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $last_name)) {
        header('Location: contact-us.php');
        $_SESSION['error'] = "Error: Passenger last name must contain only letters and spaces (3-50 characters).";
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact-us.php');
        $_SESSION['error'] = "Error: Invalid email format.";
        exit();
    }


    // Validate phone number (10 digits only)
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        header('Location: contact-us.php');
        $_SESSION['error'] = "Error: Mobile number must be exactly 10 digits.";
        exit();
    }

    if (!empty($message)) {
        // Validate message (Alphanumeric with punctuation, min 3, max 500)
        if (!preg_match("/^[a-zA-Z0-9\s,.'!?-]{3,500}$/", $message)) {
            header('Location: contact-us.php');
            $_SESSION['error'] = "Error: Message must be between 3-500 characters and contain only letters, numbers, spaces, and basic punctuation.";
            exit();
        }
    }



    // echo "<pre>";
    // print_r($_POST);
    // exit();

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

            // Prepare email
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->SMTPDebug = 0;                      //Enable verbose debug output
                $mail->Host = 'smtp.hostinger.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'info@bookcabsmelbourne.com'; // Authenticated email
                $mail->Password = '@@Kiran@1313##';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Enable TLS encryption
                $mail->Port = 465;

                $mail->setFrom('info@bookcabsmelbourne.com', '13 MelbourneAirport Taxi');
                $mail->addReplyTo('info@bookcabsmelbourne.com', '13 MelbourneAirport Taxi');
                $mail->addAddress($email, $new_first_name);
                $mail->addCC('13silverlinetaxi@gmail.com'); // Adding CC recipient

                $mail->isHTML(true);
                $mail->Subject = "Query Request From Website";

                $mail->Body = "
                <div style='font-family: Arial, sans-serif; color: #333; background-color: #f9f9f9; padding: 20px;'>
                    <div style='text-align: center; padding-bottom: 20px;'>
                        <img style='max-width: 100%; height: auto; width: 200px;' src='https://13melbourneairporttaxi.com/assets/img/logo/13-melbourne-taxi-logo.svg' alt='13 Melbourne Airport Taxi Logo'>
                    </div>
            
                    <div style='background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
                        <p>Dear " . $new_passenger_name . ",<br/><br/>
                        Thank you for booking with us. Your booking for <b>" . $new_vehicle . "</b> has been received and confirmed. We will contact you shortly.</p>
            
                        <!-- Responsive Table Wrapper -->
                        <div style='overflow-x: auto; max-width: 100%; -webkit-overflow-scrolling: touch;'>
                            <table style='border: 1px solid #999; border-collapse: separate; border-spacing: 0; width: 100%; font-family: Arial, sans-serif; background-color: #f9f9f9; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 5px; overflow: hidden;'>
                                <tr style='background-color: #f9522b; color: white;'>
                                    <td style='padding: 12px;'><b>Passenger Name:</b> " . $new_passenger_name . "</td>
                                    <td style='padding: 12px;'><b>Mobile No.:</b> " . $new_phone . "</td>
                                </tr>
                                <tr>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Email ID:</b> " . $new_email . "</td>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Vehicle:</b> " . $new_vehicle . "</td>
                                </tr>
                                <tr>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Pick Up Location:</b> " . $new_pick_up . "</td>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Drop Location:</b> " . $new_drop_off . "</td>
                                </tr>
                                <tr>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Date of Booking:</b> " . $new_book_date . "</td>
                                    <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>No Of Passenger:</b> " . $total_passenger . "</td>
                                </tr>
                            </table>
                        </div>
            
                        <br>
                        <p style='font-family: Arial, sans-serif; color: #333;'>For any further assistance, feel free to contact us:</p>
                        <p style='font-family: Arial, sans-serif; color: #333;'>
                            <b>Thanks and Regards,</b><br/>
                            <b>13 Melbourne Airport Taxi</b><br/>
                            Mobile: <a href='tel:+61410810385' style='text-decoration: none; color: #0062a7;'>+61410810385</a><br/>
                            Email: <a href='mailto:info@bookcabsmelbourne.com' style='text-decoration: none; color: #0062a7;'>info@bookcabsmelbourne.com</a><br/>
                            Website: <a href='https://13melbourneairporttaxi.com' style='text-decoration: none; color: #0062a7;'>www.13melbourneairporttaxi.com</a>
                        </p>
            
                        <div style='text-align: center; font-size: 12px; color: #999; padding-top: 20px;'>
                            &copy; " . date("Y") . " 13 Melbourne Airport Taxi. All rights reserved.
                        </div>
                    </div>
                </div>";

                // Send email
                if ($mail->send()) {
                    $_SESSION['registrationSuccessMessage'] = "Appreciate you taking the time to contact us! Your details are in, and we'll be responding shortly.";
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit();
                }
            } catch (Exception $e) {
                $errorMessage = "Mailer Error: " . $mail->ErrorInfo;
                echo $errorMessage;
            }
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
        content="Contact 13 Melbourne Airport Taxi, the best taxi service in Melbourne, for reliable airport transfers, professional drivers, and seamless travel experiences." />
    <meta name="robots" content="index, follow">
    <meta name="keywords"
        content="best cab service in Melbourne, best taxi service melbourne, best taxi in melbourne, taxi to melbourne airport, corporate taxi services melbourne" />

    <meta name="author" content="">
    <title>Contact Us | Best Taxi Service Melbourne - Book Cabs Melbourne</title>

    <!-- Open Graph -->
    <meta property="og:title" content="Contact Us | Best Taxi Service Melbourne - Book Cabs Melbourne" />
    <meta property="og:site_name" content="13 Melbourne Airport Taxi">
    <meta property="og:url" content="https://13melbourneairporttaxi.com/contact-us.php">
    <meta property="og:description"
        content="Contact 13 Melbourne Airport Taxi, the best taxi service in Melbourne, for dependable and professional airport transfers and travel solutions." />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="https://13melbourneairporttaxi.com/assets/img/logo/logo-taxi-white.svg" />
    <!-- Twitter Code -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Us | Best Taxi Service Melbourne - Book Cabs Melbourne">
    <meta name="twitter:description"
        content="Contact 13 Melbourne Airport Taxi, the best taxi service in Melbourne, for dependable and professional airport transfers and travel solutions.">
    <meta name="twitter:image" content="https://13melbourneairporttaxi.com/assets/img/logo/logo-taxi-white.svg">
    <meta name="twitter:url" content="https://13melbourneairporttaxi.com/contact-us.php">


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

    <!-- Toast -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>


    <!-- Schema Org -->
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TaxiService",
  "name": "13 Melbourne Airport Taxi",
  "description": "Contact 13 Melbourne Airport Taxi, the best taxi service in Melbourne, for reliable airport transfers and professional drivers.",
  "logo": "https://13melbourneairporttaxi.com/assets/img/logo/13-melbourne-taxi-logo.svg",
  "url": "https://13melbourneairporttaxi.com/contact-us.php",
  "telephone": "+61410810385",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "45 Direction, Drive Tarneit",
    "addressLocality": "Melbourne",
    "addressRegion": "VIC",
    "postalCode": "3029",
    "addressCountry": "AU"
  },
  "serviceArea": {
    "@type": "Place",
    "name": "Melbourne"
  },
}
</script>

</head>

<body>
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
                                    href="mailto:infomelbournecab@gmail.com">infomelbournecab@gmail.com
                                </a></li>
                            <li><i class="fas fa-phone-volume"></i><a href="tel:+61410810385">+61 410810385</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-form">
                        <!-- Display success or error message -->
                        <?php if ($registrationSuccessMessage): ?>
                            <div id="successMessage" class="alert alert-success"><?php echo $registrationSuccessMessage; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($errorMessage): ?>
                            <div id="errorMessage" class="alert alert-danger"><?php echo $errorMessage; ?></div>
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



    <!-- start Cta Button -->
    <?php
    require_once('cta-button.php');
    ?>
    <footer class="footer-section">

        <!-- Call Now Start -->
        <?php
        require_once('call-now.php')
            ?>

        <!-- End CTA Button -->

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

</body>

</html>