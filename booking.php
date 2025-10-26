<?php
session_start();
include_once("connection/connection.php");
$con = connection();

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST["submit"])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $service = $_POST['service'];
    $appointmentType = $_POST['appointmentType'];

    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO `customer`(`user_id`, `first_name`, `last_name`, `address`, `phone_number`, `appointment_date`, `appointment_time`, `service_type`, `appointment_type`, `status`, `added_at`) VALUES ('$user_id', '$firstName', '$lastName', '$address', '$phone', '$date', '$time', '$service', '$appointmentType', 'pending', NOW())";

    $con->query($sql) or die(mysqli_error($con));
    echo "<script>
        alert('Appointment booked successfully!');
        window.location.href='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cssnew/booking_new.css">
    
</head>
<body>
    <div class="booking-container">
        <div class="booking-sidebar">
            <div class="booking-header">
                <h1>Schedule Your Service</h1>
                <p>Book your appointment with our expert team for professional technical services</p>
            </div>
            <div class="booking-steps">
                <div class="step-item active">
                    <div class="step-number">1</div>
                    <div class="step-text">Personal Information</div>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-text">Choose Service</div>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-text">Select Date & Time</div>
                </div>
            </div>
        </div>
        <div class="booking-main">
            <form id="appointmentForm" action="" method="POST">
            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" class="form-control" required placeholder="Enter your first name">
                </div>

                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName" class="form-control" required placeholder="Enter your last name">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required placeholder="Enter your complete address"></textarea>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" required placeholder="Enter your phone number">
                </div>
            </div>

            <div class="form-section">
                <h3>Service Selection</h3>
                <div class="service-cards">
                    <div class="service-card" data-service="Egg Hatching">
                        <i class="fas fa-egg"></i>
                        <h4>Egg Hatching</h4>
                        <p>Professional egg hatching services</p>
                    </div>
                    <div class="service-card" data-service="Calibration">
                        <i class="fas fa-tools"></i>
                        <h4>Calibration</h4>
                        <p>Precision calibration services</p>
                    </div>
                    <div class="service-card" data-service="Repair">
                        <i class="fas fa-wrench"></i>
                        <h4>Repair</h4>
                        <p>Expert repair services</p>
                    </div>
                </div>
                <input type="hidden" id="service" name="service" required>
            </div>

            <div class="form-section">
                <h3>Appointment Details</h3>
                <div class="form-group">
                    <label for="date">Preferred Date</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="time">Preferred Time</label>
                    <select id="time" name="time" class="form-control" required>
                        <option value="">Select time</option>
                        <option value="AM">Morning (AM)</option>
                        <option value="PM">Afternoon (PM)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="appointmentType">Appointment Type</label>
                    <select id="appointmentType" name="appointmentType" class="form-control" required>
                        <option value="">Select appointment type</option>
                        <option value="inhouse">In-house Service</option>
                        <option value="home-service">Home Service</option>
                    </select>
                </div>
            </div>

            <div class="form-submit">
                <button type="submit" name="submit" id="submitBtn" class="submit-button">
                    <span>Book Appointment</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</body>
</html>