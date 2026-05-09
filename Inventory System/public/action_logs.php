<?php
// public/action_logs.php
require_once '../config/db.php';
require_once '../core/security.php';
require_once '../core/auth.php';
require_role(['admin', 'super_admin']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>System Logs - Inventory Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-slate-50 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">

        <!-- Header Section -->
        <div class="mb-6 flex items-center gap-3">
            <div class="bg-slate-200 p-3 rounded-lg text-slate-700">
                <i class="bi bi-shield-lock-fill text-xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">System Action Logs</h2>
                <p class="text-sm text-slate-500">Monitor all security events and user activities.</p>
            </div>
        </div>

        <!-- Logs Table Card -->
        <div class="bg-white shadow-md rounded-xl border border-slate-200 overflow-hidden">
            <!-- Scrollable Area -->
            <div class="max-h-[600px] overflow-y-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <!-- Sticky Dark Header -->
                    <thead class="bg-slate-800 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Date & Time</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                User</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Action Type</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Details</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">IP
                                Address</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        <?php
                        $log_query = "SELECT action_logs.*, users.username FROM action_logs LEFT JOIN users ON action_logs.user_id = users.id ORDER BY action_logs.created_at DESC LIMIT 500";
                        $log_res = $conn->query($log_query);

                        if ($log_res && $log_res->num_rows > 0):
                            while ($log = $log_res->fetch_assoc()):
                                ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <!-- Date -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-500">
                                        <?php echo date('M d, Y h:i A', strtotime($log['created_at'])); ?>
                                    </td>
                                    <!-- Username -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800">
                                        <?php echo esc($log['username'] ?? 'System/Deleted'); ?>
                                    </td>
                                    <!-- Action Badge -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 shadow-sm">
                                            <?php echo esc($log['action']); ?>
                                        </span>
                                    </td>
                                    <!-- Details -->
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        <?php echo esc($log['details']); ?>
                                    </td>
                                    <!-- IP Address -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <code
                                            class="px-2 py-1 bg-slate-100 text-slate-500 font-mono text-xs rounded border border-slate-200">
                                                    <?php echo esc($log['ip_address']); ?>
                                                </code>
                                    </td>
                                </tr>
                                <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="5"
                                    class="px-6 py-12 text-center text-slate-500 flex flex-col items-center justify-center">
                                    <i class="bi bi-inbox text-4xl mb-2 text-slate-300"></i>
                                    <p>No actions logged yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>