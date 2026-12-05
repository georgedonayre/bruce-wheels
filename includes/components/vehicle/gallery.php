<?php
// keep only photos whose image file actually exists in assets/img/vehicles/
$images = [];
foreach ($photos as $photo) {
    if (photo_exists($photo['file_path'])) {
        $images[] = $photo;
    }
}

$alt = $vehicle['make'] . ' ' . $vehicle['model'];
?>
<?php if (empty($images)): ?>
    <div class="gallery-placeholder">
        <i class="bi bi-car-front-fill"></i>
        <span class="small">No photos yet</span>
    </div>
<?php else: ?>
    <div id="vehicleGallery" class="carousel slide">
        <div class="carousel-inner">
            <?php foreach ($images as $i => $photo): ?>
                <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                    <img src="<?= e(url($photo['file_path'])) ?>" class="gallery-main" alt="<?= e($alt) ?>, photo <?= $i + 1 ?>">
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($images) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#vehicleGallery" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous photo</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#vehicleGallery" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next photo</span>
            </button>
        <?php endif; ?>
    </div>

    <?php if (count($images) > 1): ?>
        <div class="d-flex gap-2 mt-2">
            <?php foreach ($images as $i => $photo): ?>
                <button type="button" class="gallery-thumb" data-bs-target="#vehicleGallery" data-bs-slide-to="<?= $i ?>"
                    aria-label="Show photo <?= $i + 1 ?>">
                    <img src="<?= e(url($photo['file_path'])) ?>" alt="">
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
