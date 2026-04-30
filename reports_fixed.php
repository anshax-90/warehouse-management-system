<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Reports';
$page_description = 'Analytics and insights';
$page_icon = 'chart-bar';
$show_add_button = false;

// Fetch analytics data
$totalRevenue = $pdo->query("SELECT SUM(total_price) FROM sales")->fetchColumn() ?: 0;
$totalSales = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

// Top products
$topProducts = $pdo->query("
    SELECT p.name, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    GROUP BY p.id 
    ORDER BY total_sold DESC 
    LIMIT 10
")->fetchAll();

// Recent sales
$recentSales = $pdo->query("
    SELECT s.*, p.name as product_name, c.name as customer_name 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    LEFT JOIN customers c ON s.customer_id = c.id 
    ORDER BY s.sale_date DESC 
    LIMIT 10
")->fetchAll();

// Sales by month
$monthlySales = $pdo->query("
    SELECT DATE_FORMAT(sale_date, '%Y-%m') as month, SUM(total_price) as revenue, COUNT(*) as count
    FROM sales 
    WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(sale_date, '%Y-%m')
    ORDER BY month
")->fetchAll();

// Start content capture
ob_start();
?>

<!-- Analytics Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-white"></i>
            </div>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Total Revenue</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">$<?php echo number_format($totalRevenue, 2); ?></h3>
        <p class="text-sm text-gray-600 mt-1">All time revenue</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Total Sales</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalSales; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Total transactions</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-white"></i>
            </div>
            <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Products</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalProducts; ?></h3>
        <p class="text-sm text-gray-600 mt-1">In inventory</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-white"></i>
            </div>
            <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Customers</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalCustomers; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Total customers</p>
    </div>
</div>

<!-- Top Products -->
<div class="cute-card rounded-2xl p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Top Selling Products</h3>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 px-4">Product</th>
                    <th class="text-left py-3 px-4">Units Sold</th>
                    <th class="text-left py-3 px-4">Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topProducts as $product): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4"><?php echo htmlspecialchars($product['name']); ?></td>
                        <td class="py-3 px-4"><?php echo $product['total_sold']; ?></td>
                        <td class="py-3 px-4 font-bold text-green-600">$<?php echo number_format($product['revenue'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Monthly Sales Trend -->
<div class="cute-card rounded-2xl p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Monthly Sales Trend</h3>
    
    <div class="space-y-4">
        <?php foreach ($monthlySales as $month): ?>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-800"><?php echo date('F Y', strtotime($month['month'] . '-01')); ?></p>
                    <p class="text-sm text-gray-600"><?php echo $month['count']; ?> sales</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">$<?php echo number_format($month['revenue'], 2); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Recent Sales -->
<div class="cute-card rounded-2xl p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Recent Sales</h3>
    
    <div class="space-y-4">
        <?php foreach ($recentSales as $sale): ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($sale['product_name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in'); ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">$<?php echo number_format($sale['total_price'], 2); ?></p>
                    <p class="text-xs text-gray-500"><?php echo date('M j, H:i', strtotime($sale['sale_date'])); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
