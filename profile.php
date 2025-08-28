<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

// Database connection setup
$host = "localhost";
$user = "root";
$password = ""; // Replace with your MySQL password
$dbname = "onecart_db";

// Connect to the database
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    $message = "User not found!";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - OneCart</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .profile-container {
            display: flex;
            margin: 20px;
        }
        .sidebar {
            width: 250px;
            background: #333;
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-right: 20px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: #555;
        }
        .main-content {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #ddd;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #333;
        }
        .profile-info {
            margin-bottom: 20px;
            color: #000;
        }
        .profile-info h3 {
            margin-bottom: 10px;
        }
        .profile-info p {
            margin: 5px 0;
        }
        .update-btn {
  background-color: #4CAF50; /* Green background */
  color: white; /* White text */
  padding: 10px 20px; /* Padding around the text */
  text-align: center; /* Center align text */
  text-decoration: none; /* Remove underline */
  border-radius: 5px; /* Rounded corners */
  font-size: 16px; /* Font size */
  transition: background-color 0.3s ease, transform 0.3s ease; /* Smooth transition effects */
}

.update-btn:hover {
  background-color: #45a049; /* Darker green on hover */
  transform: scale(1.05); /* Slight zoom effect */
}

.update-btn:active {
  background-color: #3e8e41; /* Even darker green when clicked */
}

        
    </style>
</head>
<body>
    <header>
            <div class="logo-container">
            <img src="logo1.png" alt="OneCart Logo" class="logo">
        </div>
        <div class="login-container"></div>
        <marquee class="marquee">Welcome to ONECART - Search Products from Multiple Stores!</marquee>
        <nav>
            <a href="index.php">Home</a>
            <a href="#" id="contactLink">Contact</a>
            <a href="profile.php" class="login-btn"><i class="fas fa-user"></i></a>
            <a href="logout.php"><img src="logout.png" alt="Logout" height="15px"></a>
        </nav>
    </header>

    <div class="profile-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="change_pass.php"><i class="fas fa-cog"></i> Change Password</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="profile-header">
                <div class="profile-pic">
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="profile-info">
                <h3>Personal Information</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Joined:</strong> <?php echo date("F j, Y", strtotime($user['created_at'])); ?></p>
            </div>

            <div class="settings">
                <h3>Settings</h3>
                <a href="update_profile.php" class="update-btn">Update Profile</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p class="copyright">&copy; 2025 OneCart. All Rights Reserved.</p>
    </footer>
</body>
</html>