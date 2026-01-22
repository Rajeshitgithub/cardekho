<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarDekho Navigation</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Owl Carousel CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    @stack('css')


</head>

<body>
    <!-- Top Navigation Bar -->
    <nav class="top-navbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="logo-section">
                        <a href="#" class="logo">
                            {{-- <div class="logo-icon"></div> --}}
                            <img src="{{ asset('frontend/images/carDekho-newLogo (2).svg') }}" alt="">
                            {{-- <div class="logo-text">
                                <span class="logo-title">CarDekho</span>
                                <span class="logo-tagline">BAHUT KUCH KA BHAROSA</span>
                            </div> --}}
                        </a>
                    </div>
                </div>

                <div class="col">
                    <div class="search-section">
                        <div class="search-wrapper">
                            <select class="category-dropdown">
                                <option>All</option>
                                <option>New Cars</option>
                                <option>Used Cars</option>
                                <option>Reviews</option>
                            </select>
                            <input type="text" class="search-input" placeholder="Search or Ask a Question">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-auto">
                    <div class="right-section">
                        <div class="language-selector">
                            <span>English</span>
                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                        </div>
                        <i class="far fa-heart wishlist-icon"></i>
                        <div class="auth-section">
                            <i class="far fa-user-circle user-icon"></i>
                            <span class="auth-text">Login / Register</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bottom Navigation Bar -->
    <nav class="bottom-navbar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>

                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            NEW CARS
                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            USED CARS
                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            NEWS & REVIEWS
                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            VIDEOS
                            <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                        </a>
                    </li>
                </ul>

                <div class="city-selector ms-auto">
                    <i class="fas fa-map-marker-alt location-icon"></i>
                    <span>Select City</span>
                    <i class="fas fa-chevron-down" style="font-size: 10px;"></i>
                </div>
            </div>
        </div>
    </nav>


    @yield('content')


    <!-- Feature Section -->
    <section class="feature-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="feature-content">
                            <h3>India's #1</h3>
                            <p>Largest Auto portal</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Car Sold</h3>
                            <p>Every 4 minute</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Offers</h3>
                            <p>Stay updated pay less</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Compare</h3>
                            <p>Decode the right car</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Links Section -->
    <footer class="footer-links">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-column">
                        <h4>About CarDekho</h4>
                        <ul>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Careers With Us</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Corporate Policies</a></li>
                            <li><a href="#">Investors</a></li>
                            <li><a href="#">FAQs</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-column">
                        <h4>Connect With Us</h4>
                        <ul>
                            <li><a href="#">Feedback</a></li>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Advertise with Us</a></li>
                            <li><a href="#">Become Partner Dealer</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-column">
                        <h4>Others</h4>
                        <ul>
                            <li><a href="#">TrucksDekho</a></li>
                            <li><a href="#">TyreDekho</a></li>
                            <li><a href="#">TractorsDekho</a></li>
                            <li><a href="#">Girnar Vision Fund</a></li>
                            <li><a href="#">Emergency Response</a></li>
                            <li><a href="#">Car Sales Trends</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-column">
                        <h4>Experience CarDekho App</h4>
                        <div class="app-section">
                            <a href="#" class="app-badge">
                                <svg width="135" height="40" viewBox="0 0 135 40" fill="none">
                                    <rect width="135" height="40" rx="5" fill="#000" />
                                    <path
                                        d="M25 20.5L21 16.5L20 17.5L24 21.5L20 25.5L21 26.5L25 22.5L29 26.5L30 25.5L26 21.5L30 17.5L29 16.5L25 20.5Z"
                                        fill="white" />
                                    <text x="45" y="15" fill="white" font-size="8" font-family="Arial">Download on
                                        the</text>
                                    <text x="45" y="27" fill="white" font-size="14" font-weight="bold"
                                        font-family="Arial">App Store</text>
                                </svg>
                            </a>
                            <a href="#" class="app-badge">
                                <svg width="135" height="40" viewBox="0 0 135 40" fill="none">
                                    <rect width="135" height="40" rx="5" fill="#000" />
                                    <path d="M19 12L19 28L26 20L19 12Z" fill="#4285F4" />
                                    <path d="M19 28L26 20L31 23L19 28Z" fill="#34A853" />
                                    <path d="M26 20L31 17L31 23L26 20Z" fill="#FBBC04" />
                                    <path d="M19 12L26 20L31 17L19 12Z" fill="#EA4335" />
                                    <text x="42" y="15" fill="white" font-size="8" font-family="Arial">GET IT
                                        ON</text>
                                    <text x="42" y="27" fill="white" font-size="14" font-weight="bold"
                                        font-family="Arial">Google Play</text>
                                </svg>
                            </a>
                        </div>

                        <div class="ventures-section">
                            <h4>CarDekho Group Ventures</h4>
                            <div class="ventures-grid">
                                <div class="venture-logo">
                                    <svg width="130" height="30" viewBox="0 0 130 30">
                                        <circle cx="15" cy="15" r="12" fill="#FF5722" />
                                        <text x="32" y="20" font-family="Arial" font-size="16" font-weight="bold"
                                            fill="#333">BikeDekho</text>
                                    </svg>
                                </div>
                                <div class="venture-logo">
                                    <svg width="110" height="30" viewBox="0 0 110 30">
                                        <rect x="0" y="8" width="20" height="14" rx="2"
                                            fill="#8B5CF6" />
                                        <text x="25" y="20" font-family="Arial" font-size="16" font-weight="bold"
                                            fill="#333">rupyy</text>
                                    </svg>
                                </div>
                                <div class="venture-logo">
                                    <svg width="130" height="30" viewBox="0 0 130 30">
                                        <text x="0" y="20" font-family="Arial" font-size="16" font-weight="bold"
                                            fill="#E53935">ZIGWHEELS</text>
                                        <text x="95" y="20" font-family="Arial" font-size="12"
                                            fill="#666">.com</text>
                                    </svg>
                                </div>
                                <div class="venture-logo">
                                    <svg width="150" height="30" viewBox="0 0 150 30">
                                        <path d="M8 8H18V22H8V8Z" fill="#E53935" />
                                        <text x="23" y="20" font-family="Arial" font-size="16" font-weight="bold"
                                            fill="#333">InsuranceDekho</text>
                                    </svg>
                                </div>
                                <div class="venture-logo">
                                    <svg width="80" height="30" viewBox="0 0 80 30">
                                        <text x="0" y="20" font-family="Arial" font-size="20" font-weight="bold"
                                            fill="#00BCD4">revv</text>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bottom Footer -->
    <div class="bottom-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                    <p class="copyright">© 2026 Girnar Software Pvt. Ltd.</p>
                </div>
                <div class="col-lg-4 col-md-6 mb-3 mb-lg-0 text-center">
                    <a href="#" class="browser-badge">
                        <i class="fab fa-edge me-2"></i>
                        Microsoft Edge
                    </a>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="social-section justify-content-lg-end">
                        <span class="connect-label">Connect:</span>
                        <div class="social-links">
                            <a href="#" class="social-link">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-x-twitter"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- jQuery (Required for Owl Carousel) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('frontend/main.js') }}"></script>
    <script>
        function toggleMobileMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('show');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const toggleButton = document.querySelector('.mobile-menu-toggle');

            if (window.innerWidth <= 768) {
                if (!navMenu.contains(event.target) && !toggleButton.contains(event.target)) {
                    navMenu.classList.remove('show');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const navMenu = document.getElementById('navMenu');
            if (window.innerWidth > 768) {
                navMenu.classList.remove('show');
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            const defaultOptions = {
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                autoplay: false,
                autoplayHoverPause: true,
                navText: [
                    '<i class="fa fa-chevron-left"></i>',
                    '<i class="fa fa-chevron-right"></i>'
                ],
                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    992: {
                        items: 4
                    },
                    1200: {
                        items: 5
                    }
                }
            };

            function initOwl($carousel) {
                if ($carousel.hasClass('owl-loaded')) return;

                let customOptions = $carousel.data('owl-options') ?
                    JSON.parse($carousel.attr('data-owl-options')) :
                    {};

                let options = $.extend(true, {}, defaultOptions, customOptions);
                $carousel.owlCarousel(options);
            }

            // Init visible tab on load
            $('.tab-pane.active .owl-carousel').each(function() {
                initOwl($(this));
            });

            // Init on tab change
            $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
                let target = $($(e.target).data('bs-target'));
                target.find('.owl-carousel').each(function() {
                    initOwl($(this));
                });
            });

            // Prevent click conflict
            $('.owl-carousel').on('mousedown touchstart', '.owl-nav button', function(e) {
                e.stopPropagation();
            });

        });
    </script>


    @stack('script')
</body>

</html>
