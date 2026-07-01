<!-- Display success or error message -->
<?php if ($registrationSuccessMessage): ?>
    <div id="successMessage" class="alert alert-success">
        <?php echo $registrationSuccessMessage; ?>
    </div>
<?php endif; ?>
<?php if ($errorMessage): ?>
    <div id="errorMessage" class="alert alert-danger">
        <?php echo $errorMessage; ?>
    </div>
<?php endif; ?>

<form action="<?php echo $_SERVER['PHP_SELF'] ?> " method="POST">
    <div class="taxi-booking-form">

        <div class="form-field">
            <i class="las la-user-tie"></i>
            <input type="text" id="full-name" name="passenger_name" class="form-control" placeholder="Enter Full Name"
                required="">
        </div>
        <div class="form-field">
            <i class="las la-envelope-open"></i>
            <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" required="">
        </div>
        <div class="form-field">
            <i class="las la-solid la-tty" style="color: #fad52e;"></i>
            <span id="phone-flag">
                <input type="tel" id="phone" name="phone" class="form-control"
                    title="Please enter a valid phone number (10 digits, starting with 6, 7, 8, or 9)"
                    placeholder="Phone Number" required="required">
            </span>
        </div>
        <div class="form-field">
            <i class="las la-tags"></i>
            <select name="vehicle" id="package-type" class="niceSelect">
                <option value="Standard" selected="selected" disabled="disabled">Vehicle Type*</option>
                <option value="Sedan">Sedan Taxi</option>
                <option value="SUV/Wagon"> SUV/Wagon Taxi</option>
                <option value="Premium">Premium Taxi</option>
                <option value="Maxi">Maxi Taxi</option>

            </select>
        </div>
        <div class="form-field">
            <i class="las la-user-friends"></i>
            <select name="total_passenger" id="passengers" class="niceSelect">
                <option value="Number of Passenger" selected="selected" disabled="disabled">Number of Passenger *
                </option>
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
            <input type="text" id="autocomplete_search" name="pick_up" class="form-control"
                placeholder="Pick of Location*">
        </div>
        <div class="form-field">
            <i class="las la-map-marker"></i>
            <input type="text" id="autocomplete_search1" name="drop_off" class="form-control"
                placeholder="Drop off Location*">
            <input type="hidden" id="long" name="long" />
        </div>
        <div class="form-field">
            <i class="las la-calendar"></i>
            <input type="text" id="ride-date" onfocus="disablePast_Date()" name="book_date"
                class="form-control date-picker" placeholder="MM/DD/YYYY" required>
        </div>
        <div class="form-field">
            <i class="las la-clock" id="clock"></i>
            <input type="text" id="time" name="book_time" style="background-color:#fff;"
                class="form-control time-picker" placeholder="00:00 AM" required>
        </div>
        <div class="form-field">
            <i class="las la-edit" id="clock"></i>
            <input type="textarea" id="text-area" name="message" class="form-control" placeholder="Driver Note">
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

            <div class="g-recaptcha" data-sitekey="<?php echo $site_Key; ?>" data-callback="callback"
                style="border:none;">
            </div>
        </div>


        <div class="form-field">
            <button id="submit" class="booking-btn" disabled type="submit">Booking</button>
        </div>
    </div>
    <div id="form-messages" class="alert" role="alert"></div>
</form><!-- Booking Form -->