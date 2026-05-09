<?php
// public/index.php
require_once '../config/db.php';
require_once '../core/security.php';
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Secure Login - Inventory Pro</title>
    <!-- use tailwind for styling and bootstrap icons for icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .bg-text {
            user-select: none;
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>

<body class="bg-slate-900 flex items-center justify-center min-h-screen p-4 overflow-hidden relative">

    <!-- Decorative Background Text -->
    <div class="bg-text absolute inset-0 flex items-center justify-center overflow-hidden">
        <h1 class="text-[20vw] font-black text-white/[0.03] leading-none uppercase tracking-tighter">
            Inventory
        </h1>
    </div>

    <!-- Floating Background Elements -->
    <div class="absolute top-[-10%] left-[-10%] w-72 h-72 bg-blue-600/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl"></div>

    <!-- Main Content Container -->
    <div class="max-w-md w-full relative z-10">
        <!-- Brand Header above card -->
        <div class="flex items-center justify-center gap-3 mb-8">
            <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-500/20">
                <i class="bi bi-box-seam text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">INVENTORY<span class="text-blue-500">PRO</span>
            </h1>
        </div>

        <!-- Login Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
            <div class="p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800">Welcome Back</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium">Securely access your dashboard.</p>
                </div>

                <form action="../modules/auth_process.php" method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf(); ?>">
                    <input type="hidden" name="login" value="1">

                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Username</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i
                                    class="bi bi-person text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <input type="text" name="username"
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all font-medium text-slate-700"
                                placeholder="Enter your username" required>
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i
                                    class="bi bi-lock text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <input type="password" name="password"
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all font-medium text-slate-700"
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-2xl shadow-xl shadow-blue-500/30 active:scale-[0.98] transition-all flex justify-center items-center gap-3">
                        AUTHENTICATE <i class="bi bi-shield-lock-fill"></i>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-slate-50/50 border-t border-slate-100 p-5 flex items-center justify-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">End-to-End Encrypted Node</p>
            </div>
        </div>

        <!-- System Status Info -->
        <p class="text-center mt-8 text-slate-500 text-xs font-medium">
            System v3.0.1 &copy; <?php echo date('Y'); ?> Management Console
        </p>
    </div>

    <!-- Reuse the toast notification -->
    <?php include 'toast.php'; ?>
</body>

</html>