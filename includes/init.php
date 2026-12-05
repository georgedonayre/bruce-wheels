<?php
// everyhting our php page needs before a page loads.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/queries.php';
