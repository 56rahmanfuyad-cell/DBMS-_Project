<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>craVe y@rd | Premium Cloud Kitchen</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #000; color: #fff; scroll-behavior: smooth; }

        /* Navigation Bar for Top-Left Logo */
        nav {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            align-items: center;
            z-index: 10;
        }

        .logo {
            width: 220px; /* Bigger size as requested */
            height: auto;
            transition: 0.3s;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('assets/kitchen_bg.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero h1 { font-size: 90px; color: #ffcc00; margin-top: 50px; }
        
        .btn-container { display: flex; gap: 20px; margin-top: 30px; }
        .btn { 
            padding: 15px 35px; 
            border-radius: 50px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.4s;
        }
        .btn-primary { background: #ffcc00; color: #000; }
        .btn-secondary { border: 2px solid #fff; color: #fff; }

        /* Showcase Section */
        .showcase {
            padding: 100px 10% ;
            background: #111;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .showcase-text h2 { color: #ffcc00; font-size: 40px; margin-bottom: 20px; }
        .showcase-text p { color: #ccc; line-height: 1.8; margin-bottom: 20px; font-size: 18px; }

        footer {
            background: #000;
            padding: 40px;
            border-top: 2px solid #ffcc00;
            text-align: center;
        }
        .contact-link { color: #ffcc00; text-decoration: none; margin: 0 15px; }
    </style>
</head>
<body>

    <!-- TOP LEFT LOGO -->
    <nav>
        <img src="assets/logo.png" alt="craVe y@rd Logo" class="logo">
    </nav>

    <section class="hero">
        <h1>craVe y@rd</h1>
        <p style="font-size: 24px; letter-spacing: 1px;">Where Quality Meets the Curb.</p>
        <div class="btn-container">
            <a href="login.php" class="btn btn-primary">ENTER THE YARD</a>
            <a href="#quality" class="btn btn-secondary">OUR MISSION</a>
        </div>
    </section>

    <!-- QUALITY SHOWCASE SECTION -->
    <section class="showcase" id="quality">
        <div class="showcase-text">
            <h2>Always Meant to Serve Good Food</h2>
            <p>
                At <strong>craVe y@rd</strong>, we don't just cook; we craft experiences. Our platform was built on a single, unbreakable promise: <strong>Quality above all else.</strong> We understand that a great meal can turn a day around, and that is why we never compromise on our ingredients.
            </p>
            <p>
                Our chefs source fresh, local produce and premium proteins to ensure every bite is a testament to our dedication. Whether it's a quick lunch or a midnight craving, the "Yard" is always open to serve you the excellence you deserve.
            </p>
        </div>
        <div class="showcase-text">
            <h2>The Digital Kitchen Revolution</h2>
            <p>
                We have removed the walls of traditional dining to focus 100% on what matters—the food. By operating as a premium cloud kitchen, we ensure that our resources go directly into higher-quality recipes and faster delivery times.
            </p>
            <p>
                Our platform is designed to be seamless, keeping you connected to your favorite tastes with professional-grade hygiene and digital precision.
            </p>
        </div>
    </section>

    <footer>
        <div style="margin-bottom: 15px;">
            <a href="tel:+8801300000000" class="contact-link">📞 +88013********</a>
            <a href="mailto:royalsoldierfuyad01@gmail.com" class="contact-link">📧 Email Me</a>
        </div>
        <p style="color: #444;">&copy; 2026 craVe y@rd | Sylhet, Bangladesh</p>
    </footer>

</body>
</html>