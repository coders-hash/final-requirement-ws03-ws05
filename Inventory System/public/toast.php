<!-- public/toast.php -->
<div id="toast-container" class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-2 transition-all duration-300">
    <?php if (isset($_SESSION['toast'])):
        // Convert Bootstrap color classes to Tailwind colors
        $type = $_SESSION['toast']['type'];
        $bg_color = 'bg-slate-800'; // Default dark
        $icon = 'bi-info-circle';

        if ($type === 'success') {
            $bg_color = 'bg-emerald-600';
            $icon = 'bi-check-circle';
        }
        if ($type === 'danger') {
            $bg_color = 'bg-red-600';
            $icon = 'bi-exclamation-triangle';
        }
        if ($type === 'warning') {
            $bg_color = 'bg-amber-500';
            $icon = 'bi-exclamation-circle';
        }
        ?>
        <div
            class="toast-message <?php echo $bg_color; ?> text-white px-4 py-3 rounded-lg shadow-xl flex items-center gap-3 transform translate-y-0 opacity-100 transition-all duration-500 border border-white/10 min-w-[250px]">
            <i class="bi <?php echo $icon; ?> text-lg"></i>
            <div class="text-sm font-semibold tracking-wide">
                <?php echo $_SESSION['toast']['msg']; ?>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-auto text-white/70 hover:text-white transition-colors">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <?php unset($_SESSION['toast']); endif; ?>
</div>

<script>
    // Smoothly animate the toast away after 3.5 seconds
    setTimeout(() => {
        let toasts = document.querySelectorAll('.toast-message');
        toasts.forEach(t => {
            t.classList.remove('translate-y-0', 'opacity-100');
            t.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => t.remove(), 500); // Remove from DOM after fade out
        });
    }, 3500);
</script>
```</CONTEXT>