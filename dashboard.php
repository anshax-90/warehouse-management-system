<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Dashboard';
$page_description = 'Warehouse Management System Overview';
$page_icon = 'chart-line';
$show_add_button = true;
$add_button_action = 'window.location.href="sales.php"';
$add_button_icon = 'shopping-cart';
$add_button_text = 'New Sale';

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
    ORDER BY date
")->fetchAll();

// Start content capture
ob_start();
?>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-white"></i>
            </div>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Revenue</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">$<?php echo number_format($totalRevenue, 2); ?></h3>
        <p class="text-sm text-gray-600 mt-1">Total Revenue</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Sales</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalSales; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Total Sales</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-white"></i>
            </div>
            <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Products</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalProducts; ?></h3>
        <p class="text-sm text-gray-600 mt-1">In Inventory</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-white"></i>
            </div>
            <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Customers</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalCustomers; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Total Customers</p>
    </div>
</div>

<!-- Low Stock Alert -->
<?php if ($lowStockProducts > 0): ?>
<div class="cute-card rounded-xl p-6 mb-8 border-l-4 border-red-500">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
            Low Stock Alert
        </h3>
        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
            <?php echo $lowStockProducts; ?> items need restocking
        </span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php
        $lowStockItems = $pdo->query("SELECT name, qty FROM products WHERE qty <= 5 ORDER BY qty ASC LIMIT 6")->fetchAll();
        foreach ($lowStockItems as $item):
        ?>
        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
            <div>
                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($item['name']); ?></p>
                <p class="text-sm text-gray-600">Current stock: <?php echo $item['qty']; ?></p>
            </div>
            <a href="products.php" class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm">Restock</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="cute-card rounded-xl p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Quick Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="products.php" class="block p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg hover:shadow-lg transition-all duration-200">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mb-3">
                <i class="fas fa-box text-white"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Manage Products</h4>
            <p class="text-sm text-gray-600 mt-1">Add, edit, delete products</p>
        </a>
        
        <a href="customers.php" class="block p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg hover:shadow-lg transition-all duration-200">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mb-3">
                <i class="fas fa-users text-white"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Manage Customers</h4>
            <p class="text-sm text-gray-600 mt-1">Add, edit, delete customers</p>
        </a>
        
        <a href="sales.php" class="block p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg hover:shadow-lg transition-all duration-200">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mb-3">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
            <h4 class="font-semibold text-gray-800">Create Sales</h4>
            <p class="text-sm text-gray-600 mt-1">Record sales transactions</p>
        </a>
        
        <a href="reports.php" class="block p-4 bg-gradient-to-r from-orange-50 to-red-50 rounded-lg hover:shadow-lg transition-all duration-200">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mb-3">
                <i class="fas fa-chart-bar text-white"></i>
            </div>
            <h4 class="font-semibold text-gray-800">View Reports</h4>
            <p class="text-sm text-gray-600 mt-1">Analytics and insights</p>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="cute-card rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Activity</h3>
        <a href="sales.php" class="text-purple-600 hover:text-purple-800 text-sm font-medium">View All</a>
    </div>
    <div class="space-y-4">
        <?php if (!empty($recentSales)): ?>
            <?php foreach ($recentSales as $sale): ?>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800"><?php echo htmlspecialchars($sale['product_name']); ?></p>
                            <p class="text-sm text-gray-600">Customer: <?php echo htmlspecialchars($sale['customer_name'] ?: 'Guest'); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">$<?php echo number_format($sale['total_price'], 2); ?></p>
                        <p class="text-xs text-gray-500"><?php echo date('M j, g:i A', strtotime($sale['sale_date'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-8">
                <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-600">No sales yet today</p>
                <a href="sales.php" class="mt-3 inline-block px-4 py-2 cute-button text-white rounded-lg">Create First Sale</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
