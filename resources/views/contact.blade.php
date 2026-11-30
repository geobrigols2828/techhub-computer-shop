
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | TECHHUB Computer Shop</title>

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

        /* CONTACT CONTAINER */
        .contact-container {
            display: flex;
            gap: 40px;
            padding: 60px 8%;
        }

        /* CONTACT INFORMATION */
        .contact-info {
            flex: 1;
        }

        .contact-info h2 {
            color: #168cff;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .info-card {
            background: #101b2d;
            padding: 20px;
            margin-bottom: 18px;
            border-radius: 10px;
            border-left: 4px solid #168cff;
        }

        .info-card h3 {
            color: #168cff;
            margin-bottom: 10px;
        }

        .info-card p {
            color: #d0d8e5;
            line-height: 1.7;
        }

        .info-card a {
            color: #d0d8e5;
            text-decoration: none;
        }

        .info-card a:hover {
            color: #168cff;
        }

        /* CONTACT FORM */
        .contact-form {
            flex: 1;
            background: #101b2d;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #243b59;
        }

        .contact-form h2 {
            color: #168cff;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #344b68;
            border-radius: 6px;
            background: #080e1a;
            color: white;
            outline: none;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #168cff;
        }

        .form-group textarea {
            height: 130px;
            resize: vertical;
        }

        /* SUBMIT BUTTON */
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #168cff;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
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

        /* RESPONSIVE */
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

            .contact-container {
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    
    <nav>
        <div class="logo">TECHHUB.</div>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('products') }}">Products</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
    </nav>

    
    <section class="page-header">
        <h1>CONTACT <span>US</span></h1>
        <p>Have questions? We'd love to hear from you!</p>
    </section>

    
    <section class="contact-container">

        
        <div class="contact-info">

            <h2>Get In Touch</h2>

            <!-- ADDRESS -->
            <div class="info-card">
                <h3>Business Address</h3>
                <p>
                    D-4 Calugmaan, Nasipit
                </p>
            </div>

            
            <div class="info-card">
                <h3>Contact Number</h3>
                <p>
                    +63 912 345 6789
                </p>
            </div>

            
            <div class="info-card">
                <h3>Email Address</h3>
                <p>
                    geobrigole@example.com
                </p>
            </div>

            <!-- SOCIAL MEDIA -->
            <div class="info-card">
                <h3>Follow Us</h3>
                <p>
                    Facebook:
                    <a href="https://www.facebook.com/"
                       target="_blank">
                        TECHHUB Computer Shop
                    </a>
                </p>

                <p>
                    Instagram:
                    <a href="https://www.instagram.com/"
                       target="_blank">
                        @techhub_computershop
                    </a>
                </p>
            </div>

        </div>

        
        <div class="contact-form">

            <h2>Send Us a Message</h2>

            <form>

                
                <div class="form-group">
                    <label for="name">Customer Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        required>
                </div>

                
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        required>
                </div>

                
                <div class="form-group">
                    <label for="message">Message</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="Write your message here..."
                        required></textarea>
                </div>

                
                <button type="submit" class="submit-btn">
                    SEND MESSAGE
                </button>

            </form>

        </div>

    </section>

    
    <footer>
        <p>
            &copy; 2026 TECHHUB Computer Shop by Geo-Ong.
            All Rights Reserved.
        </p>
    </footer>

</body>
</html>
