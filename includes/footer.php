<?php $extraJs = $extraJs ?? []; ?>
    </main>

    <footer class="border-top mt-5 py-4" style="border-color: var(--bat-border) !important;">
        <div class="container text-center text-dim small">
            &copy; <?= date('Y') ?> Bruce Wheels &middot; Baguio City
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('assets/js/main.js')) ?>"></script>
    <?php foreach ($extraJs as $js): ?>
        <script src="<?= e(url($js)) ?>"></script>
    <?php endforeach; ?>
</body>

</html>
