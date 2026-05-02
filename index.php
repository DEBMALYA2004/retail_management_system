<?php
// You can later add PHP logic here (e.g., session handling, dynamic content).
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to RetailCo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">RetailCo</a>
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="auth/login.php">Login</a></li>
                <li><a href="auth/register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Home Section -->
        <section id="home">
            <div class="container">
                <h1>Welcome to Our Store!</h1>
                <p>Your one-stop shop for everything you need. We provide the best quality products at the most affordable prices.</p>
                
                <div class="card-container" style="margin-top: 2rem;">
                     <div class="card">
                        <h3>Latest Electronics</h3>
                        <p>Discover cutting-edge technology and gadgets.</p>
                    </div>
                     <div class="card">
                        <h3>Fashionable Apparel</h3>
                        <p>Find your new favorite look in our collection.</p>
                    </div>
                     <div class="card">
                        <h3>Fresh Groceries</h3>
                        <p>Quality produce delivered right to your door.</p>
                    </div>
                    <div class="card">
                        <h3>Register and login to discover more.....</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="section-bg">
            <div class="container">
                <h1>About Our Company</h1>
                <p>Founded in 2025, RetailCo has been a leader in providing high-quality products to customers nationwide. Our mission is to blend quality, affordability, and exceptional customer service.</p>
                <p>We believe in a customer-first approach, ensuring that every interaction and every product meets the highest standards of excellence. Our team is dedicated to sourcing the best items and creating a seamless shopping experience for you.</p>
            </div>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 RetailCo. All Rights Reserved.</p>
    </footer>
</body>
</html>
