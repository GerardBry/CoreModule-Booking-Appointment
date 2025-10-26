<?php
    session_start();
    include_once("connection/connection.php");
    $con = connection();
    
    // Debug session (remove this later)
    echo "<!-- Session Debug: ";
    print_r($_SESSION);
    echo " -->";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mang Onne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cssnew/main.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <span>ENNO</span>
        </a>
        <div class="menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About Us</a>
            <a href="#services">Our Services</a>
            <a href="#contact">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-dropdown">
                <i class="fas fa-user-circle user-icon" onclick="toggleDropdown()"></i>
                <div class="dropdown-content" id="userDropdown">
                    <a href="my-account.php"><i class="fas fa-user"></i> My Account</a>
                    <a href="my-appointments.php"><i class="fas fa-calendar-alt"></i> My Appointments</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to Enno's Incubator</h1>
            <p>Your trusted partner for all technical services and solutions. We provide expert care for your devices.</p>
            <a href="#" onclick="checkLoginAndRedirect()" class="cta-btn"><span>Book an Appointment</span></a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <h2 class="section-title">About Us</h2>
        <div class="about-content">
            <div class="about-image">
                <img src="img/WhoArewe.jpg" alt="Enno's Incubator Team">
            </div>
            <div class="about-text">
                <h3>Who We Are</h3>
                <p>At Enno's Incubator, we are dedicated to providing high-quality technical services and solutions. With years of experience in calibration, egg hatching, and equipment repair, we have built a reputation for excellence and reliability in Daet, Camarines Norte.</p>
                <p>Our team of skilled technicians and specialists is committed to delivering precise, professional services that meet your needs. We combine traditional expertise with modern technology to ensure the best results for our clients.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-img">
                    <img src="img/Calibration/Calibration.jpg" alt="Calibration Services">
                </div>
                <h3>Calibration</h3>
                <p>Professional calibration services for your technical equipment with guaranteed accuracy.</p>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="img/EggHatching/EggHatching.jpg" alt="Egg Hatching Services">
                </div>
                <h3>Egg Hatching</h3>
                <p>State-of-the-art egg hatching facilities with precise temperature and humidity control.</p>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="img/Repair/Repair.jpg" alt="Repair Services">
                </div>
                <h3>Repair Services</h3>
                <p>Expert repair services for all types of technical equipment and devices.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <h2 class="section-title">Contact Us</h2>
        <div class="contact-grid">
            <div class="contact-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Our Location</h3>
                <p>Curri Street, Daet, Camarines Norte</p>
            </div>
            <div class="contact-card">
                <i class="fas fa-phone"></i>
                <h3>Phone Number</h3>
                <p>+63 955 951 9648</p>
            </div>
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h3>Email Address</h3>
                <p>MangOnne@gmail.com</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <a href="#" class="logo">
                    <span>ENNO</span>
                </a>
                <p style="margin-top: 1rem; opacity: 0.8;">Your trusted partner for all technical services and solutions.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> Curri Street Barangay 3 Daet, Camarines Norte</li>
                    <li><i class="fas fa-phone"></i> +63 966 951 9648</li>
                    <li><i class="fas fa-envelope"></i> MangOnne@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 ENNO's Incubator. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const navbar = document.querySelector('.navbar');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: "50px"
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, observerOptions);

        document.querySelectorAll('.service-card, .gallery-item, .contact-card, .section-title').forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(20px)";
            observer.observe(el);
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Function to check login status and redirect accordingly
        function checkLoginAndRedirect() {
            <?php if(isset($_SESSION['user_id'])): ?>
                window.location.href = 'booking.php';
            <?php else: ?>
                window.location.href = 'login.php';
            <?php endif; ?>
        }

        // User dropdown toggle
        function toggleDropdown() {
            document.getElementById("userDropdown").classList.toggle("show");
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.user-icon')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
</body>
</html>
