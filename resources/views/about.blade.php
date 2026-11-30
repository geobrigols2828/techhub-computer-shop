
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | TECHHUB Computer Shop</title>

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
        }

        /* ABOUT SECTION */
        .about {
            display: flex;
            align-items: center;
            gap: 50px;
            padding: 70px 8%;
        }

        .about img {
            width: 45%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #168cff;
        }

        .about-content {
            flex: 1;
        }

        .about-content h2 {
            font-size: 30px;
            color: #168cff;
            margin-bottom: 20px;
        }

        .about-content p {
            line-height: 1.8;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        /* VISION AND MISSION */
        .values {
            display: flex;
            gap: 25px;
            padding: 30px 8% 70px;
        }

        .value-card {
            flex: 1;
            background: #101b2d;
            padding: 30px;
            border-radius: 12px;
            border-bottom: 4px solid #168cff;
        }

        .value-card h2 {
            color: #168cff;
            margin-bottom: 15px;
        }

        .value-card p {
            color: #cbd5e1;
            line-height: 1.8;
        }

        /* GOALS */
        .goals {
            padding: 50px 8%;
            background: #101b2d;
        }

        .goals h2 {
            text-align: center;
            color: #168cff;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .goals ul {
            max-width: 750px;
            margin: auto;
        }

        .goals li {
            margin-bottom: 18px;
            line-height: 1.6;
            color: #d0d8e5;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            background: #080e1a;
            color: #aaa;
        }

        @media(max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 20px;
            }

            nav ul {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .about, .values {
                flex-direction: column;
            }

            .about img {
                width: 100%;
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
        <h1>ABOUT <span>TECHHUB</span></h1>
        <p>Learn more about our company and what we do.</p>
    </section>

    <!-- COMPANY BACKGROUND -->
    <section class="about">

        <img
            src="https://images.unsplash.com/photo-1497366754035-f200968a6e72"
            alt="Modern computer shop workspace">

        <div class="about-content">

            <h2>Who We Are</h2>

            <p>
                TECHHUB Computer Shop is a computer retail
                business dedicated to providing quality
                technology products and reliable computer
                services to our customers.
            </p>

            <p>
                Established with the goal of making technology
                more accessible and affordable, TECHHUB offers
                computers, laptops, computer accessories,
                and other essential technology products.
            </p>

            <p>
                We aim to serve students, professionals,
                gamers, and businesses by providing dependable
                products, friendly customer service, and
                practical technology solutions.
            </p>

        </div>
    </section>

    <!-- VISION AND MISSION -->
    <section class="values">

        <div class="value-card">
            <h2>Our Vision</h2>

            <p>
                To become a trusted and leading computer shop
                known for providing quality technology products,
                affordable prices, and excellent customer
                service while helping people embrace the
                digital world.
            </p>
        </div>

        <div class="value-card">
            <h2>Our Mission</h2>

            <p>
                Our mission is to provide reliable computers,
                laptops, accessories, and technology services
                that meet the needs of our customers. We are
                committed to delivering affordable solutions,
                quality products, and customer satisfaction.
            </p>
        </div>

    </section>

    <!-- BUSINESS GOALS -->
    <section class="goals">

        <h2>Our Business Goals</h2>

        <ul>
            <li>
                <strong>Quality Products:</strong>
                Offer reliable and high-quality computers,
                laptops, and accessories.
            </li>

            <li>
                <strong>Customer Satisfaction:</strong>
                Provide friendly, helpful, and professional
                customer service.
            </li>

            <li>
                <strong>Affordable Prices:</strong>
                Make technology accessible through
                competitive and reasonable pricing.
            </li>

            <li>
                <strong>Technology Services:</strong>
                Provide computer repair, upgrades,
                and software installation services.
            </li>

            <li>
                <strong>Business Growth:</strong>
                Expand our products and services while
                building long-term customer relationships.
            </li>
        </ul>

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
