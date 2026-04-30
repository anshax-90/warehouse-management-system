<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Get report parameters
$date_range = $_GET['date_range'] ?? '7';
$report_type = $_GET['report_type'] ?? 'overview';

// Date filtering
switch($date_range) {
    case '30':
        $date_condition = "WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        break;
    case '90':
        $date_condition = "WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)";
        break;
    default:
        $date_condition = "WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
}

// Overview Statistics
$total_sales = $pdo->query("SELECT COUNT(*) FROM sales $date_condition")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_price) FROM sales $date_condition")->fetchColumn() ?: 0;
$avg_order_value = $total_sales > 0 ? $total_revenue / $total_sales : 0;

// Top Products
$top_products = $pdo->query("
    SELECT p.name, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    $date_condition
    GROUP BY p.id 
    ORDER BY total_sold DESC 
    LIMIT 10
")->fetchAll();

// Top Customers
$top_customers = $pdo->query("
    SELECT c.name, COUNT(s.id) as order_count, SUM(s.total_price) as total_spent 
    FROM sales s 
    JOIN customers c ON s.customer_id = c.id 
    $date_condition AND s.customer_id IS NOT NULL
    GROUP BY c.id 
    ORDER BY total_spent DESC 
    LIMIT 10
")->fetchAll();

// Sales by Day
$sales_by_day = $pdo->query("
    SELECT DATE(sale_date) as date, COUNT(*) as sales_count, SUM(total_price) as daily_revenue 
    FROM sales 
    $date_condition
    GROUP BY DATE(sale_date) 
    ORDER BY date DESC
")->fetchAll();

// Category Performance
$category_performance = $pdo->query("
    SELECT p.category, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    $date_condition
    GROUP BY p.category 
    ORDER BY revenue DESC
")->fetchAll();

// Low Stock Alert
$low_stock_products = $pdo->query("
    SELECT name, qty, category 
    FROM products 
    WHERE qty <= 5 
    ORDER BY qty ASC
")->fetchAll();

// Store Performance
$store_performance = $pdo->query("
    SELECT st.store_name, COUNT(s.id) as sales_count, SUM(s.total_price) as revenue 
    FROM sales s 
    JOIN stores st ON s.store_id = st.id 
    $date_condition
    GROUP BY st.id 
    ORDER BY revenue DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Warehouse Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cute-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .cute-card {
            background: linear-gradient(145deg, #ffffff, #f3f4f6);
            box-shadow: 20px 20px 60px #d1d5db, -20px -20px 60px #ffffff;
        }
        .cute-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .cute-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen">
    
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="ml-64">
        <!-- Top Header -->
        <?php include 'includes/new_header.php'; ?>
        
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-chart-bar mr-4 text-purple-600"></i>
                            Analytics & Reports
                        </h1>
                        <p class="text-gray-600 mt-2">Comprehensive insights into your business performance</p>
                    </div>
                    <div class="flex space-x-3">
                        <select onchange="changeDateRange(this.value)" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500">
                            <option value="7" <?php echo $date_range === '7' ? 'selected' : ''; ?>>Last 7 Days</option>
                            <option value="30" <?php echo $date_range === '30' ? 'selected' : ''; ?>>Last 30 Days</option>
                            <option value="90" <?php echo $date_range === '90' ? 'selected' : ''; ?>>Last 90 Days</option>
                        </select>
                        <button onclick="exportReport()" class="cute-button text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_sales; ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Sales</p>
                    <p class="text-xs text-gray-500 mt-2">Selected period</p>
                </div>

                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">$<?php echo number_format($total_revenue, 2); ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Revenue</p>
                    <p class="text-xs text-gray-500 mt-2">Selected period</p>
                </div>

                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">$<?php echo number_format($avg_order_value, 2); ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Avg Order Value</p>
                    <p class="text-xs text-gray-500 mt-2">Per transaction</p>
                </div>

                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800"><?php echo count($low_stock_products); ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Low Stock Items</p>
                    <p class="text-xs text-gray-500 mt-2">Need restocking</p>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Sales Trend Chart -->
                <div class="cute-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Sales Trend</h2>
                    <canvas id="salesTrendChart" height="150"></canvas>
                </div>

                <!-- Category Performance -->
                <div class="cute-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Category Performance</h2>
                    <canvas id="categoryChart" height="150"></canvas>
                </div>
            </div>

            <!-- Tables Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Top Products -->
                <div class="cute-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Top Products</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-2 px-3 font-semibold text-gray-700 text-sm">Product</th>
                                    <th class="text-center py-2 px-3 font-semibold text-gray-700 text-sm">Sold</th>
                                    <th class="text-right py-2 px-3 font-semibold text-gray-700 text-sm">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_products as $product): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-2 px-3">
                                            <div class="font-medium text-gray-900 text-sm"><?php echo htmlspecialchars($product['name']); ?></div>
                                        </td>
                                        <td class="py-2 px-3 text-center">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                                <?php echo $product['total_sold']; ?>
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 text-right">
                                            <span class="font-bold text-green-600 text-sm">$<?php echo number_format($product['revenue'], 2); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Customers -->
                <div class="cute-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Top Customers</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-2 px-3 font-semibold text-gray-700 text-sm">Customer</th>
                                    <th class="text-center py-2 px-3 font-semibold text-gray-700 text-sm">Orders</th>
                                    <th class="text-right py-2 px-3 font-semibold text-gray-700 text-sm">Spent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_customers as $customer): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-2 px-3">
                                            <div class="font-medium text-gray-900 text-sm"><?php echo htmlspecialchars($customer['name']); ?></div>
                                        </td>
                                        <td class="py-2 px-3 text-center">
                                            <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-medium">
                                                <?php echo $customer['order_count']; ?>
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 text-right">
                                            <span class="font-bold text-green-600 text-sm">$<?php echo number_format($customer['total_spent'], 2); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <?php if (!empty($low_stock_products)): ?>
                <div class="cute-card rounded-2xl p-6 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-exclamation-triangle text-orange-500 mr-3"></i>
                            Low Stock Alert
                        </h2>
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-sm font-medium">
                            <?php echo count($low_stock_products); ?> items need restocking
                        </span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($low_stock_products as $product): ?>
                            <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($product['name']); ?></p>
                                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($product['category']); ?></p>
                                </div>
                                <div class="text-right">
                                    <span class="px-3 py-1 bg-red-600 text-white rounded-full text-sm font-bold">
                                        <?php echo $product['qty']; ?> left
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Store Performance -->
            <div class="cute-card rounded-2xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Store Performance</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($store_performance as $store): ?>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <h3 class="font-bold text-gray-800 mb-3"><?php echo htmlspecialchars($store['store_name']); ?></h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Sales Count</span>
                                    <span class="font-medium text-gray-900"><?php echo $store['sales_count']; ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Revenue</span>
                                    <span class="font-bold text-green-600">$<?php echo number_format($store['revenue'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sales Trend Chart
        const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
        new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_reverse(array_column($sales_by_day, 'date'))); ?>,
                datasets: [{
                    label: 'Daily Revenue',
                    data: <?php echo json_encode(array_reverse(array_column($sales_by_day, 'daily_revenue'))); ?>,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });

        // Category Performance Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($category_performance, 'category')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($category_performance, 'revenue')); ?>,
                    backgroundColor: [
                        '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#ef4444'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': $' + context.parsed.toFixed(2);
                            }
                        }
                    }
                }
            }
        });

        // Change date range
        function changeDateRange(days) {
            window.location.href = `reports.php?date_range=${days}`;
        }

        // Export report (placeholder)
        function exportReport() {
            alert('Export functionality would download a CSV/Excel file with all report data');
        }
    </script>
</body>
</html>
