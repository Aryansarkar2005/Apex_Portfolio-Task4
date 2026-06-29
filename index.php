<?php
session_start();
include('star_db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STAR Collections</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-section {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: flex-end; 
            padding-bottom: 150px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .hero-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.2) 100%);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 0 80px;
            box-sizing: border-box;
        }

        .hero-text-box h1 {
            font-size: 5.5rem;
            font-weight: 400;
            margin: 0;
            line-height: 1.1;
        }

        .hero-text-box h1 span.italic {
            font-style: italic;
            font-weight: 400;
            letter-spacing: 1px;
            display: inline;
        }

        /* Smooth Scroll Animation Classes */
        .reveal-slide {
            opacity: 0;
            transform: translateY(80px);
            transition: opacity 1s cubic-bezier(0.25, 1, 0.5, 1), transform 1s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .reveal-slide.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <?php include('header.php'); ?>

    <!-- Edge-to-Edge Hero Section with Background Video -->
    <header class="hero-section">
        <video class="hero-video" autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=2000&q=80">
            <!-- Premium Clothing Brand & Luxury Fashion Showcase Videos -->
            <source src="https://videos.pexels.com/video-files/5976562/5976562-hd_1920_1080_25fps.mp4" type="video/mp4">
            <source src="https://videos.pexels.com/video-files/1549588/1549588-hd_1920_1080_30fps.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <div class="hero-text-box">
                <h1 class="serif-text">
                    Tailor-made<br>
                    <span class="italic">&amp; Premium collections</span>
                </h1>
            </div>
            <div>
                <a href="shop.php" class="btn-primary">SHOP NOW</a>
            </div>
        </div>
    </header>

    <!-- Who We Are Section -->
    <section class="who-we-are reveal-slide">
        <div class="text-content">
            <h2 class="serif-text">Who <i>We</i> Are</h2>
            <p>STAR Collections offers a well-curated range of fashion items for men and hundred percent premium quality.</p>
            <p>We aim to provide an enjoyable shopping experience for all our customers.</p>
        </div>
        <div class="image-content">
            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&q=80" alt="Models">
        </div>
    </section>

    <!-- What We Offer Section -->
    <section class="what-we-offer reveal-slide">
        <h2 class="serif-text">What<br>We <i>Offer</i></h2>
        <div class="offer-grid">
            <div class="offer-card" style="background-image: url('https://images.unsplash.com/photo-1532453288672-3a27e9be9efd?w=500&q=80');">
                <span class="serif-text">Clothes for Her</span>
            </div>
            <div class="offer-card" style="background-image: url('https://images.unsplash.com/photo-1516257984-b1b4d707412e?w=500&q=80');">
                <span class="serif-text">Clothes for Him</span>
            </div>
            <div class="offer-card" style="background-image: url('https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=500&q=80');">
                <span class="serif-text">Accessories</span>
            </div>
        </div>
    </section>

    <!-- In the News Section -->
    <section class="in-the-news reveal-slide">
        <div class="news-header">
            <h2 class="serif-text">STAR Collections<br>in the <i>News</i></h2>
        </div>
        <div class="news-grid">
            <div class="news-card">
                <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80');"></div>
                <h3 class="serif-text">Araico Collection launch</h3>
                <p>News write-ups offer a great way to let clients know about new products and services, events, awards, and more!</p>
            </div>
            <div class="news-card">
                <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80');"></div>
                <h3 class="serif-text">Clothing Drive 2020</h3>
                <p>News write-ups offer a great way to let clients know about new products and services, events, awards, and more!</p>
            </div>
            <div class="news-card">
                <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80');"></div>
                <h3 class="serif-text">F/W 2020 Sneak Peek</h3>
                <p>News write-ups offer a great way to let clients know about new products and services, events, awards, and more!</p>
            </div>
        </div>
    </section>

    <!-- Contact Footer -->
    <footer class="contact-footer reveal-slide">
        <div class="footer-content">
            <h2 class="serif-text"><i>Contact</i> Information</h2>
            
            <div class="contact-block">
                <h4>Mailing Address</h4>
                <p>123 Anywhere St., Any City, ST 12345</p>
            </div>

            <div class="contact-block">
                <h4>Email Address</h4>
                <p>hello@reallygreatsite.com</p>
            </div>

            <div class="contact-block">
                <h4>Phone Number</h4>
                <p>(123) 456-7890</p>
            </div>
        </div>
    </footer>

    <!-- Scroll Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-slide').forEach(slide => {
                observer.observe(slide);
            });
        });
    </script>
</body>
</html>

