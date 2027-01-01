<?php

return [
    // Set before entering commercial records; do not change once pricing exists.
    'currency' => env('DSMS_CURRENCY', 'NGN'),
    // Installation configuration only; never set from a school-user request.
    'theme' => env('DSMS_THEME', 'electric-fusion'),
    // 'theme' => env('DSMS_THEME', 'cyber-mint'),
    // 'theme' => env('DSMS_THEME', 'neon-aurora'),
    // 'theme' => env('DSMS_THEME', 'electric-fusion'),
];
