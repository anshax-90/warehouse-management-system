<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Stores';
$page_description = 'Manage warehouse locations';
$page_icon = 'store';
$show_add_button = true;
$add_button_action = 'showAddModal()';
$add_button_icon = 'plus';
$add_button_text = 'Add Store';

// Handle POST requests for Add/Edit/Delete
$message = '';
$message_type = '';

// Add Store
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $manager = trim($_POST['manager'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if ($name && $location) {
        try {
            $stmt = $pdo->prepare("INSERT INTO stores (name, location, manager, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $location, $manager, $phone]);
            $message = "Store added successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error adding store: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill all required fields correctly.";
        $message_type = "error";
    }
}

// Edit Store
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $manager = trim($_POST['manager'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if ($id && $name && $location) {
        try {
            $stmt = $pdo->prepare("UPDATE stores SET name = ?, location = ?, manager = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $location, $manager, $phone, $id]);
            $message = "Store updated successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error updating store: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill all required fields correctly.";
        $message_type = "error";
    }
}

// Delete Store
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM stores WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Store deleted successfully!";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Error deleting store: " . $e->getMessage();
        $message_type = "error";
    }
    header("Location: stores_fixed.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit();
}

// Get message from URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

// Fetch stores
$search = trim($_GET['search'] ?? '');
$query = "SELECT * FROM stores";
$params = [];

if ($search) {
    $query .= " WHERE name LIKE ? OR location LIKE ? OR manager LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$stores = $stmt->fetchAll();

// Get store for editing
$edit_store = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM stores WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_store = $stmt->fetch();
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
                       placeholder="Search stores by name, location, or manager..."
                       class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        <button type="submit" class="cute-button text-white px-6 py-3 rounded-lg">
            <i class="fas fa-search mr-2"></i>Search
        </button>
    </form>
</div>

<!-- Stores Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($stores as $store): ?>
        <div class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-store text-white"></i>
                </div>
                <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">
                    Store
                </span>
            </div>
            
            <h3 class="font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($store['name']); ?></h3>
            <p class="text-sm text-gray-600 mb-1">
                <i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($store['location']); ?>
            </p>
            <?php if ($store['manager']): ?>
                <p class="text-sm text-gray-600 mb-1">
                    <i class="fas fa-user mr-2"></i>Manager: <?php echo htmlspecialchars($store['manager']); ?>
                </p>
            <?php endif; ?>
            <?php if ($store['phone']): ?>
                <p class="text-sm text-gray-600 mb-4">
                    <i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($store['phone']); ?>
                </p>
            <?php endif; ?>
            
            <div class="flex space-x-2">
                <button onclick="editStore(<?php echo $store['id']; ?>)" 
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>
                <button onclick="deleteStore(<?php echo $store['id']; ?>)" 
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-trash mr-1"></i>Delete
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($stores)): ?>
    <div class="text-center py-12">
        <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No stores found</h3>
        <p class="text-gray-500">Get started by adding your first store</p>
    </div>
<?php endif; ?>

<!-- Add/Edit Modal -->
<div id="storeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6">Add New Store</h2>
        
        <form id="storeForm" method="POST">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="storeId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-store mr-2"></i>Store Name *
                </label>
                <input type="text" name="name" id="storeName" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-2"></i>Location *
                </label>
                <input type="text" name="location" id="storeLocation" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Manager
                </label>
                <input type="text" name="manager" id="storeManager"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-phone mr-2"></i>Phone
                </label>
                <input type="tel" name="phone" id="storePhone"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 cute-button text-white px-6 py-3 rounded-lg">
                    <i class="fas fa-save mr-2"></i>Save Store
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
    document.getElementById('modalTitle').textContent = 'Add New Store';
    document.getElementById('formAction').value = 'add';
    document.getElementById('storeForm').reset();
    document.getElementById('storeModal').classList.remove('hidden');
}

function editStore(id) {
    window.location.href = 'stores_fixed.php?edit=' + id;
}

function deleteStore(id) {
    if (confirm('Are you sure you want to delete this store?')) {
        window.location.href = 'stores_fixed.php?delete=' + id;
    }
}

function hideModal() {
    document.getElementById('storeModal').classList.add('hidden');
}

// Pre-fill edit form if editing
<?php if ($edit_store): ?>
document.getElementById('modalTitle').textContent = 'Edit Store';
document.getElementById('formAction').value = 'edit';
document.getElementById('storeId').value = '<?php echo $edit_store['id']; ?>';
document.getElementById('storeName').value = '<?php echo htmlspecialchars($edit_store['name']); ?>';
document.getElementById('storeLocation').value = '<?php echo htmlspecialchars($edit_store['location']); ?>';
document.getElementById('storeManager').value = '<?php echo htmlspecialchars($edit_store['manager'] ?? ''); ?>';
document.getElementById('storePhone').value = '<?php echo htmlspecialchars($edit_store['phone'] ?? ''); ?>';
document.getElementById('storeModal').classList.remove('hidden');
<?php endif; ?>
</script>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
