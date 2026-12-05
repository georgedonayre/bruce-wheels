<?php
?>
<section class="home-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h3 mb-1">Featured vehicles</h2>
                <p class="text-dim mb-0">newsest units (need better subtitle here)</p>
            </div>
            <a href="<?= e(url('catalog.php?status=available')) ?>" class="text-bat text-decoration-none">
                View all <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <?php if (empty($featured)): ?>
            <div class="card p-4 text-center text-dim">
                No available vehicles at the moment. Check back soon.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($featured as $vehicle): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include dirname(__DIR__) . '/vehicle-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
