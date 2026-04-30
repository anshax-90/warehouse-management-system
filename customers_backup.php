<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($name) {
        try {
            $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $address]);
            $message = "Customer added successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error adding customer: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Customer name is required.";
        $message_type = "error";
    }
}

// Edit Customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($id && $name) {
        try {
            $stmt = $pdo->prepare("UPDATE customers SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $address, $id]);
            $message = "Customer updated successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error updating customer: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Customer name is required.";
        $message_type = "error";
    }
}

// Delete Customer
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Check if customer has sales before deleting
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM sales WHERE customer_id = ?");
        $stmt->execute([$id]);
        $sales_count = $stmt->fetchColumn();
        
        if ($sales_count > 0) {
            $message = "Cannot delete customer - they have $sales_count sales records.";
            $message_type = "error";
        } else {
            $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Customer deleted successfully!";
            $message_type = "success";
        }
    } catch (PDOException $e) {
        $message = "Error deleting customer: " . $e->getMessage();
        $message_type = "error";
    }
    header("Location: customers.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch customers with search
$search = trim($_GET['search'] ?? '');

$query = "SELECT * FROM customers WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$customers = $stmt->fetchAll();

// Get customer for editing
$edit_customer = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_customer = $stmt->fetch();
}

// Get customer statistics
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$customers_with_sales = $pdo->query("SELECT COUNT(DISTINCT customer_id) FROM sales WHERE customer_id IS NOT NULL")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Warehouse Management</title>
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
        
        /* Layout fixes */
        body {
            position: relative;
            min-height: 100vh;
        }
        
        .main-content {
            padding-top: 80px; /* Space for fixed header */
            min-height: calc(100vh - 80px);
        }
        
        /* Ensure sidebar stays in place */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 40;
        }
        
        /* Fixed header positioning */
        .fixed-header {
            position: fixed;
            top: 0;
            right: 0;
            left: 256px; /* Sidebar width */
            z-index: 30;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }
        
        /* Main content area */
        .content-area {
            margin-left: 256px; /* Sidebar width */
            padding-top: 80px; /* Header height */
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen">
    
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="content-area">
        <!-- Top Header -->
        <?php include 'includes/new_header.php'; ?>
        
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-users mr-4 text-purple-600"></i>
                            Customers Management
                        </h1>
                        <p class="text-gray-600 mt-2">Manage your customer relationships</p>
                    </div>
                    <button onclick="showAddModal()" class="cute-button text-white px-6 py-3 rounded-full flex items-center">
                        <i class="fas fa-user-plus mr-2"></i>
                        Add Customer
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Customers</p>
                            <p class="text-3xl font-bold text-purple-600"><?php echo $total_customers; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-white"></i>
                        </div>
                    </div>
                </div>
                
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Active Customers</p>
                            <p class="text-3xl font-bold text-green-600"><?php echo $customers_with_sales; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                </div>
                
                <div class="cute-card rounded-2xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">New This Month</p>
                            <p class="text-3xl font-bold text-orange-600">
                                <?php 
                                try {
                                    $new_this_month = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE MONTH(created_at) = MONTH(CURRENT_DATE) AND YEAR(created_at) = YEAR(CURRENT_DATE)");
                                    $new_this_month->execute();
                                    echo $new_this_month->fetchColumn();
                                } catch (PDOException $e) {
                                    echo '0'; // Fallback if created_at column doesn't exist
                                }
                                ?>
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-plus text-white"></i>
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

            <!-- Search -->
            <div class="cute-card rounded-2xl p-6 mb-8">
                <div class="flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-2"></i>Search Customers
                        </label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search by name, email, or phone..."
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Customers Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($customers as $customer): ?>
                    <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editCustomer(<?php echo $customer['id']; ?>)" 
                                        class="text-blue-500 hover:text-blue-700 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteCustomer(<?php echo $customer['id']; ?>)" 
                                        class="text-red-500 hover:text-red-700 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <h3 class="font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($customer['name']); ?></h3>
                        
                        <div class="space-y-2 text-sm">
                            <?php if ($customer['email']): ?>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-envelope mr-2 text-purple-500"></i>
                                    <?php echo htmlspecialchars($customer['email']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($customer['phone']): ?>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-phone mr-2 text-purple-500"></i>
                                    <?php echo htmlspecialchars($customer['phone']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($customer['address']): ?>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                                    <?php echo htmlspecialchars($customer['address']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">
                                    <?php 
                                    $customer_sales = $pdo->prepare("SELECT COUNT(*) FROM sales WHERE customer_id = ?");
                                    $customer_sales->execute([$customer['id']]);
                                    $sales_count = $customer_sales->fetchColumn();
                                    echo $sales_count . ' sales'
                                    ?>
                                </span>
                                <button onclick="viewCustomerSales(<?php echo $customer['id']; ?>)" 
                                        class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                    View Sales
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($customers)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No customers found</h3>
                    <p class="text-gray-500">Get started by adding your first customer</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
            <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6">Add New Customer</h2>
            
            <form id="customerForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="customerId">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Customer Name *
                    </label>
                    <input type="text" name="name" id="customerName" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input type="email" name="email" id="customerEmail"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone mr-2"></i>Phone
                    </label>
                    <input type="tel" name="phone" id="customerPhone"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt mr-2"></i>Address
                    </label>
                    <textarea name="address" id="customerAddress" rows="3"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 cute-button text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-save mr-2"></i>Save Customer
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
            document.getElementById('modalTitle').textContent = 'Add New Customer';
            document.getElementById('formAction').value = 'add';
            document.getElementById('customerForm').reset();
            document.getElementById('customerModal').classList.remove('hidden');
        }
        
        function editCustomer(id) {
            window.location.href = 'customers.php?edit=' + id;
        }
        
        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer?')) {
                window.location.href = 'customers.php?delete=' + id;
            }
        }
        
        function viewCustomerSales(id) {
            window.location.href = 'sales.php?customer=' + id;
        }
        
        function hideModal() {
            document.getElementById('customerModal').classList.add('hidden');
        }
        
        // Pre-fill edit form if editing
        <?php if ($edit_customer): ?>
        document.getElementById('modalTitle').textContent = 'Edit Customer';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('customerId').value = '<?php echo $edit_customer['id']; ?>';
        document.getElementById('customerName').value = '<?php echo htmlspecialchars($edit_customer['name']); ?>';
        document.getElementById('customerEmail').value = '<?php echo htmlspecialchars($edit_customer['email'] ?? ''); ?>';
        document.getElementById('customerPhone').value = '<?php echo htmlspecialchars($edit_customer['phone'] ?? ''); ?>';
        document.getElementById('customerAddress').value = '<?php echo htmlspecialchars($edit_customer['address'] ?? ''); ?>';
        document.getElementById('customerModal').classList.remove('hidden');
        <?php endif; ?>
    </script>
</body>
</html>