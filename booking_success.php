<?php
session_start();

// Get booking details from session or URL parameters
$booking_id = isset($_GET['booking_id']) ? $_GET['booking_id'] : '';
$pickup = isset($_GET['pickup']) ? $_GET['pickup'] : '';
$dropoff = isset($_GET['dropoff']) ? $_GET['dropoff'] : '';
$fare = isset($_GET['fare']) ? $_GET['fare'] : '';

// If no booking details, redirect to home
if (empty($booking_id)) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Successful - Yango Premium</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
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
            font-size: 1.8rem;
            font-weight: 700;
            color: #667eea;
        }

        .logo i {
            margin-right: 0.5rem;
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .main-container {
            padding-top: 100px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        .success-header {
            margin-bottom: 2rem;
        }

        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .success-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #28a745;
            margin-bottom: 0.5rem;
        }

        .success-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .booking-details {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0;
            padding: 0.75rem 0;
            border-bottom: 1px solid #dee2e6;
        }

        .detail-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.2rem;
            color: #28a745;
        }

        .detail-label {
            font-weight: 600;
            color: #495057;
            display: flex;
            align-items: center;
        }

        .detail-label i {
            margin-right: 0.5rem;
            color: #667eea;
        }

        .detail-value {
            color: #212529;
            font-weight: 500;
        }

        .status-section {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .status-card {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #2196f3;
        }

        .status-card.driver {
            background: linear-gradient(135deg, #fff3e0 0%, #ffcc02 100%);
            border-left-color: #ff9800;
        }

        .status-title {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .status-title.driver {
            color: #f57c00;
        }

        .status-title i {
            margin-right: 0.5rem;
        }

        .status-text {
            color: #424242;
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .action-button {
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .primary-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .primary-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .secondary-button {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
        }

        .secondary-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(108, 117, 125, 0.3);
        }

        .support-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
        }

        .support-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .support-email {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .support-email:hover {
            text-decoration: underline;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin: 1rem 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            width: 75%;
            animation: progress 2s ease-in-out;
        }

        @keyframes progress {
            from { width: 0%; }
            to { width: 75%; }
        }

        @media (max-width: 768px) {
            .success-card {
                margin: 1rem;
                padding: 2rem;
            }
            
            .status-section {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .nav-links {
                display: none;
            }
            
            .success-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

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
        <div class="success-card">
            <div class="success-header">
                <div class="success-icon">✅</div>
                <h1 class="success-title">Booking Confirmed!</h1>
                <p class="success-subtitle">Your premium ride is on the way</p>
            </div>

            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>

            <div class="booking-details">
                <div class="detail-row">
                    <span class="detail-label">
                        <i class="fas fa-hashtag"></i> Booking ID
                    </span>
                    <span class="detail-value">#<?php echo htmlspecialchars($booking_id); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">
                        <i class="fas fa-map-marker-alt"></i> Pickup Location
                    </span>
                    <span class="detail-value"><?php echo htmlspecialchars($pickup); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">
                        <i class="fas fa-flag-checkered"></i> Destination
                    </span>
                    <span class="detail-value"><?php echo htmlspecialchars($dropoff); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">
                        <i class="fas fa-dollar-sign"></i> Estimated Fare
                    </span>
                    <span class="detail-value">$<?php echo htmlspecialchars($fare); ?></span>
                </div>
            </div>

            <div class="status-section">
                <div class="status-card">
                    <div class="status-title">
                        <i class="fas fa-clock"></i> Estimated Arrival
                    </div>
                    <div class="status-text">5-10 minutes</div>
                </div>
                <div class="status-card driver">
                    <div class="status-title driver">
                        <i class="fas fa-user-tie"></i> Driver Details
                    </div>
                    <div class="status-text">Will contact you shortly</div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="index.php" class="action-button primary-button">
                    <i class="fas fa-car"></i> Book Another Ride
                </a>
                <a href="my_bookings.php" class="action-button secondary-button">
                    <i class="fas fa-list"></i> View My Bookings
                </a>
            </div>

            <div class="support-section">
                <p class="support-text">Need help? Contact our premium support team</p>
                <a href="mailto:support@yangopremium.com" class="support-email">
                    <i class="fas fa-envelope"></i> support@yangopremium.com
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh page every 30 seconds to check booking status
        setTimeout(function() {
            // You can add AJAX call here to check booking status
            console.log("Checking booking status...");
        }, 30000);

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate elements on load
            const elements = document.querySelectorAll('.detail-row, .status-card');
            elements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    element.style.transition = 'all 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>

</body>
</html>
