<?php
session_start();
require_once('admin/db/config.php');
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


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

$registrationSuccessMessage = "";
$errorMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passenger_name = $_POST['passenger_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $vehicle = $_POST['vehicle'] ?? '';
    $total_passenger = $_POST['total_passenger'] ?? '';
    $pick_up = $_POST['pick_up'] ?? '';
    $drop_off = $_POST['drop_off'] ?? '';
    $book_date = $_POST['book_date'] ?? '';
    $book_time = $_POST['book_time'] ?? '';

    $pickup_lat = $_POST['pickup_lat'] ?? null;
    $pickup_lng = $_POST['pickup_lng'] ?? null;
    $drop_lat = $_POST['drop_lat'] ?? null;
    $drop_lng = $_POST['drop_lng'] ?? null;

    if (!$pickup_lat || !$drop_lat) {
        $errorMessage = "Please select pickup & drop from suggestions.";
    }

    if (!empty($book_time)) {
        $time_12hr = date("h:i A", strtotime($book_time)); // convert 24-hour -> 12-hour
    } else {
        $time_12hr = "";
    }
    $message = $_POST['message'] ?? '';
    $mobile = $_POST['phone'] ?? '';

    // Check if the required fields are filled
    if ($passenger_name && $email && $vehicle && $total_passenger && $pick_up && $drop_off && $book_date && $book_time && $mobile) {
        $new_passenger_name = mysqli_real_escape_string($db, htmlspecialchars($passenger_name, ENT_QUOTES, 'UTF-8'));
        $new_email = mysqli_real_escape_string($db, htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
        $new_vehicle = mysqli_real_escape_string($db, htmlspecialchars($vehicle, ENT_QUOTES, 'UTF-8'));
        $new_total_passenger = mysqli_real_escape_string($db, htmlspecialchars($total_passenger, ENT_QUOTES, 'UTF-8'));
        $new_pick_up = mysqli_real_escape_string($db, htmlspecialchars($pick_up, ENT_QUOTES, 'UTF-8'));
        $new_drop_off = mysqli_real_escape_string($db, htmlspecialchars($drop_off, ENT_QUOTES, 'UTF-8'));
        $new_book_date = mysqli_real_escape_string($db, htmlspecialchars($book_date, ENT_QUOTES, 'UTF-8'));
        $new_book_time = mysqli_real_escape_string($db, htmlspecialchars($time_12hr, ENT_QUOTES, 'UTF-8'));

        $new_phone = mysqli_real_escape_string($db, htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8'));

        // If a message is provided, sanitize it, else leave it empty
        $new_message = '';
        if ($message) {
            $new_message = mysqli_real_escape_string($db, htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        }

        // Insert query: include 'message' only if it exists
        $insertQuery = "INSERT INTO airport_booking (passenger_name, email, vehicle, total_passenger, pick_up, drop_off, book_date, book_time, phone" .
            ($new_message ? ", message" : "") . ") 
                       VALUES ('$new_passenger_name', '$new_email', '$new_vehicle', '$new_total_passenger', '$new_pick_up', '$new_drop_off', '$new_book_date', '$new_book_time', '$new_phone'" .
            ($new_message ? ", '$new_message'" : "") . ")";

        if ($db->query($insertQuery) === TRUE) {
            $_SESSION['registrationSuccessMessage'] = "<strong>Cheers!</strong> for reaching out! We've got your message and will be in touch ASAP. Stay tuned!";

            // Prepare email
            // $mail = new PHPMailer(true);
            // try {
            //     $mail->isSMTP();
            //     $mail->Host = 'smtp.hostinger.com';
            //     $mail->SMTPAuth = true;
            //     $mail->Username = 'info@bookcabsmelbourne.com'; // Authenticated email
            //     $mail->Password = '@@Kiran@1313##'; // SMTP password
            //     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
            //     $mail->Port = 587;

            //     $mail->setFrom('info@bookcabsmelbourne.com', '13 MelbourneAirport Taxi');
            //     $mail->addReplyTo('info@bookcabsmelbourne.com', '13 MelbourneAirport Taxi');
            //     $mail->addAddress($email, $passenger_name);
            //     $mail->addCC('13silverlinetaxi@gmail.com'); // Adding CC recipient

            //     $mail->isHTML(true);
            //     $mail->Subject = "Booking Confirmation - Airport Services";
            //     $mail->Body = "
            //     <div style='font-family: Arial, sans-serif; color: #333; background-color: #f9f9f9; padding: 20px;'>
            //         <div style='text-align: center; padding-bottom: 20px;'>
            //             <img style='max-width: 100%; height: auto; width: 200px;' src='https://13melbourneairporttaxi.com/assets/img/logo/13-melbourne-taxi-logo.svg' alt='Book Cabs Melbourne Logo'>
            //         </div>

            //         <div style='background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);'>
            //             <p>Dear " . $new_passenger_name . ",<br/><br/>
            //             Thank you for booking with us. Your booking for <b>" . $new_vehicle . "</b> has been received and confirmed. We will contact you shortly.</p>

            //             <!-- Responsive Table Wrapper -->
            //             <div style='overflow-x: auto; max-width: 100%; -webkit-overflow-scrolling: touch;'>
            //                 <table style='border: 1px solid #999; border-collapse: separate; border-spacing: 0; width: 100%; font-family: Arial, sans-serif; background-color: #f9f9f9; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 5px; overflow: hidden;'>
            //                     <tr style='background-color: #f9522b; color: white;'>
            //                         <td style='padding: 12px;'><b>Passenger Name:</b> " . $new_passenger_name . "</td>
            //                         <td style='padding: 12px;'><b>Mobile No.:</b> " . $new_phone . "</td>
            //                     </tr>
            //                     <tr>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Email ID:</b> " . $new_email . "</td>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Vehicle:</b> " . $new_vehicle . "</td>
            //                     </tr>
            //                     <tr>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Pick Up Location:</b> " . $new_pick_up . "</td>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Drop Location:</b> " . $new_drop_off . "</td>
            //                     </tr>
            //                     <tr>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Date of Booking:</b> " . $new_book_date . "</td>
            //                         <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>Time of Booking:</b> " . $new_book_time . "</td>

            //                     </tr>
            //                     <tr>
            //                     <td style='border-bottom: 1px solid #ddd; padding: 12px;'><b>No Of Passenger:</b> " . $total_passenger . "</td>
            //                     </tr>
            //                 </table>
            //             </div>

            //             <br>
            //             <p style='font-family: Arial, sans-serif; color: #333;'>For any further assistance, feel free to contact us:</p>
            //             <p style='font-family: Arial, sans-serif; color: #333;'>
            //                 <b>Thanks and Regards,</b><br/>
            //                 <b>Book Cabs Melbourne</b><br/>
            //                 Mobile: <a href='tel:+61424124545' style='text-decoration: none; color: #0062a7;'>+61 424124545</a><br/>
            //                 Email: <a href='mailto:info@bookcabsmelbourne.com' style='text-decoration: none; color: #0062a7;'>info@bookcabsmelbourne.com</a><br/>
            //                 Website: <a href='https://13melbourneairporttaxi.com' style='text-decoration: none; color: #0062a7;'>www.13melbourneairporttaxi.com</a>
            //             </p>

            //             <div style='text-align: center; font-size: 12px; color: #999; padding-top: 20px;'>
            //                 &copy; " . date("Y") . " Book Cabs Melbourne. All rights reserved.
            //             </div>
            //         </div>
            //     </div>";
            //     if ($mail->send()) {
            //         // $_SESSION['registrationSuccessMessage'] = "<strong>Thank you for contacting 13Melbourne Airport Taxi.</strong> Your booking has been successfully made. Have a great day!";
            //         // header("Location: " . $_SERVER['PHP_SELF']);
            //         // exit();

            //         $encoded_name = base64_encode($new_passenger_name);
            //         header("Location: thank-you.php?id=" . $encoded_name);
            //         exit();
            //     }
            // } catch (Exception $e) {
            //     $errorMessage = "Mailer Error: " . $mail->ErrorInfo;
            //     echo $errorMessage;
            // }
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
        content="Book now for a Melbourne City Tour with 13 Melbourne Airport Taxi. Experience the city’s top attractions in comfort and style with our reliable taxi service." />
    <meta name="robots" content="index, follow">
    <meta name="keywords"
        content="best cab service in Melbourne, best taxi service melbourne, best taxi in melbourne, taxi to melbourne airport, corporate taxi services melbourne" />

    <meta name="author" content="">
    <title>Book Now | Melbourne City Tour - 13 Melbourne Airport Taxi</title>

    <!-- Open Graph -->
    <meta property="og:title" content="Book Now | Melbourne City Tour - 13 Melbourne Airport Taxi" />
    <meta property="og:site_name" content="13 Melbourne Airport Taxi">
    <meta property="og:url" content="https://13melbourneairporttaxi.com/book-now.php">
    <meta property="og:description"
        content="Book now for a Melbourne City Tour with 13 Melbourne Airport Taxi. Explore top attractions with reliable, comfortable taxi service from professional drivers." />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="https://13melbourneairporttaxi.com/assets/img/logo/logo-taxi-white.svg" />
    <!-- Twitter Code -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Book Now | Melbourne City Tour - 13 Melbourne Airport Taxi">
    <meta name="twitter:description"
        content="Book now for a Melbourne City Tour with 13 Melbourne Airport Taxi. Explore top attractions with reliable, comfortable taxi service from professional drivers.">
    <meta name="twitter:image" content="https://13melbourneairporttaxi.com/assets/img/logo/logo-taxi-white.svg">
    <meta name="twitter:url" content="https://13melbourneairporttaxi.com/book-now.php">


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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <link rel="canonical" href="https://13melbourneairporttaxi.com/book-now.php" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Include Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- Toast -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css" />
    <style>
        .iti {
            width: 100%;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>


    <!-- Schema Org -->
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TaxiService",
  "name": "13 Melbourne Airport Taxi",
  "description": "Book now for a Melbourne City Tour with 13 Melbourne Airport Taxi. Explore top attractions in comfort with our reliable service.",
  "logo": "https://13melbourneairporttaxi.com/assets/img/logo/13-melbourne-taxi-logo.svg",
  "url": "https://13melbourneairporttaxi.com/book-now.php",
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
                <h4>Get Your Cab!</h4>
                <h2>Book Your <span>Ride</span></h2>
                <p>Everything your taxi business <br>needs is already here! </p>
            </div>
        </div>
    </section>
    <!--/.page-header-->

    <div class="taxi-booking padding" style="box-shadow: 0 1rem 3rem 0rem rgba(0,0,0,.175)!important;
    background: #fff;
    border-radius: 23px;">
        <div class="section-heading mb-40 wow fade-in-right text-center" data-wow-delay="200ms">
            <h4><span></span>Quick &amp; Easy Booking</h4>
            <h2>Book Your Cab Online</h2>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    require_once('booking-form.php');
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!--/.booking-form-->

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
        <script src="assets/js/book-ride.js"></script>
        <script src="assets/js/main.js"></script>

        <script
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhNwrkHffWjGzyxCTHj4aTahHM1Al_u0U&libraries=places&callback=initAutocomplete"
            async defer>
            </script>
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
                            alert("Please select location from dropdown");
                            input.value = "";
                            return;
                        }

                        document.getElementById(latId).value =
                            place.geometry.location.lat();

                        document.getElementById(lngId).value =
                            place.geometry.location.lng();
                    });
                }

                // Pickup
                setupAutocomplete(
                    "autocomplete_search",
                    "pickup_lat",
                    "pickup_lng"
                );

                // Drop
                setupAutocomplete(
                    "autocomplete_search1",
                    "drop_lat",
                    "drop_lng"
                );
            }
        </script>


        <!-- <script>
        function disablePast_Date() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById("ride-date").setAttribute("min", today);
        }
    </script>

    <script>
        function disablePastDate() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById("ReturnDate").setAttribute("min", today);
        }
    </script> -->


        <!-- <script>
    flatpickr("#ride-date", {
        enableTime: false,        // Enable time selection
        noCalendar: false,       // Enable calendar for date selection
        dateFormat: "m/d/Y", // Format as MM/DD/YYYY h:i AM/PM
        time_24hr: false,        // 12-hour format with AM/PM
        placeholder: "MM/DD/YYYY", // Placeholder for the input field
        minDate: "today",        // Disable past dates and times (only future selections)
    });
   
    flatpickr("#ride-time", {
        enableTime: true,        // Enable time selection
        noCalendar: true,       // Enable calendar for date selection
        dateFormat: "h:i K", // Format as MM/DD/YYYY h:i AM/PM
        time_24hr: false,        // 12-hour format with AM/PM
        placeholder: "00:00 AM", // Placeholder for the input field
        // minDate: "today",        // Disable past dates and times (only future selections)
    });
</script> -->







        <script>
            const phoneInput = document.querySelector("#phone");

            // Initialize intl-tel-input
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: "in",
                geoIpLookup: function (callback) {
                    fetch('https://ipinfo.io?token=YOUR_TOKEN_HERE') // Replace with your token
                        .then((response) => response.json())
                        .then((data) => callback(data.country))
                        .catch(() => callback("us"));
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            // On form submit, update the input value with the full phone number
            const form = document.getElementById("phone");
            form.addEventListener("submit", (event) => {
                event.preventDefault(); // Prevent the default form submission
                const fullNumber = iti.getNumber(); // Get the full phone number with country code
                phoneInput.value = fullNumber; // Update the input value

                // Submit the form after updating the value
                form.submit();
            });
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


</body>

</html>