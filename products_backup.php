<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Products';
$page_description = 'Manage your warehouse inventory';
$page_icon = 'box-open';
$show_add_button = true;
$add_button_action = 'showAddModal()';
$add_button_icon = 'plus';
$add_button_text = 'Add Product';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $qty = intval($_POST['qty'] ?? 0);
    $category = trim($_POST['category'] ?? 'General');
    
    if ($name && $price >= 0 && $qty >= 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, sku, price, qty, category) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $sku, $price, $qty, $category]);
            $message = "Product added successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error adding product: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill all required fields correctly.";
        $message_type = "error";
    }
}

// Edit Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $qty = intval($_POST['qty'] ?? 0);
    $category = trim($_POST['category'] ?? 'General');
    
    if ($id && $name && $price >= 0 && $qty >= 0) {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, sku = ?, price = ?, qty = ?, category = ? WHERE id = ?");
            $stmt->execute([$name, $sku, $price, $qty, $category, $id]);
            $message = "Product updated successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error updating product: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill all required fields correctly.";
        $message_type = "error";
    }
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Product deleted successfully!";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Error deleting product: " . $e->getMessage();
        $message_type = "error";
    }
    header("Location: products.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch products with search/filter
$search = trim($_GET['search'] ?? '');
$category_filter = $_GET['category'] ?? '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_filter) {
    $query .= " AND category = ?";
    $params[] = $category_filter;
}

$query .= " ORDER BY name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Warehouse Management</title>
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
                            <i class="fas fa-box-open mr-4 text-purple-600"></i>
                            Products Management
                        </h1>
                        <p class="text-gray-600 mt-2">Manage your inventory with ease</p>
                    </div>
                    <button onclick="showAddModal()" class="cute-button text-white px-6 py-3 rounded-full flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Add Product
                    </button>
                </div>
            </div>

            <!-- Message Alert -->
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                    <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Search and Filter -->
            <div class="cute-card rounded-2xl p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-2"></i>Search Products
                        </label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search by name or SKU..."
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-filter mr-2"></i>Category
                        </label>
                        <select name="category" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category_filter === $cat ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg w-full">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($products as $product): ?>
                    <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-medium">
                                <?php echo htmlspecialchars($product['category']); ?>
                            </span>
                        </div>
                        
                        <h3 class="font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-sm text-gray-600 mb-1">SKU: <?php echo htmlspecialchars($product['sku'] ?: 'N/A'); ?></p>
                        
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-2xl font-bold text-purple-600">$<?php echo number_format($product['price'], 2); ?></span>
                            <span class="px-3 py-1 <?php echo $product['qty'] <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?> rounded-full text-sm font-medium">
                                <?php echo $product['qty']; ?> in stock
                            </span>
                        </div>
                        
                        <div class="flex space-x-2">
                            <button onclick="editProduct(<?php echo $product['id']; ?>)" 
                                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition-colors">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                            <button onclick="deleteProduct(<?php echo $product['id']; ?>)" 
                                    class="flex-1 bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No products found</h3>
                    <p class="text-gray-500">Get started by adding your first product</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
            <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6">Add New Product</h2>
            
            <form id="productForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="productId">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2"></i>Product Name *
                    </label>
                    <input type="text" name="name" id="productName" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-barcode mr-2"></i>SKU
                    </label>
                    <input type="text" name="sku" id="productSku"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-dollar-sign mr-2"></i>Price *
                        </label>
                        <input type="number" name="price" id="productPrice" step="0.01" min="0" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-cubes mr-2"></i>Quantity *
                        </label>
                        <input type="number" name="qty" id="productQty" min="0" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-folder mr-2"></i>Category
                    </label>
                    <select name="category" id="productCategory"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="General">General</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Food">Food</option>
                        <option value="Books">Books</option>
                        <option value="Toys">Toys</option>
                        <option value="Furniture">Furniture</option>
                    </select>
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 cute-button text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-save mr-2"></i>Save Product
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
            document.getElementById('modalTitle').textContent = 'Add New Product';
            document.getElementById('formAction').value = 'add';
            document.getElementById('productForm').reset();
            document.getElementById('productModal').classList.remove('hidden');
        }
        
        function editProduct(id) {
            // Fetch product data (in real app, use AJAX)
            window.location.href = 'products.php?edit=' + id;
        }
        
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                window.location.href = 'products.php?delete=' + id;
            }
        }
        
        function hideModal() {
            document.getElementById('productModal').classList.add('hidden');
        }
        
        // Pre-fill edit form if editing
        <?php if ($edit_product): ?>
        document.getElementById('modalTitle').textContent = 'Edit Product';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('productId').value = '<?php echo $edit_product['id']; ?>';
        document.getElementById('productName').value = '<?php echo htmlspecialchars($edit_product['name']); ?>';
        document.getElementById('productSku').value = '<?php echo htmlspecialchars($edit_product['sku'] ?? ''); ?>';
        document.getElementById('productPrice').value = '<?php echo $edit_product['price']; ?>';
        document.getElementById('productQty').value = '<?php echo $edit_product['qty']; ?>';
        document.getElementById('productCategory').value = '<?php echo htmlspecialchars($edit_product['category']); ?>';
        document.getElementById('productModal').classList.remove('hidden');
        <?php endif; ?>
    </script>
</body>
</html>

