
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products | TECHHUB Computer Shop</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #080e1a;
            color: white;
        }

        /* NAVIGATION */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: #101b2d;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #168cff;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        nav ul li a:hover {
            color: #168cff;
        }

        /* PAGE HEADER */
        .page-header {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #101b2d, #063c78);
        }

        .page-header h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .page-header span {
            color: #168cff;
        }

        .page-header p {
            color: #d0d8e5;
            font-size: 16px;
        }

        /* PRODUCTS SECTION */
        .products {
            padding: 60px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            color: #168cff;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .product-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        /* PRODUCT CARD */
        .product-card {
            background: #101b2d;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #243b59;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: #168cff;
            box-shadow: 0 10px 25px rgba(22,140,255,0.15);
        }

        .product-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .product-info {
            padding: 25px;
        }

        .product-info h3 {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .product-info p {
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .price {
            color: #168cff;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .product-btn {
            display: inline-block;
            text-decoration: none;
            background: #168cff;
            color: white;
            padding: 12px 22px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .product-btn:hover {
            background: #0065c9;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            background: #101b2d;
            color: #aaa;
            margin-top: 30px;
        }

        /* RESPONSIVE DESIGN */
        @media(max-width: 900px) {
            .product-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 20px;
            }

            nav ul {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .product-container {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav>
        <div class="logo">TECHHUB.</div>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('products') }}">Products</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
    </nav>

    <!-- PAGE HEADER -->
    <section class="page-header">
        <h1>OUR <span>PRODUCTS</span></h1>
        <p>Discover quality computers and accessories at TECHHUB.</p>
    </section>

    <!-- PRODUCTS -->
    <section class="products">

        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Quality technology for work, study, and gaming.</p>
        </div>

        <div class="product-container">

            <!-- PRODUCT 1 -->
            <div class="product-card">

                <img
                    src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7"
                    alt="Gaming Desktop Computer">

                <div class="product-info">
                    <h3>Gaming Desktop PC</h3>

                    <p>
                        A powerful desktop computer designed
                        for gaming, multitasking, and demanding
                        applications. Perfect for gamers and
                        professionals.
                    </p>

                    <div class="price">₱45,999</div>

                    <a href="{{ route('contact') }}" class="product-btn">
                        Inquire Now
                    </a>
                </div>
            </div>

            <!-- PRODUCT 2 -->
            <div class="product-card">

                <img
                    src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853"
                    alt="Laptop Computer">

                <div class="product-info">
                    <h3>Professional Laptop</h3>

                    <p>
                        A portable and reliable laptop suitable
                        for students, office workers, online
                        classes, and everyday productivity.
                    </p>

                    <div class="price">₱32,999</div>

                    <a href="{{ route('contact') }}" class="product-btn">
                        Inquire Now
                    </a>
                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="product-card">

                <img
                    src="https://images.unsplash.com/photo-1587829741301-dc798b83add3"
                    alt="Mechanical Gaming Keyboard">

                <div class="product-info">
                    <h3>Mechanical Gaming Keyboard</h3>

                    <p>
                        A durable mechanical keyboard with
                        responsive keys, comfortable typing,
                        and a stylish design for gaming
                        and everyday computer use.
                    </p>

                    <div class="price">₱1,299</div>

                    <a href="{{ route('contact') }}" class="product-btn">
                        Inquire Now
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 TECHHUB Computer Shop by Geo-Ong.
            All Rights Reserved.
        </p>
    </footer>

</body>
</html>
