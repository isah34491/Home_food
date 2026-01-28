<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sample data for orders
        const orders = [
            { id: "#1234", customer: "John Smith", items: 3, total: "$42.50", status: "Delivered", time: "10:30 AM" },
            { id: "#1235", customer: "Emma Johnson", items: 5, total: "$68.75", status: "On the way", time: "11:15 AM" },
            { id: "#1236", customer: "Michael Brown", items: 2, total: "$24.99", status: "Preparing", time: "11:45 AM" },
            { id: "#1237", customer: "Sarah Davis", items: 4, total: "$52.80", status: "Pending", time: "12:20 PM" },
            { id: "#1238", customer: "Robert Wilson", items: 1, total: "$15.99", status: "Delivered", time: "01:05 PM" },
            { id: "#1239", customer: "Lisa Miller", items: 3, total: "$38.45", status: "On the way", time: "01:40 PM" },
            { id: "#1240", customer: "David Taylor", items: 2, total: "$29.99", status: "Preparing", time: "02:15 PM" },
            { id: "#1241", customer: "Jessica Anderson", items: 4, total: "$47.20", status: "Pending", time: "02:50 PM" }
        ];
        
        // Set current date
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        
        // Set last updated time
        document.getElementById('lastUpdated').textContent = new Date().toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        
        // Populate orders table
        function populateOrdersTable() {
            const tableBody = document.getElementById('ordersTableBody');
            tableBody.innerHTML = '';
            
            orders.forEach(order => {
                let statusClass = '';
                switch(order.status) {
                    case 'Delivered': statusClass = 'bg-success'; break;
                    case 'On the way': statusClass = 'bg-primary'; break;
                    case 'Preparing': statusClass = 'bg-warning'; break;
                    case 'Pending': statusClass = 'bg-secondary'; break;
                }
                
                const row = `
                    <tr>
                        <td><strong>${order.id}</strong></td>
                        <td>${order.customer}</td>
                        <td>${order.items} items</td>
                        <td><strong>${order.total}</strong></td>
                        <td><span class="order-status-badge ${statusClass}">${order.status}</span></td>
                        <td>${order.time}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">View</button>
                            <button class="btn btn-sm btn-outline-success">Update</button>
                        </td>
                    </tr>
                `;
                
                tableBody.innerHTML += row;
            });
        }
       
        
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('mainContent').classList.toggle('active');
        });
        
        // Update notification badge
        function updateNotificationBadge() {
            // Simulate updating notification count
            const badge = document.querySelector('.notification-badge');
            const count = parseInt(badge.textContent);
            
            // Randomly add or remove notifications
            const change = Math.random() > 0.5 ? 1 : -1;
            const newCount = Math.max(0, count + change);
            badge.textContent = newCount;
            
            // Update badge color based on count
            if (newCount === 0) {
                badge.classList.remove('bg-danger');
                badge.classList.add('bg-secondary');
            } else {
                badge.classList.remove('bg-secondary');
                badge.classList.add('bg-danger');
            }
        }
        
        // Simulate real-time updates
        function simulateRealTimeUpdates() {
            // Update notification badge every 30 seconds
            setInterval(updateNotificationBadge, 30000);
            
            // Update stats every minute
            setInterval(() => {
                const stats = document.querySelectorAll('.stat-card h2');
                
                stats.forEach(stat => {
                    const currentValue = parseFloat(stat.textContent.replace(/[^0-9.]/g, ''));
                    const isCurrency = stat.textContent.includes('$');
                    
                    // Random small change
                    const change = (Math.random() * 10 - 5) / 100; // -5% to +5%
                    const newValue = Math.max(0, currentValue * (1 + change));
                    
                    if (isCurrency) {
                        stat.textContent = '$' + newValue.toLocaleString('en-US', {maximumFractionDigits: 0});
                    } else if (stat.textContent.includes('min')) {
                        const newTime = Math.max(15, Math.min(45, Math.round(newValue)));
                        stat.textContent = newTime + ' min';
                    } else {
                        stat.textContent = Math.round(newValue).toLocaleString('en-US');
                    }
                });
            }, 60000);
        }
        
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            populateOrdersTable();
            initChart();
            simulateRealTimeUpdates();
            
            // Set active menu item
            const menuItems = document.querySelectorAll('.sidebar-menu a');
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (!this.href || this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                    
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>