<?php
// public/dashboard.php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/auth.php';
require_login();
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-slate-50 min-h-screen">

<?php include 'navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Inventory Management</h2>
            <p class="text-sm text-slate-500">View and manage your current stock levels.</p>
        </div>
        <button onclick="openModal('addItemModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold shadow-sm flex items-center gap-2 transition-colors">
            <i class="bi bi-plus-lg"></i> Add New Item
        </button>
    </div>

    <!-- Search Bar -->
    <div class="mb-6 relative shadow-sm rounded-md">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="bi bi-search text-slate-400"></i>
        </div>
        <input type="text" id="searchInput" class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Search inventory items...">
    </div>

    <!-- Main Table -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Item Name</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="itemTable" class="bg-white divide-y divide-slate-100">
                    <?php
                    $q = ($role === 'regular') ? "SELECT * FROM items WHERE is_archived = 0" : "SELECT * FROM items";
                    $res = $conn->query($q);
                    while ($item = $res->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800">
                            <?php echo esc($item['item_name']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-600">
                            <?php echo $item['quantity']; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <?php if($item['is_archived']): ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-700 border border-red-200">Archived</span>
                            <?php elseif($item['is_approved']): ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">Approved</span>
                            <?php else: ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2 items-center">
                            <?php if (in_array($role, ['admin', 'super_admin'])): ?>
                                <?php if (!$item['is_approved']): ?>
                                    <form action="../modules/item_process.php" method="POST" class="m-0">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>"><input type="hidden" name="action" value="approve"><input type="hidden" name="item_hash" value="<?php echo $item['item_hash']; ?>">
                                        <button class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded text-xs font-bold transition-colors">Approve</button>
                                    </form>
                                <?php endif; ?>
                                
                                <button onclick="openModal('updateModal<?php echo $item['id']; ?>')" class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1.5 rounded text-xs font-bold transition-colors">Update</button>
                                
                                <?php if (!$item['is_archived']): ?>
                                    <form action="../modules/item_process.php" method="POST" class="m-0">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>"><input type="hidden" name="action" value="archive"><input type="hidden" name="item_hash" value="<?php echo $item['item_hash']; ?>">
                                        <button class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded text-xs font-bold transition-colors">Archive</button>
                                    </form>
                                <?php else: ?>
                                    <form action="../modules/item_process.php" method="POST" class="m-0">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>"><input type="hidden" name="action" value="restore"><input type="hidden" name="item_hash" value="<?php echo $item['item_hash']; ?>">
                                        <button class="bg-slate-500 hover:bg-slate-600 text-white px-3 py-1.5 rounded text-xs font-bold transition-colors">Restore</button>
                                    </form>
                                <?php endif; ?>

                                <!-- Update Modal for this specific item -->
                                <div id="updateModal<?php echo $item['id']; ?>" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <div class="fixed inset-0 bg-slate-900 bg-opacity-50 transition-opacity backdrop-blur-sm" onclick="closeModal('updateModal<?php echo $item['id']; ?>')"></div>
                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
                                            <form action="../modules/item_process.php" method="POST">
                                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                    <div class="flex justify-between items-center mb-5 border-b pb-3">
                                                        <h3 class="text-lg leading-6 font-bold text-slate-800">Update Quantity</h3>
                                                        <button type="button" onclick="closeModal('updateModal<?php echo $item['id']; ?>')" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                                                    </div>
                                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="item_hash" value="<?php echo $item['item_hash']; ?>">
                                                    
                                                    <div class="mb-4">
                                                        <label class="block text-sm font-bold text-slate-700 mb-2">New Quantity for <span class="text-blue-600"><?php echo esc($item['item_name']); ?></span></label>
                                                        <input type="number" name="quantity" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo $item['quantity']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="bg-slate-50 px-4 py-3 sm:px-6 flex flex-row-reverse gap-2 border-t border-slate-200">
                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition-colors">Save Changes</button>
                                                    <button type="button" onclick="closeModal('updateModal<?php echo $item['id']; ?>')" class="bg-white hover:bg-slate-100 text-slate-700 font-bold py-2 px-4 border border-slate-300 rounded-lg shadow-sm transition-colors">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div id="addItemModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900 bg-opacity-50 transition-opacity backdrop-blur-sm" onclick="closeModal('addItemModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200">
            <form action="../modules/item_process.php" method="POST">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-5 border-b pb-3">
                        <h3 class="text-lg leading-6 font-bold text-slate-800">Add New Item</h3>
                        <button type="button" onclick="closeModal('addItemModal')" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Item Name</label>
                        <input type="text" name="item_name" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Mechanical Keyboard" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Initial Quantity</label>
                        <input type="number" name="quantity" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0" required>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:px-6 flex flex-row-reverse gap-2 border-t border-slate-200">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition-colors">Add Item</button>
                    <button type="button" onclick="closeModal('addItemModal')" class="bg-white hover:bg-slate-100 text-slate-700 font-bold py-2 px-4 border border-slate-300 rounded-lg shadow-sm transition-colors">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'toast.php'; ?>

<script>
    // Native JavaScript for Modals (Replaces Bootstrap JS)
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    // Live Search Logic
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#itemTable tr');
        rows.forEach(row => {
            let text = row.cells[0].textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
</body>
</html>