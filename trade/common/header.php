<?php
// tradefinder-header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #0d0d0d;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 60px;
            background: linear-gradient(90deg, #0d0d0d, #151515);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo img {
            height: 38px;
        }
        .logo span {
            font-size: 22px;
            font-weight: 700;
            color: white;
        }
        .logo span strong {
            color: #007bff; /* blue for "No. 1" style */
        }
        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        nav a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: 500;
            transition: 0.3s;
        }
        nav a:hover {
            color: #007bff;
        }
        .buy-now {
            padding: 8px 20px;
            border: 1.5px solid #007bff;
            border-radius: 25px;
            background: transparent;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .buy-now:hover {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="./assets/images/logo/logo_black.svg" alt="TradeFinder Logo">
        <img src="./assets/images/logo/tradefinder_black.svg" alt="Logo">

    </div>
    <nav>
        <a href="#">Blog</a>
        <a href="#">Updates</a>
        <a href="#">Testimonial</a>
        <a href="#">Login</a>
        <a href="#" class="buy-now"><i class="fa-solid fa-wallet"></i> Buy Now</a>
    </nav>
</header>

</body>
</html>
