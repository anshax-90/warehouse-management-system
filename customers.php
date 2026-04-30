<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Customers';
$page_description = 'Manage your customer database';
$page_icon = 'users';
$show_add_button = true;
$add_button_action = 'showAddModal()';
$add_button_icon = 'plus';
$add_button_text = 'Add Customer';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($name && $email) {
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
        $message = "Please fill all required fields correctly.";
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
    
    if ($id && $name && $email) {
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
        $message = "Please fill all required fields correctly.";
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
            $message = "Cannot delete customer - has $sales_count sales records.";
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
    header("Location: customers_fixed.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch customers
$search = trim($_GET['search'] ?? '');
$query = "SELECT * FROM customers";
$params = [];

if ($search) {
    $query .= " WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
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

<!-- Search Bar -->
<div class="cute-card rounded-2xl p-6 mb-8">
    <form method="GET" class="flex gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search customers by name, email, or phone..."
                       class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg">
            <i class="fas fa-search mr-2"></i>Search
        </button>
    </form>
</div>

<!-- Customers Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($customers as $customer): ?>
        <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white"></i>
                </div>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                    Customer
                </span>
            </div>
            
            <h3 class="font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($customer['name']); ?></h3>
            <p class="text-sm text-gray-600 mb-1">
                <i class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars($customer['email']); ?>
            </p>
            <?php if ($customer['phone']): ?>
                <p class="text-sm text-gray-600 mb-1">
                    <i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($customer['phone']); ?>
                </p>
            <?php endif; ?>
            <?php if ($customer['address']): ?>
                <p class="text-sm text-gray-600 mb-4">
                    <i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($customer['address']); ?>
                </p>
            <?php endif; ?>
            
            <div class="flex space-x-2">
                <button onclick="editCustomer(<?php echo $customer['id']; ?>)" 
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>
                <button onclick="deleteCustomer(<?php echo $customer['id']; ?>)" 
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-trash mr-1"></i>Delete
                </button>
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

<!-- Add/Edit Modal -->
<div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6">Add New Customer</h2>
        
        <form id="customerForm" method="POST">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="customerId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Name *
                </label>
                <input type="text" name="name" id="customerName" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2"></i>Email *
                </label>
                <input type="email" name="email" id="customerEmail" required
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
    window.location.href = 'customers_fixed.php?edit=' + id;
}

function deleteCustomer(id) {
    if (confirm('Are you sure you want to delete this customer?')) {
        window.location.href = 'customers_fixed.php?delete=' + id;
    }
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
document.getElementById('customerEmail').value = '<?php echo htmlspecialchars($edit_customer['email']); ?>';
document.getElementById('customerPhone').value = '<?php echo htmlspecialchars($edit_customer['phone'] ?? ''); ?>';
document.getElementById('customerAddress').value = '<?php echo htmlspecialchars($edit_customer['address'] ?? ''); ?>';
document.getElementById('customerModal').classList.remove('hidden');
<?php endif; ?>
</script>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
