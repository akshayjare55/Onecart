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

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $user_id = $_SESSION['user_id'];

    // Update user information
    $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$user_id'";
    if ($conn->query($sql)) {
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile: " . $conn->error;
    }
}

// Fetch current user data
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
    <title>Update Profile - OneCart</title>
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
        .update-profile-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .update-profile-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .update-profile-container form {
            display: flex;
            flex-direction: column;
        }
        .update-profile-container input {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .update-profile-container button {
            padding: 10px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .update-profile-container button:hover {
            background: #555;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #333;
            text-decoration: none;
        }
        .back-btn:hover {
            text-decoration: underline;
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

    <div class="update-profile-container">
        <h2>Update Profile</h2>

        <!-- Display message -->
        <?php if (!empty($message)): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <!-- Update profile form -->
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            <input type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            <button type="submit">Update Profile</button>
        </form>

        <a href="profile.php" class="back-btn">Back to Profile</a>
    </div>

    <footer class="footer">
        <p class="copyright">&copy; 2025 OneCart. All Rights Reserved.</p>
    </footer>
</body>
</html>