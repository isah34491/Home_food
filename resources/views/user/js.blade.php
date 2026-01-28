  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // User Dashboard JavaScript
        
        // Dashboard Data
        const dashboardData = {
            // Recent Orders
            orders: [
                {
                    id: "#QB-7842",
                    restaurant: "Burger Palace",
                    items: [
                        { name: "Classic Cheeseburger", image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" },
                        { name: "Fries", image: "https://images.unsplash.com/photo-1573080496219-bb080dd4f877?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" }
                    ],
                    date: "2023-12-15",
                    time: "18:30",
                    total: 24.99,
                    status: "delivered"
                },
                {
                    id: "#QB-7841",
                    restaurant: "Pizza Italia",
                    items: [
                        { name: "Margherita Pizza", image: "https://images.unsplash.com/photo-1604068549290-dea0e4a305ca?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" }
                    ],
                    date: "2023-12-14",
                    time: "20:15",
                    total: 18.50,
                    status: "processing"
                },
                {
                    id: "#QB-7840",
                    restaurant: "Sushi Zen",
                    items: [
                        { name: "California Roll", image: "https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" },
                        { name: "Miso Soup", image: "https://images.unsplash.com/photo-1547592180-85f173990554?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" }
                    ],
                    date: "2023-12-13",
                    time: "19:45",
                    total: 32.75,
                    status: "delivered"
                },
                {
                    id: "#QB-7839",
                    restaurant: "Green Leaf",
                    items: [
                        { name: "Caesar Salad", image: "https://images.unsplash.com/photo-1546793665-c74683f339c1?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" }
                    ],
                    date: "2023-12-12",
                    time: "13:20",
                    total: 12.99,
                    status: "cancelled"
                }
            ],
            
            // Favorite Restaurants
            restaurants: [
                {
                    id: 1,
                    name: "Burger Palace",
                    cuisine: "American • Fast Food",
                    rating: 4.5,
                    deliveryTime: "20-30 min",
                    deliveryFee: "$2.99",
                    minOrder: "$15",
                    image: "https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                },
                {
                    id: 2,
                    name: "Pizza Italia",
                    cuisine: "Italian • Pizza",
                    rating: 4.7,
                    deliveryTime: "25-35 min",
                    deliveryFee: "$3.49",
                    minOrder: "$20",
                    image: "https://images.unsplash.com/photo-1565299507177-b0ac66763828?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                },
                {
                    id: 3,
                    name: "Sushi Zen",
                    cuisine: "Japanese • Sushi",
                    rating: 4.8,
                    deliveryTime: "30-40 min",
                    deliveryFee: "$3.99",
                    minOrder: "$25",
                    image: "https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                }
            ],
            
            // Recent Activities
            activities: [
                {
                    id: 1,
                    icon: "bi-cart-check",
                    title: "Order Placed",
                    description: "Order #QB-7842 from Burger Palace",
                    time: "2 hours ago",
                    unread: true
                },
                {
                    id: 2,
                    icon: "bi-truck",
                    title: "Order Delivered",
                    description: "Your order from Sushi Zen has been delivered",
                    time: "Yesterday, 19:45",
                    unread: true
                },
                {
                    id: 3,
                    icon: "bi-star",
                    title: "Reward Earned",
                    description: "You earned 50 points for your recent order",
                    time: "2 days ago",
                    unread: false
                },
                {
                    id: 4,
                    icon: "bi-gift",
                    title: "New Offer",
                    description: "30% off on your next pizza order",
                    time: "3 days ago",
                    unread: false
                }
            ],
            
            // Notifications
            notifications: [
                {
                    id: 1,
                    title: "Order Update",
                    text: "Your order from Burger Palace is on the way",
                    time: "10 minutes ago",
                    unread: true
                },
                {
                    id: 2,
                    title: "New Offer",
                    text: "Get 20% off on Italian food today",
                    time: "1 hour ago",
                    unread: true
                },
                {
                    id: 3,
                    title: "Reward Points",
                    text: "You have 1250 reward points available",
                    time: "2 hours ago",
                    unread: true
                },
                {
                    id: 4,
                    title: "Order Delivered",
                    text: "Your order has been successfully delivered",
                    time: "Yesterday",
                    unread: false
                },
                {
                    id: 5,
                    title: "Restaurant Added",
                    text: "New Thai restaurant now available in your area",
                    time: "2 days ago",
                    unread: false
                }
            ]
        };

        // Chart instances
        let ordersChart = null;
        let spendingChart = null;

        // Utility Functions
        const utils = {
            // Format currency
            formatCurrency: function(amount) {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: 'USD'
                }).format(amount);
            },
            
            // Format date
            formatDate: function(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
            },
            
            // Format time ago
            timeAgo: function(timeString) {
                const now = new Date();
                const time = new Date(timeString);
                const diff = Math.floor((now - time) / 1000);
                
                if (diff < 60) return 'Just now';
                if (diff < 3600) return `${Math.floor(diff / 60)} minutes ago`;
                if (diff < 86400) return `${Math.floor(diff / 3600)} hours ago`;
                if (diff < 604800) return `${Math.floor(diff / 86400)} days ago`;
                return this.formatDate(timeString);
            },
            
            // Get status class
            getStatusClass: function(status) {
                switch(status) {
                    case 'delivered': return 'status-delivered';
                    case 'processing': return 'status-processing';
                    case 'pending': return 'status-pending';
                    case 'cancelled': return 'status-cancelled';
                    default: return 'status-pending';
                }
            },
            
            // Get status text
            getStatusText: function(status) {
                switch(status) {
                    case 'delivered': return 'Delivered';
                    case 'processing': return 'Processing';
                    case 'pending': return 'Pending';
                    case 'cancelled': return 'Cancelled';
                    default: return 'Pending';
                }
            }
        };

        // Dashboard Functions
        const dashboard = {
            // Initialize dashboard
            init: function() {
                this.loadOrdersTable();
                this.loadRestaurantsGrid();
                this.loadActivityTimeline();
                this.loadNotifications();
                this.initCharts();
                this.setupEventListeners();
                this.setupMenuToggle();
                this.setupNotificationPanel();
            },
            
            // Load orders table
            loadOrdersTable: function() {
                const container = document.getElementById('ordersTableBody');
                if (!container) return;
                
                container.innerHTML = '';
                
                dashboardData.orders.forEach(order => {
                    const itemsHTML = order.items.map(item => `
                        <div class="order-item-img" title="${item.name}">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                    `).join('');
                    
                    const row = `
                        <tr class="fade-in">
                            <td class="order-id">${order.id}</td>
                            <td>
                                <div class="order-items">
                                    ${itemsHTML}
                                    <span>${order.restaurant}</span>
                                </div>
                            </td>
                            <td>${utils.formatDate(order.date)}<br><small>${order.time}</small></td>
                            <td><strong>${utils.formatCurrency(order.total)}</strong></td>
                            <td>
                                <span class="order-status ${utils.getStatusClass(order.status)}">
                                    ${utils.getStatusText(order.status)}
                                </span>
                            </td>
                            <td>
                                <div class="order-actions">
                                    <button class="btn btn-sm btn-outline-primary" onclick="dashboard.viewOrder('${order.id}')">
                                        View
                                    </button>
                                    ${order.status === 'delivered' ? `
                                        <button class="btn btn-sm btn-outline-success" onclick="dashboard.reorder('${order.id}')">
                                            Reorder
                                        </button>
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                    
                    container.innerHTML += row;
                });
            },
            
            // Load restaurants grid
            loadRestaurantsGrid: function() {
                const container = document.getElementById('restaurantsGrid');
                if (!container) return;
                
                container.innerHTML = '';
                
                dashboardData.restaurants.forEach(restaurant => {
                    const card = `
                        <div class="restaurant-card fade-in">
                            <div class="restaurant-img">
                                <img src="${restaurant.image}" alt="${restaurant.name}">
                            </div>
                            <div class="restaurant-content">
                                <div class="restaurant-header">
                                    <h4 class="restaurant-name">${restaurant.name}</h4>
                                    <div class="restaurant-rating">
                                        <i class="bi bi-star-fill"></i>
                                        <span>${restaurant.rating}</span>
                                    </div>
                                </div>
                                <p class="restaurant-cuisine">${restaurant.cuisine}</p>
                                <div class="restaurant-info">
                                    <div class="restaurant-delivery">
                                        <i class="bi bi-clock"></i>
                                        <span>${restaurant.deliveryTime}</span>
                                    </div>
                                    <span>${restaurant.deliveryFee} delivery</span>
                                </div>
                                <div class="restaurant-actions">
                                    <button class="btn btn-outline-primary" onclick="dashboard.viewRestaurant(${restaurant.id})">
                                        View Menu
                                    </button>
                                    <button class="btn btn-primary" onclick="dashboard.orderFromRestaurant(${restaurant.id})">
                                        Order Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += card;
                });
            },
            
            // Load activity timeline
            loadActivityTimeline: function() {
                const container = document.getElementById('activityTimeline');
                if (!container) return;
                
                container.innerHTML = '';
                
                dashboardData.activities.forEach(activity => {
                    const item = `
                        <div class="activity-item fade-in">
                            <div class="activity-icon">
                                <i class="bi ${activity.icon}"></i>
                            </div>
                            <div class="activity-content">
                                <h4 class="activity-title">${activity.title}</h4>
                                <p class="activity-desc">${activity.description}</p>
                                <div class="activity-time">
                                    <i class="bi bi-clock"></i>
                                    <span>${activity.time}</span>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += item;
                });
            },
            
            // Load notifications
            loadNotifications: function() {
                const container = document.getElementById('notificationBody');
                if (!container) return;
                
                container.innerHTML = '';
                
                dashboardData.notifications.forEach(notification => {
                    const item = `
                        <div class="notification-item ${notification.unread ? 'unread' : ''}">
                            <h4 class="notification-title">${notification.title}</h4>
                            <p class="notification-text">${notification.text}</p>
                            <div class="notification-time">
                                <i class="bi bi-clock"></i>
                                <span>${notification.time}</span>
                            </div>
                        </div>
                    `;
                    
                    container.innerHTML += item;
                });
                
                // Update notification badge count
                const unreadCount = dashboardData.notifications.filter(n => n.unread).length;
                const badge = document.querySelector('.notification-badge');
                if (badge) {
                    badge.textContent = unreadCount;
                    badge.style.display = unreadCount > 0 ? 'flex' : 'none';
                }
            },
            
            // Initialize charts
            initCharts: function() {
                // Initialize Orders Chart
                this.initOrdersChart();
                
                // Initialize Spending Chart
                this.initSpendingChart();
            },
            
            // Initialize orders chart
            initOrdersChart: function() {
                const canvas = document.getElementById('ordersChart');
                if (!canvas) return;
                
                const ctx = canvas.getContext('2d');
                
                // Destroy existing chart
                if (ordersChart) {
                    ordersChart.destroy();
                }
                
                // Chart data
                const data = {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [
                        {
                            label: 'Orders',
                            data: [5, 8, 6, 10, 12, 15, 8],
                            backgroundColor: 'rgba(255, 107, 53, 0.1)',
                            borderColor: 'rgba(255, 107, 53, 1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }
                    ]
                };
                
                // Chart config
                const config = {
                    type: 'line',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                cornerRadius: 6
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false,
                                    color: 'rgba(0, 0, 0, 0.05)'
                                },
                                ticks: {
                                    stepSize: 2
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        elements: {
                            point: {
                                radius: 4,
                                hoverRadius: 6
                            }
                        }
                    }
                };
                
                // Create chart
                ordersChart = new Chart(ctx, config);
            },
            
            // Initialize spending chart
            initSpendingChart: function() {
                const canvas = document.getElementById('spendingChart');
                if (!canvas) return;
                
                const ctx = canvas.getContext('2d');
                
                // Destroy existing chart
                if (spendingChart) {
                    spendingChart.destroy();
                }
                
                // Chart data
                const data = {
                    labels: ['Fast Food', 'Italian', 'Asian', 'Healthy', 'Desserts'],
                    datasets: [{
                        data: [35, 25, 20, 15, 5],
                        backgroundColor: [
                            'rgba(255, 107, 53, 0.8)',
                            'rgba(52, 152, 219, 0.8)',
                            'rgba(46, 204, 113, 0.8)',
                            'rgba(155, 89, 182, 0.8)',
                            'rgba(241, 196, 15, 0.8)'
                        ],
                        borderColor: [
                            'rgba(255, 107, 53, 1)',
                            'rgba(52, 152, 219, 1)',
                            'rgba(46, 204, 113, 1)',
                            'rgba(155, 89, 182, 1)',
                            'rgba(241, 196, 15, 1)'
                        ],
                        borderWidth: 1
                    }]
                };
                
                // Chart config
                const config = {
                    type: 'doughnut',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            }
                        },
                        cutout: '70%'
                    }
                };
                
                // Create chart
                spendingChart = new Chart(ctx, config);
            },
            
            // Setup event listeners
            setupEventListeners: function() {
                // Logout button
                document.querySelector('.logout-btn').addEventListener('click', () => {
                    this.logout();
                });
                
                // Menu items
                document.querySelectorAll('.menu-item').forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Remove active class from all items
                        document.querySelectorAll('.menu-item').forEach(i => {
                            i.classList.remove('active');
                        });
                        
                        // Add active class to clicked item
                        this.classList.add('active');
                        
                        // In a real app, load the corresponding page/section
                        const menuText = this.querySelector('span').textContent;
                        dashboard.showNotification(`Loading ${menuText}...`, 'info');
                    });
                });
                
                // Place new order button
                document.querySelector('.orders-footer .btn-primary').addEventListener('click', (e) => {
                    e.preventDefault();
                    this.placeNewOrder();
                });
                
                // Search input
                const searchInput = document.querySelector('.search-bar input');
                if (searchInput) {
                    searchInput.addEventListener('keypress', (e) => {
                        if (e.key === 'Enter') {
                            this.handleSearch(searchInput.value);
                        }
                    });
                }
            },
            
            // Setup menu toggle
            setupMenuToggle: function() {
                const menuToggle = document.getElementById('menuToggle');
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');
                
                if (menuToggle && sidebar) {
                    menuToggle.addEventListener('click', () => {
                        sidebar.classList.toggle('active');
                        mainContent.classList.toggle('active');
                    });
                }
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', (e) => {
                    if (window.innerWidth <= 992) {
                        if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                            sidebar.classList.remove('active');
                            mainContent.classList.remove('active');
                        }
                    }
                });
            },
            
            // Setup notification panel
            setupNotificationPanel: function() {
                const notificationBtn = document.getElementById('notificationBtn');
                const notificationPanel = document.getElementById('notificationPanel');
                const notificationClose = document.getElementById('notificationClose');
                const notificationOverlay = document.getElementById('notificationOverlay');
                
                if (notificationBtn && notificationPanel) {
                    // Open notification panel
                    notificationBtn.addEventListener('click', () => {
                        notificationPanel.classList.add('active');
                        notificationOverlay.classList.add('active');
                        document.body.style.overflow = 'hidden';
                        
                        // Mark all notifications as read
                        dashboard.markNotificationsAsRead();
                    });
                    
                    // Close notification panel
                    notificationClose.addEventListener('click', () => {
                        this.closeNotificationPanel();
                    });
                    
                    notificationOverlay.addEventListener('click', () => {
                        this.closeNotificationPanel();
                    });
                    
                    // Close with Escape key
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && notificationPanel.classList.contains('active')) {
                            this.closeNotificationPanel();
                        }
                    });
                }
            },
            
            // Close notification panel
            closeNotificationPanel: function() {
                const notificationPanel = document.getElementById('notificationPanel');
                const notificationOverlay = document.getElementById('notificationOverlay');
                
                if (notificationPanel) {
                    notificationPanel.classList.remove('active');
                    notificationOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            },
            
            // Mark notifications as read
            markNotificationsAsRead: function() {
                dashboardData.notifications.forEach(notification => {
                    notification.unread = false;
                });
                
                this.loadNotifications();
            },
            
            // Show notification
            showNotification: function(message, type = 'success') {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                    <div class="notification-content">
                        <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                        <span>${message}</span>
                    </div>
                    <button class="notification-close">&times;</button>
                `;
                
                // Add to body
                document.body.appendChild(notification);
                
                // Style notification
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${type === 'success' ? '#2ecc71' : type === 'error' ? '#e74c3c' : '#3498db'};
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
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 5000);
            },
            
            // Handle search
            handleSearch: function(query) {
                if (!query.trim()) return;
                
                this.showNotification(`Searching for "${query}"...`, 'info');
                
                // In a real app, this would make an API call
                setTimeout(() => {
                    this.showNotification(`Found results for "${query}"`, 'success');
                }, 1000);
            },
            
            // View order details
            viewOrder: function(orderId) {
                this.showNotification(`Viewing order ${orderId}`, 'info');
                // In real app, navigate to order details page
            },
            
            // Reorder
            reorder: function(orderId) {
                this.showNotification(`Adding items from order ${orderId} to cart...`, 'info');
                
                // Simulate API call
                setTimeout(() => {
                    this.showNotification('Items added to cart! Proceed to checkout.', 'success');
                }, 1500);
            },
            
            // View restaurant
            viewRestaurant: function(restaurantId) {
                const restaurant = dashboardData.restaurants.find(r => r.id === restaurantId);
                if (restaurant) {
                    this.showNotification(`Opening ${restaurant.name} menu`, 'info');
                    // In real app, navigate to restaurant page
                }
            },
            
            // Order from restaurant
            orderFromRestaurant: function(restaurantId) {
                const restaurant = dashboardData.restaurants.find(r => r.id === restaurantId);
                if (restaurant) {
                    this.showNotification(`Starting order from ${restaurant.name}`, 'info');
                    // In real app, navigate to restaurant ordering page
                }
            },
            
            // Place new order
            placeNewOrder: function() {
                this.showNotification('Redirecting to restaurants...', 'info');
                // In real app, navigate to restaurants listing
            },
            
            // Logout
            logout: function() {
                if (confirm('Are you sure you want to logout?')) {
                    this.showNotification('Logging out...', 'info');
                    
                    // Simulate logout delay
                    setTimeout(() => {
                        this.showNotification('Successfully logged out!', 'success');
                        // In real app, redirect to login page
                        // window.location.href = '/login.html';
                    }, 1000);
                }
            }
        };

        // Initialize dashboard when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            dashboard.init();
            
            // Handle window resize for charts
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (ordersChart) ordersChart.resize();
                    if (spendingChart) spendingChart.resize();
                }, 250);
            });
        });
    </script>