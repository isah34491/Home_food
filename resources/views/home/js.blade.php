<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Food Delivery Landing Page JavaScript
        
        // Data for the landing page
        const landingData = {
            // Restaurants data
            restaurants: [
                {
                    id: 1,
                    name: "Burger Palace",
                    category: "Fast Food • American",
                    image: "https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.5,
                    deliveryTime: "20-30 min",
                    deliveryFee: "$2.99",
                    minOrder: "$15"
                },
                {
                    id: 2,
                    name: "Pizza Italia",
                    category: "Italian • Pizza",
                    image: "https://images.unsplash.com/photo-1565299507177-b0ac66763828?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.7,
                    deliveryTime: "25-35 min",
                    deliveryFee: "$3.49",
                    minOrder: "$20"
                },
                {
                    id: 3,
                    name: "Sushi Zen",
                    category: "Japanese • Sushi",
                    image: "https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.8,
                    deliveryTime: "30-40 min",
                    deliveryFee: "$3.99",
                    minOrder: "$25"
                },
                {
                    id: 4,
                    name: "Green Leaf",
                    category: "Healthy • Vegan",
                    image: "https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.4,
                    deliveryTime: "15-25 min",
                    deliveryFee: "Free",
                    minOrder: "$20"
                }
            ],
            
            // Popular dishes data
            dishes: [
                {
                    id: 1,
                    name: "Classic Cheeseburger",
                    price: 12.99,
                    category: "Fast Food",
                    image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.8,
                    reviews: 124,
                    description: "Juicy beef patty with cheese, lettuce, tomato, and special sauce",
                    badge: "Most Popular"
                },
                {
                    id: 2,
                    name: "Margherita Pizza",
                    price: 16.99,
                    category: "Italian",
                    image: "https://images.unsplash.com/photo-1604068549290-dea0e4a305ca?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.7,
                    reviews: 89,
                    description: "Fresh tomato sauce, mozzarella cheese, and basil on thin crust",
                    badge: "Chef's Choice"
                },
                {
                    id: 3,
                    name: "California Roll",
                    price: 14.50,
                    category: "Japanese",
                    image: "https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.9,
                    reviews: 156,
                    description: "Crab, avocado, and cucumber roll with sesame seeds",
                    badge: "Best Seller"
                },
                {
                    id: 4,
                    name: "Caesar Salad",
                    price: 10.99,
                    category: "Healthy",
                    image: "https://images.unsplash.com/photo-1546793665-c74683f339c1?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    rating: 4.5,
                    reviews: 67,
                    description: "Fresh romaine lettuce with Caesar dressing and croutons",
                    badge: "Healthy Choice"
                }
            ],
            
            // Testimonials data
            testimonials: [
                {
                    name: "Sarah Johnson",
                    role: "Regular Customer",
                    image: "https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    text: "QuickBite has completely changed how I eat. The delivery is always fast and the food arrives hot. Highly recommended!",
                    rating: 5
                },
                {
                    name: "Michael Chen",
                    role: "Food Blogger",
                    image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    text: "As a food blogger, I try delivery from many places. QuickBite consistently has the best selection and fastest delivery.",
                    rating: 4
                },
                {
                    name: "Emma Wilson",
                    role: "Busy Professional",
                    image: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
                    text: "With my busy schedule, QuickBite is a lifesaver. The app is easy to use and I can track my delivery in real-time.",
                    rating: 5
                }
            ]
        };

        // Utility Functions
        const utils = {
            // Format currency
            formatCurrency: function(amount) {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: 'USD'
                }).format(amount);
            },
            
            // Generate star rating HTML
            generateStars: function(rating) {
                let stars = '';
                const fullStars = Math.floor(rating);
                const hasHalfStar = rating % 1 >= 0.5;
                
                for (let i = 0; i < 5; i++) {
                    if (i < fullStars) {
                        stars += '<i class="bi bi-star-fill"></i>';
                    } else if (i === fullStars && hasHalfStar) {
                        stars += '<i class="bi bi-star-half"></i>';
                    } else {
                        stars += '<i class="bi bi-star"></i>';
                    }
                }
                
                return stars;
            },
            
            // Smooth scroll to element
            smoothScroll: function(targetId) {
                const target = document.querySelector(targetId);
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            },
            
            // Show notification
            showNotification: function(message, type = 'success') {
                // Remove existing notification
                const existing = document.querySelector('.notification');
                if (existing) existing.remove();
                
                // Create notification
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                    <div class="notification-content">
                        <i class="bi bi-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                        <span>${message}</span>
                    </div>
                    <button class="notification-close">&times;</button>
                `;
                
                document.body.appendChild(notification);
                
                // Style notification
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${type === 'success' ? '#2ecc71' : '#3498db'};
                    color: white;
                    padding: 15px 20px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 15px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                    z-index: 9999;
                    animation: slideIn 0.3s ease;
                    max-width: 400px;
                `;
                
                // Add animation
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes slideIn {
                        from {
                            transform: translateX(100%);
                            opacity: 0;
                        }
                        to {
                            transform: translateX(0);
                            opacity: 1;
                        }
                    }
                `;
                document.head.appendChild(style);
                
                // Close button
                notification.querySelector('.notification-close').onclick = () => notification.remove();
                
                // Auto remove
                setTimeout(() => notification.remove(), 5000);
            }
        };

        // Landing Page Functions
        const landingPage = {
            // Initialize landing page
            init: function() {
                this.setupEventListeners();
                this.loadRestaurants();
                this.loadDishes();
                this.loadTestimonials();
                this.setupNavbar();
                this.setupSmoothScroll();
                this.setupBackToTop();
                this.setupAOS();
                this.setupSearch();
            },
            
            // Setup event listeners
            setupEventListeners: function() {
                // Claim offer button
                const claimBtn = document.getElementById('claimOfferBtn');
                if (claimBtn) {
                    claimBtn.addEventListener('click', () => {
                        utils.showNotification('Offer claimed! Use code: QUICK30 at checkout', 'success');
                        utils.smoothScroll('#order-now');
                    });
                }
                
                // Find food button
                const findFoodBtn = document.getElementById('findFoodBtn');
                if (findFoodBtn) {
                    findFoodBtn.addEventListener('click', () => this.handleSearch());
                }
                
                // Location tags
                document.querySelectorAll('.location-tag').forEach(tag => {
                    tag.addEventListener('click', (e) => {
                        e.preventDefault();
                        const address = tag.getAttribute('data-address');
                        document.getElementById('deliveryAddress').value = address;
                        this.handleSearch();
                    });
                });
                
                // Newsletter form
                const newsletterForm = document.querySelector('.newsletter .input-group');
                if (newsletterForm) {
                    newsletterForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const email = newsletterForm.querySelector('input').value;
                        if (email) {
                            utils.showNotification('Thank you for subscribing to our newsletter!', 'success');
                            newsletterForm.querySelector('input').value = '';
                        }
                    });
                }
            },
            
            // Load restaurants
            loadRestaurants: function() {
                const container = document.getElementById('restaurantsContainer');
                if (!container) return;
                
                container.innerHTML = '';
                
                landingData.restaurants.forEach(restaurant => {
                    const card = `
                        <div class="col-md-6 col-lg-3" data-aos="fade-up">
                            <div class="restaurant-card">
                                <div class="restaurant-image">
                                    <img src="${restaurant.image}" alt="${restaurant.name}">
                                    <div class="restaurant-rating">
                                        <i class="bi bi-star-fill"></i> ${restaurant.rating}
                                    </div>
                                </div>
                                <div class="restaurant-content">
                                    <div class="restaurant-header">
                                        <h4>${restaurant.name}</h4>
                                    </div>
                                    <span class="restaurant-category">${restaurant.category}</span>
                                    <div class="restaurant-info">
                                        <div class="restaurant-delivery">
                                            <i class="bi bi-clock"></i>
                                            <span>${restaurant.deliveryTime}</span>
                                        </div>
                                        <div class="restaurant-time">
                                            <i class="bi bi-truck"></i>
                                            <span>${restaurant.deliveryFee}</span>
                                        </div>
                                    </div>
                                    <p>Min. order: ${restaurant.minOrder}</p>
                                    <div class="restaurant-actions">
                                        <button class="btn btn-outline-primary view-menu" data-id="${restaurant.id}">
                                            View Menu
                                        </button>
                                        <button class="btn btn-primary order-now" data-id="${restaurant.id}">
                                            Order Now
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += card;
                });
                
                // Add event listeners to restaurant buttons
                this.setupRestaurantListeners();
            },
            
            // Load dishes
            loadDishes: function() {
                const container = document.getElementById('dishesContainer');
                if (!container) return;
                
                container.innerHTML = '';
                
                landingData.dishes.forEach(dish => {
                    const card = `
                        <div class="col-md-6 col-lg-3" data-aos="fade-up">
                            <div class="dish-card">
                                <div class="dish-image">
                                    <img src="${dish.image}" alt="${dish.name}">
                                    ${dish.badge ? `<div class="dish-badge">${dish.badge}</div>` : ''}
                                </div>
                                <div class="dish-content">
                                    <div class="dish-header">
                                        <h4>${dish.name}</h4>
                                        <div class="dish-price">${utils.formatCurrency(dish.price)}</div>
                                    </div>
                                    <span class="dish-category">${dish.category}</span>
                                    <div class="dish-rating">
                                        <div class="rating-stars">
                                            ${utils.generateStars(dish.rating)}
                                        </div>
                                        <span class="rating-count">(${dish.reviews})</span>
                                    </div>
                                    <p>${dish.description}</p>
                                    <div class="dish-actions">
                                        <button class="add-to-cart" data-id="${dish.id}">
                                            <i class="bi bi-cart-plus"></i> Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += card;
                });
                
                // Add event listeners to dish buttons
                this.setupDishListeners();
            },
            
            // Load testimonials
            loadTestimonials: function() {
                const container = document.getElementById('testimonialsContainer');
                if (!container) return;
                
                container.innerHTML = '';
                
                landingData.testimonials.forEach(testimonial => {
                    const card = `
                        <div class="col-md-4" data-aos="fade-up">
                            <div class="testimonial-card">
                                <div class="testimonial-rating">
                                    ${utils.generateStars(testimonial.rating)}
                                </div>
                                <div class="testimonial-text">
                                    "${testimonial.text}"
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-image">
                                        <img src="${testimonial.image}" alt="${testimonial.name}">
                                    </div>
                                    <div class="author-info">
                                        <h5>${testimonial.name}</h5>
                                        <p>${testimonial.role}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += card;
                });
            },
            
            // Setup restaurant button listeners
            setupRestaurantListeners: function() {
                document.addEventListener('click', (e) => {
                    // View menu
                    if (e.target.closest('.view-menu')) {
                        const button = e.target.closest('.view-menu');
                        const restaurantId = button.getAttribute('data-id');
                        this.viewRestaurantMenu(restaurantId);
                    }
                    
                    // Order now
                    if (e.target.closest('.order-now')) {
                        const button = e.target.closest('.order-now');
                        const restaurantId = button.getAttribute('data-id');
                        this.orderFromRestaurant(restaurantId);
                    }
                });
            },
            
            // Setup dish button listeners
            setupDishListeners: function() {
                document.addEventListener('click', (e) => {
                    if (e.target.closest('.add-to-cart')) {
                        const button = e.target.closest('.add-to-cart');
                        const dishId = button.getAttribute('data-id');
                        this.addToCart(dishId);
                    }
                });
            },
            
            // View restaurant menu
            viewRestaurantMenu: function(restaurantId) {
                const restaurant = landingData.restaurants.find(r => r.id == restaurantId);
                if (restaurant) {
                    utils.showNotification(`Viewing ${restaurant.name} menu`, 'success');
                    // In real app, navigate to menu page
                }
            },
            
            // Order from restaurant
            orderFromRestaurant: function(restaurantId) {
                const restaurant = landingData.restaurants.find(r => r.id == restaurantId);
                if (restaurant) {
                    utils.showNotification(`Starting order from ${restaurant.name}`, 'success');
                    utils.smoothScroll('#order-now');
                }
            },
            
            // Add to cart
            addToCart: function(dishId) {
                const dish = landingData.dishes.find(d => d.id == dishId);
                if (dish) {
                    utils.showNotification(`${dish.name} added to cart!`, 'success');
                }
            },
            
            // Handle search
            handleSearch: function() {
                const addressInput = document.getElementById('deliveryAddress');
                const address = addressInput.value.trim();
                
                if (!address) {
                    utils.showNotification('Please enter a delivery address', 'success');
                    return;
                }
                
                utils.showNotification(`Searching restaurants near ${address}...`, 'success');
                
                // Simulate search delay
                setTimeout(() => {
                    utils.smoothScroll('#restaurants');
                }, 500);
            },
            
            // Setup search functionality
            setupSearch: function() {
                const addressInput = document.getElementById('deliveryAddress');
                if (addressInput) {
                    // Auto-focus on page load
                    setTimeout(() => {
                        addressInput.focus();
                    }, 1000);
                    
                    // Enter key support
                    addressInput.addEventListener('keypress', (e) => {
                        if (e.key === 'Enter') {
                            this.handleSearch();
                        }
                    });
                }
            },
            
            // Setup navbar scroll effect
            setupNavbar: function() {
                window.addEventListener('scroll', () => {
                    const navbar = document.querySelector('.navbar');
                    if (window.scrollY > 100) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                });
            },
            
            // Setup smooth scrolling for navigation links
            setupSmoothScroll: function() {
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        const targetId = this.getAttribute('href');
                        if (targetId === '#') return;
                        
                        utils.smoothScroll(targetId);
                        
                        // Update active nav link
                        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                            link.classList.remove('active');
                        });
                        this.classList.add('active');
                    });
                });
            },
            
            // Setup back to top button
            setupBackToTop: function() {
                const backToTopBtn = document.getElementById('backToTop');
                
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 300) {
                        backToTopBtn.classList.add('visible');
                    } else {
                        backToTopBtn.classList.remove('visible');
                    }
                });
                
                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            },
            
            // Setup AOS animations
            setupAOS: function() {
                if (typeof AOS !== 'undefined') {
                    AOS.init({
                        duration: 800,
                        once: true,
                        offset: 100
                    });
                }
            }
        };

        // Initialize landing page when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            landingPage.init();
            
            // Initialize AOS after all content is loaded
            window.addEventListener('load', function() {
                if (typeof AOS !== 'undefined') {
                    AOS.refresh();
                }
            });
        });
    </script>