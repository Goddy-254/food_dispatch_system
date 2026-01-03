
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TastyBites - Food Delivery</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background-color: #fdfdfd;
            color: #2d2d2d;
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #ff6b6b, #ff8e53);
            color: white;
            padding: 1.2rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #ffebeb;
        }

        /* Hero Section */
        .hero {
            height: 90vh;
            background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero-content {
            position: relative;
            max-width: 700px;
            color: white;
            padding: 2rem;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }


        .cta-button:hover {
            background-color: #ff6b6b;
            transform: scale(1.05);
        }

        /* Menu Section */
        .menu {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .menu h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #ff6b6b;
            margin-bottom: 3rem;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .menu-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            display:inline-block;
        }

        .menu-item:hover {
            transform: translateY(-5px);
        }

        .menu-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .menu-item h3 {
            font-size: 1.4rem;
            padding: 1rem;
            color: #2d2d2d;
        }

        .menu-item .price {
            color: #ff6b6b;
            font-weight: 700;
            padding: 0 1rem;
        }

        .menu-item p {
            padding: 0 1rem 1.5rem;
            color: #666;
            font-size: 0.95rem;
        }

        /* Testimonials Section */
        .testimonials {
            background: #fff8f1;
            padding: 4rem 2rem;
            text-align: center;
        }

        .testimonials h2 {
            font-size: 2.5rem;
            color: #ff6b6b;
            margin-bottom: 3rem;
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonial {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .testimonial p {
            font-style: italic;
            color: #555;
            margin-bottom: 1rem;
        }

        .testimonial cite {
            color: #ff8e53;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background: #2d2d2d;
            color: white;
            padding: 2rem;
            text-align: center;
        }

        footer p {
            margin-bottom: 0.5rem;
        }

        footer a {
            color: #ff8e53;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            nav ul {
                flex-direction: column;
                gap: 1rem;
            }

            .menu-item img {
                height: 180px;
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .cta-button {
                padding: 0.7rem 2rem;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>


    <header>
        <nav>
            <div class="logo">TastyBites</div>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Savor the Flavor, Delivered</h1>
            <p>Discover mouth-watering dishes from top restaurants, delivered fresh to your door.</p>
          

            
        </div>
    </section>

    <section class="menu" id="menu">
        <h2>Featured Dishes</h2>
        <div class="menu-grid">
            <div class="menu-item">
                <img src="https://images.unsplash.com/photo-1513106580091-1d82408b8cd6" alt="Pizza">
                <h3>Artisan Pizza</h3>
                <p class="price">kshs 1935</p>
                <p>Handcrafted pizza with fresh mozzarella, basil, and San Marzano tomatoes.</p>
            </div>
            <div class="menu-item">
                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38" alt="Burger">
                <h3>Gourmet Burger</h3>
                <p class="price">kshs 1419</p>
                <p>Angus beef patty with caramelized onions and truffle aioli.</p>
            </div>
            <div class="menu-item">
                <img src="https://images.unsplash.com/photo-1514326640560-7d063ef2aed5" alt="Sushi">
                <h3>Sushi Deluxe</h3>
                <p class="price">kshs 2334</p>
                <p>Premium selection of fresh nigiri and specialty rolls.</p>
            </div>
            <div class="menu-item">
                <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd" alt="Salad">
                <h3>Avocado Salad</h3>
                <p class="price">kshs 1288</p>
                <p>Fresh greens, avocado, and citrus vinaigrette.</p>
            </div>
        </div>
    </section>
    <div style="text-align: center; margin: 2rem 0;">
   

          <a href="order.php" class="cta-button" style="
        background-color: #ff8e53;
        color: white;
        padding: 0.9rem 2.5rem;
        text-decoration: none;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: 600;
        display: inline-block;
        transition: transform 0.3s ease, background-color 0.3s ease;
    ">Order Now</a>
    </div>

    <section class="testimonials" id="testimonials">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-grid">
            <div class="testimonial">
                <p>"The food arrived hot and fresh, and the delivery was lightning fast!"</p>
                <cite>- Sarah M.</cite>
            </div>
            <div class="testimonial">
                <p>"Amazing selection and quality. My go-to for dinner!"</p>
                <cite>- James T.</cite>
            </div>
            <div class="testimonial">
                <p>"The sushi was phenomenal, and the app is so easy to use."</p>
                <cite>- Lisa K.</cite>
            </div>
        </div>
    
    </section>
    
  
</div>


    <footer id="contact">
        <p>Contact us: <a href="mailto:support@tastybites.com">support@tastybites.com</a></p>
        <p>Follow us on social media for exclusive offers!</p>
        <p>© 2025 TastyBites. All rights reserved.</p>
    </footer>
</body>
</html>