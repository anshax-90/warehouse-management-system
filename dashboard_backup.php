<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Comprehensive Analytics
$totalRevenue = $pdo->query("SELECT SUM(total_price) FROM sales")->fetchColumn() ?: 0;
$totalSales = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

// Fix low stock query - check if qty column exists first
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE qty <= 5");
    $lowStockProducts = $stmt->fetchColumn();
} catch (PDOException $e) {
    // If qty column doesn't exist, add it and set default value
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN qty INT DEFAULT 0");
        $lowStockProducts = 0; // All products have qty=0 after adding column
    } catch (PDOException $alterError) {
        $lowStockProducts = 0; // Fallback value
    }
}

// Top Products
$topProducts = $pdo->query("
    SELECT p.name, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    GROUP BY p.id 
    ORDER BY total_sold DESC 
    LIMIT 5
")->fetchAll();

// Recent Sales
$recentSales = $pdo->query("
    SELECT s.*, p.name as product_name, c.name as customer_name 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    LEFT JOIN customers c ON s.customer_id = c.id 
    ORDER BY s.sale_date DESC 
    LIMIT 5
")->fetchAll();

// Sales Data for Chart (Last 7 Days)
$chartData = $pdo->query("
    SELECT DATE(sale_date) as date, SUM(total_price) as daily_total, COUNT(*) as daily_sales 
    FROM sales 
    WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
    GROUP BY DATE(sale_date) 
    ORDER BY date ASC
")->fetchAll();

// Today's Stats
$todayRevenue = $pdo->query("SELECT SUM(total_price) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn() ?: 0;
$todaySales = $pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warehouse Management</title>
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
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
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
                            <i class="fas fa-chart-line mr-4 text-purple-600"></i>
                            Dashboard Overview
                        </h1>
                        <p class="text-gray-600 mt-2">Real-time insights into your warehouse operations</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Last updated</p>
                        <p class="text-lg font-semibold text-gray-700"><?php echo date('g:i A'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Revenue -->
                <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">
                            <?php echo $todayRevenue > 0 ? '+' . number_format(($todayRevenue / $totalRevenue) * 100, 1) . '%' : '0%'; ?>
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">$<?php echo number_format($totalRevenue, 2); ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Revenue</p>
                    <p class="text-xs text-gray-500 mt-2">Today: $<?php echo number_format($todayRevenue, 2); ?></p>
                </div>

                <!-- Total Sales -->
                <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                            <?php echo $todaySales; ?> today
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalSales; ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Sales</p>
                    <p class="text-xs text-gray-500 mt-2">All time transactions</p>
                </div>

                <!-- Products -->
                <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-white"></i>
                        </div>
                        <?php if ($lowStockProducts > 0): ?>
                            <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full animate-pulse-slow">
                                <?php echo $lowStockProducts; ?> low
                            </span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalProducts; ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Products</p>
                    <p class="text-xs text-gray-500 mt-2">In inventory</p>
                </div>

                <!-- Customers -->
                <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">
                            Active
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalCustomers; ?></h3>
                    <p class="text-sm text-gray-600 mt-1">Total Customers</p>
                    <p class="text-xs text-gray-500 mt-2">Registered accounts</p>
                </div>
            </div>

            <!-- Charts and Tables Row -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Sales Chart -->
                <div class="lg:col-span-2 cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Sales Trend</h2>
                        <div class="flex space-x-2">
                            <button onclick="updateChartPeriod('7')" class="px-3 py-1 text-sm rounded-lg <?php echo !isset($_GET['period']) || $_GET['period'] === '7' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-600'; ?>">7D</button>
                            <button onclick="updateChartPeriod('30')" class="px-3 py-1 text-sm rounded-lg <?php echo isset($_GET['period']) && $_GET['period'] === '30' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-600'; ?>">30D</button>
                        </div>
                    </div>
                    <canvas id="salesChart" height="120"></canvas>
                </div>

                <!-- Top Products -->
                <div class="cute-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Top Products</h2>
                    <div class="space-y-3">
                        <?php foreach ($topProducts as $index => $product): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-bold text-purple-600"><?php echo $index + 1; ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($product['name']); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo $product['total_sold']; ?> sold</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-600">$<?php echo number_format($product['revenue'], 2); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Sales Table -->
            <div class="cute-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Recent Sales</h2>
                    <a href="sales.php" class="text-purple-600 hover:text-purple-800 text-sm font-medium">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Product</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Customer</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Qty</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Total</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentSales as $sale): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($sale['product_name']); ?></div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-gray-600"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Guest'); ?></span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                            <?php echo $sale['quantity']; ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="font-bold text-green-600">$<?php echo number_format($sale['total_price'], 2); ?></span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-sm text-gray-500"><?php echo date('M j, g:i A', strtotime($sale['sale_date'])); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($recentSales)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No sales yet</h3>
                        <p class="text-gray-500">Start by creating your first sale</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($chartData, 'date')); ?>,
                datasets: [{
                    label: 'Revenue ($)',
                    data: <?php echo json_encode(array_column($chartData, 'daily_total')); ?>,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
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
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Revenue: $' + context.parsed.y.toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Update chart period
        function updateChartPeriod(days) {
            window.location.href = `dashboard.php?period=${days}`;
        }

        // Auto-refresh dashboard every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>