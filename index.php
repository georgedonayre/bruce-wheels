<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Home';
$extraCss  = ['assets/css/home.css', 'assets/css/vehicle-card.css'];

$makes    = get_makes();
$stats    = get_inventory_stats();
$featured = get_featured_vehicles(3);

include __DIR__ . '/includes/header.php';

include __DIR__ . '/includes/components/home/hero.php';
include __DIR__ . '/includes/components/home/socialproof.php';
include __DIR__ . '/includes/components/home/featured.php';
include __DIR__ . '/includes/components/home/steps.php';
include __DIR__ . '/includes/components/home/why.php';
include __DIR__ . '/includes/components/home/cta.php';

include __DIR__ . '/includes/footer.php';
