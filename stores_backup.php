<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
include 'includes/header.php';

// Create Store
if (isset($_POST['add_store'])) {
    $name = trim((string)($_POST['store_name'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    if ($name !== '') {
        $stmt = $pdo->prepare('INSERT INTO stores (store_name, location) VALUES (?, ?)');
        $stmt->execute([$name, $location]);
        header('Location: stores.php');
        exit();
    }
}

$stores = $pdo->query("SELECT * FROM stores")->fetchAll();
?>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800">Store Network</h2>
    <p class="text-slate-500 text-sm">Manage physical warehouse and retail locations.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm h-fit">
        <h3 class="font-bold mb-4">Register New Store</h3>
        <form method="POST">
            <input type="text" name="store_name" placeholder="Store Name (e.g. North Hub)" class="w-full p-2 mb-3 border rounded-lg" required>
            <input type="text" name="location" placeholder="City/Address" class="w-full p-2 mb-4 border rounded-lg">
            <button name="add_store" class="w-full bg-slate-800 text-white py-2 rounded-lg hover:bg-indigo-600 transition">Add Location</button>
        </form>
    </div>

    <div class="md:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4 text-left text-xs font-bold text-slate-500 uppercase">Store Name</th>
                    <th class="p-4 text-left text-xs font-bold text-slate-500 uppercase">Location</th>
                    <th class="p-4 text-right text-xs font-bold text-slate-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($stores as $s): ?>
                <tr class="border-b last:border-0 hover:bg-slate-50">
                    <td class="p-4 font-semibold text-indigo-900"><?php echo e($s['store_name']); ?></td>
                    <td class="p-4 text-slate-600"><?php echo e($s['location']); ?></td>
                    <td class="p-4 text-right"><span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Active</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>