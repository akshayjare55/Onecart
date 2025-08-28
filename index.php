<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OneCart - Product Search</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
 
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
            <a href="profile.php" class="login-btn"><i class="fas fa-user"></i></a>
            <a href="logout.php"><img src="logout.png" alt="Logout" height="15px"></a>
        </nav>
    </header>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("searchInput");
            const searchButton = document.getElementById("searchButton");
    
            searchInput.addEventListener("keypress", function (event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                    searchButton.click(); // Triggers the existing search function
                }
            });
        });
    </script>
    

    <main>

        <div class="search-bar">
            <input id="searchInput" type="text" placeholder="Search for products...">
            <button id="searchButton">Search</button>
        </div>
        <h2>Find Your Desired Products</h2>

    
        <div id="productResults">
            <div id="amazonResults">
                <h3>Amazon Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="flipkartResults">
                <h3>Flipkart Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="jiomartResults">
                <h3>JioMart Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="tataneuResults">
                <h3>Tata Neu Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="myntraResults">
                <h3>Myntra Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="cromaResults">
                <h3>Croma Results</h3>
                <div class="results-container"></div>
            </div>
            <div id="relianceResults">
                <h3>Reliance Digital Results</h3>
                <div class="results-container"></div>
            </div>
        </div>        
        
    </main>

    <script src="script.js"></script>
    
</body>
<section class="footers">
    <footer class="footer">
 
      <!-- Social Media Follow Section -->
          <div class="follow">
              
              <ul class="wrapper-footer">
                  <li class="icon facebook">
                      <span class="tooltip">Facebook</span>
                      <a href="https://www.facebook.com/profile.php?id=61572422802524" target="_blank" rel="noopener noreferrer">
                          <i class="fab fa-facebook-f"></i>
                      </a>
                  </li>
                  <li class="icon twitter">
                      <span class="tooltip">Twitter</span>
                      <a href="https://x.com/DealOnPricify" target="_blank" rel="noopener noreferrer">
                          <i class="fab fa-twitter"></i>
                      </a>
                  </li>
                  <li class="icon instagram">
                      <span class="tooltip">Instagram</span>
                      <a href="https://www.instagram.com/onecartshoppings/" target="_blank" rel="noopener noreferrer">
                          <i class="fab fa-instagram"></i>
                      </a>
                  </li>
                  <li class="icon whatsapp">
                      <span class="tooltip">WhatsApp</span>
                      <a href="https://wa.me/7378598177" target="_blank" rel="noopener noreferrer">
                          <i class="fab fa-whatsapp"></i>
                      </a>
                  </li>
              </ul>
          </div>
      
  
          
          <p class="copyright">&copy; 2025 Pricify. All Rights Reserved.</p>
        </footer>
    </section>

</html>
