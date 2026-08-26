<?php
/**
 * Local configuration override for Halal Food Finder.
 *
 * 1. Copy this file to  config/config.local.php
 * 2. Fill in your real database credentials
 * 3. config.local.php is git-ignored, so your secrets never reach source control
 *
 * Anything you omit falls back to the safe defaults in config/database.php
 * (127.0.0.1 / root / no password / halal_food — i.e. a standard XAMPP setup).
 */
return [
    'db_host' => '127.0.0.1',
    'db_user' => 'root',
    'db_pass' => '',
    'db_name' => 'halal_food',
    'db_port' => 3306,

    // Force a base URL if auto-detection ever gets it wrong, e.g. '/HalalFoodFinder/'
    // 'base_url' => '/',

    // true = show PHP errors on screen, false = hide + log only.
    // Leave commented to auto-detect (on for localhost, off in production).
    // 'debug' => true,
];
