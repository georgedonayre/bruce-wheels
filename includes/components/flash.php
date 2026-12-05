<?php $flash = get_flash(); ?>
<!-- toaster hihi -->
<?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e($flash['type']) ?> mb-0" role="alert">
            <?= e($flash['message']) ?>
        </div>
    </div>
<?php endif; ?>