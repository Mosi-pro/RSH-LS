<?php
if (!defined('RSH_APP')) {
    http_response_code(403);
    exit('Direktzugriff nicht erlaubt.');
}
$user       = current_user();
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$isTerminal  = isset($_GET['terminal']) || strpos($currentPath, '/terminal/') !== false;
?>
<?php if ($user && !$isTerminal): ?>
        </main>
    </div>
</div>
<nav class="bottom-nav">
    <a href="<?= url('public/dashboard.php') ?>" class="bn-item<?= nav_active('dashboard.php', $currentPath) ? ' active' : '' ?>"><?= icon('home') ?><span>Home</span></a>
    <button type="button" class="bn-item" data-nav-open><?= icon('hamburger') ?><span>Menü</span></button>
</nav>
<?php else: ?>
    </main>
<?php endif; ?>
<script src="<?= url('assets/js/app.js') ?>"></script>
<?php if ($user): ?><script src="<?= url('assets/js/camera-scan.js') ?>"></script><?php endif; ?>
</body>
</html>
