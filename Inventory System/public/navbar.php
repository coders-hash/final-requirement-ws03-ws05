<?php
// public/navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
$csrf = generate_csrf();
?>
<!-- Inject Tailwind CSS (via CDN for development) -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Keep Bootstrap Icons for consistent styling -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50 mb-8 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo & Brand -->
            <div class="flex items-center">
                <a href="dashboard.php"
                    class="flex items-center gap-2 text-xl font-bold text-white hover:text-blue-400 transition-colors">
                    <i class="bi bi-box-seam text-blue-500"></i> Inventory Pro
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-2">
                    <a href="dashboard.php"
                        class="px-3 py-2 rounded-md text-sm font-semibold <?php echo ($current_page == 'dashboard.php') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                        <i class="bi bi-grid-1x2-fill mr-1"></i> Inventory
                    </a>

                    <?php if (in_array($_SESSION['role'], ['admin', 'super_admin'])): ?>
                        <a href="manage_users.php"
                            class="px-3 py-2 rounded-md text-sm font-semibold <?php echo ($current_page == 'manage_users.php') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                            <i class="bi bi-people-fill mr-1"></i> Users
                        </a>
                        <a href="action_logs.php"
                            class="px-3 py-2 rounded-md text-sm font-semibold <?php echo ($current_page == 'action_logs.php') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                            <i class="bi bi-journal-text mr-1"></i> Logs
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Desktop Profile & Logout -->
            <div class="hidden md:flex items-center border-l border-slate-700 pl-6 ml-2">
                <div class="flex items-center gap-3">
                    <div
                        class="bg-slate-800 rounded-full h-9 w-9 flex items-center justify-center border border-slate-700 shadow-inner">
                        <i class="bi bi-person-fill text-slate-300 text-lg"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-white uppercase tracking-wider">
                            <?php echo esc(str_replace('_', ' ', $_SESSION['role'])); ?>
                        </span>
                        <span class="text-[10px] text-slate-400">Active Session</span>
                    </div>
                </div>

                <form action="../modules/auth_process.php" method="POST" class="ml-6 m-0">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <button type="submit" name="logout"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition-colors flex items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex md:hidden">
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-800 focus:ring-white">
                    <span class="sr-only">Open main menu</span>
                    <i class="bi bi-list text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu (Hidden by default) -->
    <div class="md:hidden hidden bg-slate-900 border-t border-slate-800 shadow-xl absolute w-full" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="dashboard.php"
                class="block px-3 py-2 rounded-md text-base font-semibold <?php echo ($current_page == 'dashboard.php') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'; ?>">
                <i class="bi bi-grid-1x2-fill mr-2"></i> Inventory
            </a>
            <?php if (in_array($_SESSION['role'], ['admin', 'super_admin'])): ?>
                <a href="manage_users.php"
                    class="block px-3 py-2 rounded-md text-base font-semibold <?php echo ($current_page == 'manage_users.php') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'; ?>">
                    <i class="bi bi-people-fill mr-2"></i> Users
                </a>
                <a href="action_logs.php"
                    class="block px-3 py-2 rounded-md text-base font-semibold <?php echo ($current_page == 'action_logs.php') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'; ?>">
                    <i class="bi bi-journal-text mr-2"></i> Logs
                </a>
            <?php endif; ?>
        </div>
        <div class="pt-4 pb-4 border-t border-slate-700 bg-slate-800/50">
            <div class="flex items-center px-5 gap-3">
                <div
                    class="bg-slate-800 rounded-full h-10 w-10 flex items-center justify-center border border-slate-600">
                    <i class="bi bi-person-fill text-slate-300 text-xl"></i>
                </div>
                <div>
                    <div class="text-sm font-bold text-white uppercase tracking-wider">
                        <?php echo esc(str_replace('_', ' ', $_SESSION['role'])); ?></div>
                    <div class="text-xs text-slate-400">Active Session</div>
                </div>
            </div>
            <div class="mt-4 px-4">
                <form action="../modules/auth_process.php" method="POST" class="m-0">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <button type="submit" name="logout"
                        class="w-full text-center justify-center bg-red-600 hover:bg-red-700 text-white px-3 py-2.5 rounded-md text-base font-semibold flex items-center gap-2 shadow-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>