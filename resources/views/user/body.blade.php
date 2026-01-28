 <!-- Main Content -->
        <main class="main-content" id="mainContent">
            <!-- Top Navigation -->
            <nav class="top-nav">
                <button class="menu-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="search-bar">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search orders, restaurants, or dishes...">
                    </div>
                </div>
                
                <div class="top-nav-actions">
                    <button class="notification-btn" id="notificationBtn">
                        <i class="bi bi-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    
                    <div class="user-dropdown" data-bs-toggle="dropdown">
                        <div class="user-dropdown-avatar">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="User">
                        </div>
                        <span>Emmanuel Isah</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </nav>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">Welcome back,Isah! 👋</h1>
                    <p class="page-subtitle">Here's what's happening with your food delivery account today.</p>
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Total Orders</h3>
                            <div class="stat-icon primary">
                                <i class="bi bi-cart-check"></i>
                            </div>
                        </div>
                        <h2 class="stat-value">48</h2>
                        <div class="stat-change positive">
                            <i class="bi bi-arrow-up"></i>
                            <span>12% from last month</span>
                        </div>
                    </div> 
                    <div class="stat-card blue">
                        <div class="stat-header">
                            <h3 class="stat-title">Active Orders</h3>
                            <div class="stat-icon blue">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <h2 class="stat-value">2</h2>
                        <div class="stat-change negative">
                            <i class="bi bi-clock"></i>
                            <span>1 preparing, 1 on the way</span>
                        </div>
                    </div>
                    
                    <div class="stat-card purple">
                        <div class="stat-header">
                            <h3 class="stat-title">Reward Points</h3>
                            <div class="stat-icon purple">
                                <i class="bi bi-star"></i>
                            </div>
                        </div>
                        <h2 class="stat-value">1,250</h2>
                        <div class="stat-change positive">
                            <i class="bi bi-gift"></i>
                            <span>Redeem for $12.50 off</span>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="recent-orders">
                    <div class="orders-header">
                        <h3 class="orders-title">Recent Orders</h3>
                        <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Items</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ordersTableBody">
                                <!-- Orders will be loaded by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="orders-footer">
                        <a href="#" class="btn btn-primary">Place New Order</a>
                    </div>
                </div>
                
                <!-- Two Column Layout -->
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Favorite Restaurants -->
                        <div class="favorites-section">
                            <div class="section-header">
                                <h3 class="section-title">Favorite Restaurants</h3>
                                <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
                            </div>
                            
                            <div class="restaurants-grid" id="restaurantsGrid">
                                <!-- Restaurants will be loaded by JavaScript -->
                            </div>
                        </div>
                    </div>
    
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <footer class="dashboard-footer">
                <p>&copy; 2023 QuickBite User Dashboard. All rights reserved.</p>
            </footer>
        </main>
        
        <!-- Notification Panel -->
        <div class="notification-panel" id="notificationPanel">
            <div class="notification-header">
                <h3 class="notification-title">Notifications</h3>
                <button class="notification-close" id="notificationClose">&times;</button>
            </div>
            
            <div class="notification-body" id="notificationBody">
                <!-- Notifications will be loaded by JavaScript -->
            </div>
            
            <div class="notification-footer">
                <a href="#" class="btn btn-outline-primary btn-sm">View All Notifications</a>
            </div>
        </div>
        
        <div class="notification-overlay" id="notificationOverlay"></div>
    </div>