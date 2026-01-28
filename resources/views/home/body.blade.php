<!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-truck"></i>
                <span class="brand-name">Glovo<span class="brand-highlight">2.0</span></span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto"> 
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link btn-order" href="#order-now">Order Now</a>
                    </li>

                     @if (Route::has('login'))

                     @auth
                    <Form action="{{route('logout')}}" method="POST">
                        @csrf
                        <input class="btn btn-primary ml-xl-4" type="submit" value="Logout">
                    </Form>

                     @else


                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>

                    @endauth

                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-content">
                        <h6 class="hero-subtitle">🍔 Craving Something Delicious?</h6>
                        <h1 class="hero-title">Get <span class="highlight">Fresh Food</span> Delivered to Your Doorstep</h1>
                        <p class="hero-text">Order from our local restaurant. Fast delivery, great prices, and no hidden fees.</p>
                        
                        <div class="search-bar">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" placeholder="Enter your delivery address" id="deliveryAddress">
                                <button class="btn btn-primary" id="findFoodBtn">
                                    <i class="bi bi-search"></i> Find Food
                                </button>
                            </div>
                            <div class="popular-locations">
                                <span>Popular: </span>
                                <a href="#" class="location-tag" data-address="Downtown">Downtown</a>
                                <a href="#" class="location-tag" data-address="Midtown">Midtown</a>
                                <a href="#" class="location-tag" data-address="Uptown">Uptown</a>
                            </div>
                        </div>
                        
                        <div class="hero-stats">
                            <div class="stat-item">
                                <h3>15-30</h3>
                                <p>Minutes Delivery</p>
                            </div>
                            <div class="stat-item">
                                <h3>20+</h3>
                                <p>Dishes</p>
                            </div>
                            <div class="stat-item">
                                <h3>10K+</h3>
                                <p>Happy Customers</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                             alt="Delicious Food Delivery" class="img-fluid">
                        <div class="delivery-card">
                            <div class="delivery-icon">
                                <i class="bi bi-truck"></i>
                            </div>
                            
                        </div>
                        <div class="discount-card">
                            <h4>30% OFF</h4>
                            <p>On your first order</p>
                            <small>Use code: QUICK30</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h6 class="section-subtitle">Simple Steps</h6>
                <h2 class="section-title">How It Works</h2>
                <p class="section-text">Get your favorite food in 3 easy steps</p>
            </div>
            
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-card">
                        <div class="step-icon">
                            <div class="step-number">1</div>
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Choose food</h4>
                        <p>Choose your favourite dishe from our menus.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card">
                        <div class="step-icon">
                            <div class="step-number">2</div>
                            <i class="bi bi-bag"></i>
                        </div>
                        <h4>Order Food</h4>
                        <p>Browse menus, select items, and place your order securely.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-card">
                        <div class="step-icon">
                            <div class="step-number">3</div>
                            <i class="bi bi-truck"></i>
                        </div>
                        <h4>Enjoy</h4>
                        <p>enjoy your hot food .</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Popular Dishes -->
    <section class="section popular-dishes" id="dishes">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h6 class="section-subtitle">Best Sellers</h6>
                <h2 class="section-title">Popular Dishes</h2>
                <p class="section-text">Most ordered dishes this week</p>
            </div>
            
            <div class="row" id="dishesContainer">
                <!-- Dishes will be loaded by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Promo Banner -->
    <section class="promo-banner" data-aos="fade-up">
        <div class="container">
            <div class="banner-content">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2>Get 30% Off Your First Order!</h2>
                        <p>Download our app and use code: QUICK30</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button class="btn btn-light btn-lg" id="claimOfferBtn">
                            Claim Offer <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section testimonials">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h6 class="section-subtitle">Testimonials</h6>
                <h2 class="section-title">What Our Customers Say</h2>
                <p class="section-text">Join thousands of satisfied customers</p>
            </div>
            
            <div class="row" id="testimonialsContainer">
                <!-- Testimonials will be loaded by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Download App -->
    <section class="section download-app" id="download">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="download-content">
                        <h2>Download Our App</h2>
                        <p>Order food on the go with our mobile app. Get exclusive offers, track your delivery in real-time, and enjoy faster ordering.</p>
                        
                        <div class="app-features">
                            <div class="feature">
                                <i class="bi bi-lightning"></i>
                                <span>Faster ordering</span>
                            </div>
                            <div class="feature">
                                <i class="bi bi-bell"></i>
                                <span>Exclusive offers</span>
                            </div>
                            <div class="feature">
                                <i class="bi bi-map"></i>
                                <span>Live tracking</span>
                            </div>
                        </div>
                        
                        <div class="app-buttons">
                            <a href="#" class="app-store-btn">
                                <i class="bi bi-apple"></i>
                                <div>
                                    <span>Download on the</span>
                                    <strong>App Store</strong>
                                </div>
                            </a>
                            <a href="#" class="play-store-btn">
                                <i class="bi bi-google-play"></i>
                                <div>
                                    <span>Get it on</span>
                                    <strong>Google Play</strong>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="download-image">
                        <img src="https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                             alt="Mobile App" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Now CTA -->
    <section class="order-now-section" id="order-now">
        <div class="container">
            <div class="order-now-content text-center" data-aos="zoom-in">
                <h2>Ready to Order?</h2>
                <p>Enter your address and discover delicious food near you</p>
                <div class="order-form">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Enter your delivery address">
                        <button class="btn btn-primary">Find Food</button>
                    </div>
                </div>
                <div class="order-badges">
                    <span class="badge"><i class="bi bi-shield-check"></i> Secure Payment</span>
                    <span class="badge"><i class="bi bi-clock"></i> 24/7 Delivery</span>
                    <span class="badge"><i class="bi bi-star"></i> Rated 4.8/5</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <a href="#" class="navbar-brand">
                            <i class="bi bi-truck"></i>
                            <span class="brand-name">Quick<span class="brand-highlight">Bite</span></span>
                        </a>
                        <p>Delivering happiness to your doorstep since 2020. Fast, fresh, and always delicious.</p>
                        <div class="social-icons">
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#restaurants">Restaurants</a></li>
                        <li><a href="#dishes">Popular Dishes</a></li>
                        <li><a href="#download">Download App</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5>Legal</h5>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Refund Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5>Contact Info</h5>
                    <ul class="contact-info">
                        <li><i class="bi bi-geo-alt"></i>Federal Ministry of Works and Housing Kuje,Abuja</li>
                        <li><i class="bi bi-telephone"></i>(+234) 70421-44-894</li>
                        <li><i class="bi bi-envelope"></i> hello@quickbite.com</li>
                    </ul>
                    
                    <div class="newsletter">
                        <h6>Newsletter</h6>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-primary"><i class="bi bi-send"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 QuickBite. All rights reserved.</p>
            </div>
        </div>
    </footer>