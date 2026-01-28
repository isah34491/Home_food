<!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container-fluid">
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="navbar-nav ms-auto align-items-center">
                    <div class="nav-item dropdown me-3">
                        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="badge bg-danger rounded-pill notification-badge">5</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-0">
                            <div class="p-3 border-bottom">
                                <h6 class="mb-0">Notifications (5)</h6>
                            </div>
                            <div class="dropdown-list" style="max-height: 300px; overflow-y: auto;">
                                <a href="#" class="dropdown-item d-flex border-bottom py-3">
                                    <div class="me-3">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-cart-check text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold">New Order #1234</div>
                                        <small class="text-muted">2 minutes ago</small>
                                    </div>
                                </a>
                                <a href="#" class="dropdown-item d-flex border-bottom py-3">
                                    <div class="me-3">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-check-circle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Order #1220 Delivered</div>
                                        <small class="text-muted">15 minutes ago</small>
                                    </div>
                                </a>
                                <a href="#" class="dropdown-item d-flex border-bottom py-3">
                                    <div class="me-3">
                                        <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Low Inventory Alert</div>
                                        <small class="text-muted">1 hour ago</small>
                                    </div>
                                </a>
                            </div>
                            <div class="p-2 text-center">
                                <a href="#" class="text-decoration-none">View All Notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="nav-item dropdown">
                        <a class="nav-link d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Admin+User&background=ff6b35&color=fff" class="rounded-circle me-2" width="35" height="35" alt="Admin">
                            <span class="d-none d-md-inline">Admin User</span>
                            <i class="bi bi-chevron-down ms-1"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item"><i class="bi bi-person me-2"></i> Logout</a>
                     
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Dashboard Content -->
        <div class="container-fluid p-4">
            <!-- Page Title -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Dashboard Overview</h2>

            </div>
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Total Orders</h6>
                                    <h2 class="fw-bold">1,248</h2>
                                    <span class="badge bg-success">+12% from last month</span>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Revenue</h6>
                                    <h2 class="fw-bold">$24,580</h2>
                                    <span class="badge bg-success">+8% from last month</span>
                                </div>
                                <div class="stat-icon bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Active Customers</h6>
                                    <h2 class="fw-bold">856</h2>
                                    <span class="badge bg-success">+5% from last month</span>
                                </div>
                                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Avg. Delivery Time</h6>
                                    <h2 class="fw-bold">32 min</h2>
                                    <span class="badge bg-danger">+2 min from last month</span>
                                </div>
                                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                                    <i class="bi bi-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts and Recent Orders -->
            <div class="row g-4 mb-4">
                <!-- Orders Chart -->
                <div class="col-lg-8">
                    <div class="chart-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5>Orders Overview</h5>
                            <div>
                                <select class="form-select form-select-sm w-auto d-inline">
                                    <option>Last 7 Days</option>
                                    <option selected>Last 30 Days</option>
                                    <option>Last 90 Days</option>
                                </select>
                            </div>
                        </div>
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
                
                <!-- Top Products -->
                <div class="col-lg-4">
                    <div class="top-product-card">
                        <h5 class="mb-4">Top Selling Items</h5>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex align-items-center border-0 px-0 py-3">
                                <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" class="product-img me-3" alt="Burger">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Classic Burger</h6>
                                    <small class="text-muted">Fast Food</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">142 orders</div>
                                    <small class="text-success">+12%</small>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center border-0 px-0 py-3">
                                <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" class="product-img me-3" alt="Pizza">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Pepperoni Pizza</h6>
                                    <small class="text-muted">Italian</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">98 orders</div>
                                    <small class="text-success">+8%</small>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center border-0 px-0 py-3">
                                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" class="product-img me-3" alt="Salad">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Caesar Salad</h6>
                                    <small class="text-muted">Healthy</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">76 orders</div>
                                    <small class="text-success">+15%</small>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center border-0 px-0 py-3">
                                <img src="https://images.unsplash.com/photo-1559715745-e1b33a271c8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" class="product-img me-3" alt="Sushi">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Sushi Platter</h6>
                                    <small class="text-muted">Japanese</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">64 orders</div>
                                    <small class="text-success">+5%</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders Table -->
            <div class="row">
                <div class="col-12">
                    <div class="recent-orders-table">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Orders</h5>
                            <a href="#" class="text-decoration-none">View All Orders</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Order Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="ordersTableBody">
                                    <!-- Orders will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <footer class="mt-5 pt-4 border-top">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted">© 2023 FoodDash Admin Dashboard. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-muted">Last updated: <span id="lastUpdated"></span></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>