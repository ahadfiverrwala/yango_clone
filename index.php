<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once 'config.php';

$successMessage = "";

// Handle ride booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_ride'])) {
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    
    // Calculate estimated fare (you can modify this logic)
    $estimated_fare = rand(10, 50); // Random fare between $10-$50

    // Insert the ride booking into the database
    $sql = "INSERT INTO ride_bookings (pickup, dropoff, fare) VALUES ('$pickup', '$dropoff', $estimated_fare)";

    if ($conn->query($sql) === TRUE) {
        $booking_id = $conn->insert_id;
        // Redirect to success page with booking details
        header("Location: booking_success.php?booking_id=" . $booking_id . "&pickup=" . urlencode($pickup) . "&dropoff=" . urlencode($dropoff) . "&fare=" . $estimated_fare);
        exit();
    } else {
        $successMessage = "Error booking ride: " . $conn->error;  // Error message
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yango Premium - Book Your VIP Ride</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            color: #333;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            pointer-events: none;
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 80%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo i {
            margin-right: 0.8rem;
            font-size: 2.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .nav-links a:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .main-container {
            padding-top: 120px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .hero-section {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .booking-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-radius: 25px;
            padding: 3.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .booking-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .card-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .card-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.8rem;
        }

        .card-subtitle {
            color: #666;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .input-group {
            margin-bottom: 2rem;
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 1.2rem 1.2rem 1.2rem 3.5rem;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .input-field:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1.3rem;
            transition: all 0.3s;
        }

        .input-field:focus + .input-icon {
            color: #764ba2;
            transform: translateY(-50%) scale(1.1);
        }

        .book-button {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .book-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .book-button:hover::before {
            left: 100%;
        }

        .book-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .fare-display {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(240, 147, 251, 0.3);
            position: relative;
            overflow: hidden;
        }

        .fare-display::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .fare-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 0.8rem;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .fare-amount {
            font-size: 2.5rem;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 2.5rem;
        }

        .feature {
            text-align: center;
            padding: 1.5rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 15px;
            transition: all 0.3s;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .feature:hover {
            transform: translateY(-5px);
            background: rgba(102, 126, 234, 0.1);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .feature:hover .feature-icon {
            transform: scale(1.1);
            color: #764ba2;
        }

        .feature-text {
            font-size: 1rem;
            color: #666;
            font-weight: 500;
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .login-link a:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .success-message {
            background: linear-gradient(135deg, #51cf66 0%, #40c057 100%);
            color: white;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: none;
            box-shadow: 0 5px 15px rgba(81, 207, 102, 0.3);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .booking-card {
                margin: 1rem;
                padding: 2.5rem;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                display: none;
            }

            .card-title {
                font-size: 2rem;
            }

            .logo {
                font-size: 1.5rem;
            }

            .logo i {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .booking-card {
                padding: 2rem;
            }

            .card-title {
                font-size: 1.8rem;
            }

            .hero-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <nav class="navbar">
        <div class="nav-content">
            <div class="logo">
                <i class="fas fa-car"></i>
                Yango Premium
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="hero-section">
            <h1 class="hero-title">Premium Ride Experience</h1>
            <p class="hero-subtitle">Book your VIP ride with luxury and comfort</p>
        </div>

        <div class="booking-card">
            <div class="card-header">
                <h2 class="card-title">Book Your Ride</h2>
                <p class="card-subtitle">Enter your pickup and destination</p>
            </div>

            <?php if ($successMessage) { ?>
                <div class="success-message">
                    <i class="fas fa-info-circle"></i> <?php echo $successMessage; ?>
                </div>
            <?php } ?>

            <form method="POST" action="index.php">
                <div class="input-group">
                    <input type="text" class="input-field" id="pickup" name="pickup" placeholder="Enter Pickup Location" required>
                    <i class="fas fa-map-marker-alt input-icon"></i>
                </div>
                
                <div class="input-group">
                    <input type="text" class="input-field" id="dropoff" name="dropoff" placeholder="Enter Destination" required>
                    <i class="fas fa-flag-checkered input-icon"></i>
                </div>
                
                <button type="submit" name="book_ride" class="book-button">
                    <i class="fas fa-car"></i> Book Premium Ride
                </button>
            </form>

            <div class="fare-display">
                <div class="fare-label">Estimated Fare</div>
                <div class="fare-amount">$<span id="fareEstimate">25</span></div>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-text">Safe & Secure</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="feature-text">24/7 Service</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="feature-text">Premium Quality</div>
                </div>
            </div>

            <div class="login-link">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('pickup').addEventListener('input', estimateFare);
        document.getElementById('dropoff').addEventListener('input', estimateFare);

        function estimateFare() {
            const pickup = document.getElementById('pickup').value;
            const dropoff = document.getElementById('dropoff').value;

            if (pickup && dropoff) {
                // Enhanced fare estimation with more realistic pricing
                const baseFare = 15;
                const distanceMultiplier = Math.random() * 2 + 0.5;
                const timeMultiplier = Math.random() * 0.5 + 0.8;
                const estimatedFare = Math.round((baseFare * distanceMultiplier * timeMultiplier) + Math.random() * 20);
                document.getElementById('fareEstimate').innerText = estimatedFare;
            }
        }

        // Initialize fare estimation
        estimateFare();
    </script>

</body>
</html>

<?php
$conn->close();
?>
