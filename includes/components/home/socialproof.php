<?php
?>
<section class="trust-bar">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="trust-number"><?= (int) $stats['available'] ?></div>
                <div class="text-dim small text-uppercase">Units ready for release</div>
            </div>
            <div class="col-md-4">
                <div class="trust-number"><?= (int) $stats['sold'] ?></div>
                <div class="text-dim small text-uppercase">Vehicles delivered</div>
            </div>
            <div class="col-md-4">
                <div class="trust-number"><?= (int) $stats['makes'] ?></div>
                <div class="text-dim small text-uppercase">Trusted brands carried</div>
            </div>
        </div>
    </div>
</section>
