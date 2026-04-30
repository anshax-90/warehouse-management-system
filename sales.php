<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Sales';
$page_description = 'Manage sales transactions';
$page_icon = 'shopping-cart';
$show_add_button = true;
$add_button_action = 'showAddModal()';
$add_button_icon = 'plus';
$add_button_text = 'New Sale';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Sale
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    
    if ($product_id && $quantity > 0) {
        try {
            // Get product price
            $stmt = $pdo->prepare("SELECT price, name FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if ($product) {
                $total_price = $product['price'] * $quantity;
                
                // Insert sale
                $stmt = $pdo->prepare("INSERT INTO sales (product_id, customer_id, quantity, total_price, sale_date) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$product_id, $customer_id, $quantity, $total_price]);
                
                // Update product quantity
                $stmt = $pdo->prepare("UPDATE products SET qty = qty - ? WHERE id = ?");
                $stmt->execute([$quantity, $product_id]);
                
                $message = "Sale recorded successfully!";
                $message_type = "success";
            } else {
                $message = "Product not found.";
                $message_type = "error";
            }
        } catch (PDOException $e) {
            $message = "Error recording sale: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please select a product and quantity.";
        $message_type = "error";
    }
}

// Delete Sale
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get sale details to restore product quantity
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        $sale = $stmt->fetch();
        
        if ($sale) {
            // Restore product quantity
            $stmt = $pdo->prepare("UPDATE products SET qty = qty + ? WHERE id = ?");
            $stmt->execute([$sale['quantity'], $sale['product_id']]);
        }
        
        // Delete sale
        $stmt = $pdo->prepare("DELETE FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        
        $message = "Sale deleted successfully!";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Error deleting sale: " . $e->getMessage();
        $message_type = "error";
    }
    header("Location: sales_fixed.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch data
$products = $pdo->query("SELECT id, name, price, qty FROM products ORDER BY name")->fetchAll();
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name")->fetchAll();

// Fetch sales
$search = trim($_GET['search'] ?? '');
$query = "
    SELECT s.*, p.name as product_name, c.name as customer_name 
    FROM sales s 
    JOIN products p ON s.product_id = p.id 
    LEFT JOIN customers c ON s.customer_id = c.id
";
$params = [];

if ($search) {
    $query .= " WHERE p.name LIKE ? OR c.name LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY s.sale_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$sales = $stmt->fetchAll();

// Start content capture
ob_start();
?>

<!-- Message Alert -->
<?php if ($message): ?>
    <div class="mb-6 p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
        <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Add Sale Form -->
<div class="cute-card rounded-2xl p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Create New Sale</h3>
    
    <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="hidden" name="action" value="add">
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-box mr-2"></i>Product *
            </label>
            <select name="product_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500">
                <option value="">Select Product</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?php echo $product['id']; ?>">
                        <?php echo htmlspecialchars($product['name']); ?> - $<?php echo number_format($product['price'], 2); ?> (<?php echo $product['qty']; ?> in stock)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user mr-2"></i>Customer
            </label>
            <select name="customer_id" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500">
                <option value="">Walk-in Customer</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?php echo $customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-cubes mr-2"></i>Quantity *
            </label>
            <input type="number" name="quantity" min="1" required
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500">
        </div>
        
        <div class="flex items-end">
            <button type="submit" class="w-full cute-button text-white px-6 py-3 rounded-lg">
                <i class="fas fa-shopping-cart mr-2"></i>Record Sale
            </button>
        </div>
    </form>
</div>

<!-- Search Bar -->
<div class="cute-card rounded-2xl p-6 mb-8">
    <form method="GET" class="flex gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search sales by product or customer name..."
                       class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg">
            <i class="fas fa-search mr-2"></i>Search
        </button>
    </form>
</div>

<!-- Sales Table -->
<div class="cute-card rounded-2xl p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Sales History</h3>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 px-4">Date</th>
                    <th class="text-left py-3 px-4">Product</th>
                    <th class="text-left py-3 px-4">Customer</th>
                    <th class="text-left py-3 px-4">Quantity</th>
                    <th class="text-left py-3 px-4">Total</th>
                    <th class="text-left py-3 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4"><?php echo date('M j, Y H:i', strtotime($sale['sale_date'])); ?></td>
                        <td class="py-3 px-4"><?php echo htmlspecialchars($sale['product_name']); ?></td>
                        <td class="py-3 px-4"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in'); ?></td>
                        <td class="py-3 px-4"><?php echo $sale['quantity']; ?></td>
                        <td class="py-3 px-4 font-bold text-green-600">$<?php echo number_format($sale['total_price'], 2); ?></td>
                        <td class="py-3 px-4">
                            <button onclick="deleteSale(<?php echo $sale['id']; ?>)" 
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (empty($sales)): ?>
        <div class="text-center py-8">
            <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-600">No sales recorded yet</p>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteSale(id) {
    if (confirm('Are you sure you want to delete this sale? Product quantity will be restored.')) {
        window.location.href = 'sales_fixed.php?delete=' + id;
    }
}
</script>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
