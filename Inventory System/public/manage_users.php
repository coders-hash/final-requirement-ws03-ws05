<?php
// public/manage_users.php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/auth.php';
require_role(['admin', 'super_admin']);
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users - Inventory Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-slate-50 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">

        <!-- Page Header -->
        <div class="mb-8 flex items-center gap-4">
            <div class="bg-indigo-600 p-3.5 rounded-xl text-white shadow-lg shadow-indigo-200">
                <i class="bi bi-people-fill text-xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manage Users</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Control system access and assign administrative
                    roles.</p>
            </div>
        </div>

        <!-- Add User Card -->
        <div
            class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8 overflow-hidden transition-all hover:shadow-md">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-4">
                <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                    <i class="bi bi-person-plus text-indigo-600 text-lg"></i> Add New User
                </h3>
            </div>
            <div class="p-6">
                <form action="../modules/user_process.php" method="POST"
                    class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <input type="hidden" name="action" value="add">

                    <div class="md:col-span-3">
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Username</label>
                        <input type="text" name="username"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors bg-slate-50 focus:bg-white text-slate-800 font-medium"
                            placeholder="e.g. jdoe99" required>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Temporary
                            Password</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors bg-slate-50 focus:bg-white text-slate-800 font-medium"
                            placeholder="••••••••" required>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Access
                            Role</label>
                        <select name="role"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors bg-slate-50 focus:bg-white text-slate-800 font-medium appearance-none">
                            <option value="regular">Regular User</option>
                            <?php if ($role === 'super_admin')
                                echo '<option value="admin">Super Admin</option>'; ?>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-lg shadow-sm shadow-indigo-200 transition-all active:scale-95 flex items-center justify-center gap-2">
                            Create Account
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Directory Table -->
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                                User Directory</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                                Assigned Role</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                                Account Status</th>
                            <th
                                class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                                Quick Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        <?php
                        $ures = $conn->query("SELECT * FROM users WHERE role != 'super_admin'");
                        while ($u = $ures->fetch_assoc()):
                            if ($role === 'admin' && $u['role'] === 'admin')
                                continue; // Admins can't manage other Admins
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xs">
                                            <?php echo strtoupper(substr($u['username'], 0, 2)); ?>
                                        </div>
                                        <span class="text-sm font-bold text-slate-800">
                                            <?php echo esc($u['username']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            <i class="bi bi-shield-check"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <i class="bi bi-person"></i> Regular
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php echo $u['is_archived']
                                        ? '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600"><i class="bi bi-lock-fill"></i> Archived</span>'
                                        : '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600"><i class="bi bi-check-circle-fill"></i> Active</span>';
                                    ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div
                                        class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                        <form action="../modules/user_process.php" method="POST" class="m-0">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                                            <input type="hidden" name="action" value="reset_pass">
                                            <input type="hidden" name="user_hash" value="<?php echo $u['user_hash']; ?>">
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-md text-xs font-bold transition-colors"
                                                title="Reset to default123">
                                                <i class="bi bi-key-fill"></i> Reset
                                            </button>
                                        </form>

                                        <?php if (!$u['is_archived']): ?>
                                            <form action="../modules/user_process.php" method="POST" class="m-0">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                                                <input type="hidden" name="action" value="archive">
                                                <input type="hidden" name="user_hash" value="<?php echo $u['user_hash']; ?>">
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 bg-rose-50 hover:bg-rose-100 border border-rose-100 text-rose-600 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">
                                                    <i class="bi bi-archive-fill"></i> Archive
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include 'toast.php'; ?>

</body>

</html>