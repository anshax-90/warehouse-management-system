<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Sale
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $store_id = intval($_POST['store_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit_price = floatval($_POST['unit_price'] ?? 0);
    
    if ($product_id && $store_id && $quantity > 0 && $unit_price > 0) {
        try {
            // Start transaction
            $pdo->beginTransaction();
            
            // Get product info and check stock
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if (!$product) {
                throw new Exception("Product not found");
            }
            
            if ($product['qty'] < $quantity) {
                throw new Exception("Insufficient stock. Only {$product['qty']} available.");
            }
            
            // Calculate total price
            $total_price = $quantity * $unit_price;
            
            // Insert sale
            $stmt = $pdo->prepare("INSERT INTO sales (product_id, customer_id, store_id, quantity, unit_price, total_price, sale_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$product_id, $customer_id ?: null, $store_id, $quantity, $unit_price, $total_price]);
            
            // Update product stock
            $stmt = $pdo->prepare("UPDATE products SET qty = qty - ? WHERE id = ?");
            $stmt->execute([$quantity, $product_id]);
            
            // Commit transaction
            $pdo->commit();
            
            $message = "Sale created successfully! Stock updated.";
            $message_type = "success";
            
        } catch (Exception $e) {
            $pdo->rollback();
            $message = "Error creating sale: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill all required fields correctly.";
        $message_type = "error";
    }
}

// Delete Sale
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Get sale info
        $stmt = $pdo->prepare("SELECT * FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        $sale = $stmt->fetch();
        
        if (!$sale) {
            throw new Exception("Sale not found");
        }
        
        // Restore product stock
        $stmt = $pdo->prepare("UPDATE products SET qty = qty + ? WHERE id = ?");
        $stmt->execute([$sale['quantity'], $sale['product_id']]);
        
        // Delete sale
        $stmt = $pdo->prepare("DELETE FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        
        // Commit transaction
        $pdo->commit();
        
        $message = "Sale deleted and stock restored!";
        $message_type = "success";
        
    } catch (Exception $e) {
        $pdo->rollback();
        $message = "Error deleting sale: " . $e->getMessage();
        $message_type = "error";
    }
    header("Location: sales.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch sales with filters
$search = trim($_GET['search'] ?? '');
$customer_filter = intval($_GET['customer'] ?? 0);
$date_filter = $_GET['date'] ?? '';

$query = "SELECT s.*, p.name as product_name, c.name as customer_name, st.store_name 
          FROM sales s
          LEFT JOIN products p ON s.product_id = p.id
          LEFT JOIN customers c ON s.customer_id = c.id
          LEFT JOIN stores st ON s.store_id = st.id
          WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (p.name LIKE ? OR c.name LIKE ? OR st.store_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($customer_filter) {
    $query .= " AND s.customer_id = ?";
    $params[] = $customer_filter;
}

if ($date_filter) {
    $query .= " AND DATE(s.sale_date) = ?";
    $params[] = $date_filter;
}

$query .= " ORDER BY s.sale_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$sales = $stmt->fetchAll();

// Get dropdown data
try {
    $products = $pdo->query("SELECT id, name, qty, price FROM products ORDER BY name")->fetchAll();
} catch (PDOException $e) {
    // If qty column doesn't exist, select without it
    $products = $pdo->query("SELECT id, name, price FROM products ORDER BY name")->fetchAll();
    // Add qty=0 to each product for compatibility
    foreach ($products as &$product) {
        $product['qty'] = 0;
    }
}
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name")->fetchAll();
$stores = $pdo->query("SELECT id, store_name FROM stores ORDER BY store_name")->fetchAll();

// Get sales statistics
$total_sales = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_price) FROM sales")->fetchColumn();
$sales_today = $pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn();
$revenue_today = $pdo->query("SELECT SUM(total_price) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales - Warehouse Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                            <i class="fas fa-shopping-cart mr-4 text-purple-600"></i>
                            Sales Management
                        </h1>
                        <p class="text-gray-600 mt-2">Track and manage your sales transactions</p>
                    </div>
                    <button onclick="showAddModal()" class="cute-button text-white px-6 py-3 rounded-full flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        New Sale
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Sales</p>
                            <p class="text-3xl font-bold text-purple-600"><?php echo $total_sales; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                </div>
                
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Revenue</p>
                            <p class="text-3xl font-bold text-green-600">$<?php echo number_format($total_revenue ?: 0, 2); ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                    </div>
                </div>
                
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Sales Today</p>
                            <p class="text-3xl font-bold text-orange-600"><?php echo $sales_today; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-day text-white"></i>
                        </div>
                    </div>
                </div>
                
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Revenue Today</p>
                            <p class="text-3xl font-bold text-purple-600">$<?php echo number_format($revenue_today ?: 0, 2); ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Alert -->
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                    <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="cute-card rounded-2xl p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-2"></i>Search
                        </label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search sales..."
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Customer
                        </label>
                        <select name="customer" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Customers</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>" <?php echo $customer_filter === $customer['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($customer['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Date
                        </label>
                        <input type="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg w-full">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sales Table -->
            <div class="cute-card rounded-2xl p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Date</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Product</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Customer</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Store</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Quantity</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Unit Price</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Total</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales as $sale): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="text-sm text-gray-900"><?php echo date('M j, Y', strtotime($sale['sale_date'])); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo date('g:i A', strtotime($sale['sale_date'])); ?></div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($sale['product_name']); ?></div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-gray-600"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Guest'); ?></span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-gray-600"><?php echo htmlspecialchars($sale['store_name']); ?></span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                            <?php echo $sale['quantity']; ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        $<?php echo number_format($sale['unit_price'], 2); ?>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="font-bold text-green-600">$<?php echo number_format($sale['total_price'], 2); ?></span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <button onclick="deleteSale(<?php echo $sale['id']; ?>)" 
                                                class="text-red-500 hover:text-red-700 transition-colors">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($sales)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No sales found</h3>
                        <p class="text-gray-500">Start by creating your first sale</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Sale Modal -->
    <div id="saleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 w-full max-w-2xl mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Sale</h2>
            
            <form id="saleForm" method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-box mr-2"></i>Product *
                        </label>
                        <select name="product_id" id="productSelect" required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                onchange="updatePriceAndStock()">
                            <option value="">Select Product</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?php echo $product['id']; ?>" 
                                        data-price="<?php echo $product['price']; ?>" 
                                        data-stock="<?php echo $product['qty']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?> (Stock: <?php echo $product['qty']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Customer
                        </label>
                        <select name="customer_id" 
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Customer (Optional)</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-store mr-2"></i>Store *
                        </label>
                        <select name="store_id" required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Select Store</option>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?php echo $store['id']; ?>"><?php echo htmlspecialchars($store['store_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-cubes mr-2"></i>Quantity *
                        </label>
                        <input type="number" name="quantity" id="quantity" min="1" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                               onchange="calculateTotal()">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-dollar-sign mr-2"></i>Unit Price *
                        </label>
                        <input type="number" name="unit_price" id="unitPrice" step="0.01" min="0" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                               onchange="calculateTotal()">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calculator mr-2"></i>Total Price
                        </label>
                        <div class="w-full px-4 py-3 bg-gray-100 rounded-lg">
                            <span id="totalPrice" class="text-xl font-bold text-green-600">$0.00</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 cute-button text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-save mr-2"></i>Create Sale
                    </button>
                    <button type="button" onclick="hideModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg transition-colors">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showAddModal() {
            document.getElementById('saleModal').classList.remove('hidden');
        }
        
        function hideModal() {
            document.getElementById('saleModal').classList.add('hidden');
            document.getElementById('saleForm').reset();
            document.getElementById('totalPrice').textContent = '$0.00';
        }
        
        function updatePriceAndStock() {
            const select = document.getElementById('productSelect');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption.value) {
                const price = selectedOption.dataset.price;
                const stock = selectedOption.dataset.stock;
                
                document.getElementById('unitPrice').value = price;
                document.getElementById('quantity').max = stock;
                document.getElementById('quantity').placeholder = `Max: ${stock}`;
                
                calculateTotal();
            } else {
                document.getElementById('unitPrice').value = '';
                document.getElementById('quantity').value = '';
                document.getElementById('totalPrice').textContent = '$0.00';
            }
        }
        
        function calculateTotal() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitPrice = parseFloat(document.getElementById('unitPrice').value) || 0;
            const total = quantity * unitPrice;
            
            document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
        }
        
        function deleteSale(id) {
            if (confirm('Are you sure you want to delete this sale? Stock will be restored.')) {
                window.location.href = 'sales.php?delete=' + id;
            }
        }
    </script>
</body>
</html>