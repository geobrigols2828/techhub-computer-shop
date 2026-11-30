
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECHHUB Computer Shop</title>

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

        /* Navigation */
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

        /* Banner */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            background:
                linear-gradient(90deg,
                rgba(4,12,27,0.95),
                rgba(4,12,27,0.55)),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085')
                center/cover no-repeat;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #168cff;
        }

        .hero h2 {
            font-size: 25px;
            margin-bottom: 20px;
            color: #168cff;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #d0d8e5;
            margin-bottom: 30px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #168cff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-right: 10px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0065c9;
            transform: translateY(-3px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #168cff;
        }

        .btn-outline:hover {
            background: #168cff;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #101b2d;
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

            .hero h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION MENU -->
    <nav>
        <div class="logo">TECHHUB.</div>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('products') }}">Products</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
    </nav>

    <!-- LANDING PAGE BANNER -->
    <section class="hero">
        <div class="hero-content">

            <!-- WELCOME MESSAGE -->
            <h2>WELCOME TO TECHHUB!</h2>

            <!-- BUSINESS NAME -->
            <h1>
                YOUR TRUSTED <span>COMPUTER SHOP</span>
            </h1>

            <!-- TAGLINE -->
            <h2>Your Technology, Our Priority.</h2>

            <!-- BUSINESS INTRODUCTION -->
            <p>
                Welcome to TECHHUB Computer Shop, your one-stop
                destination for quality computers, laptops,
                computer accessories, and technology solutions.

                We provide reliable products and affordable
                computer services to help students, professionals,
                gamers, and businesses stay connected and productive.
            </p>

            <!-- CALL TO ACTION BUTTONS -->
            <a href="{{ route('products') }}" class="btn">
                SHOP NOW
            </a>

            <a href="{{ route('about') }}" class="btn btn-outline">
                LEARN MORE
            </a>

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
