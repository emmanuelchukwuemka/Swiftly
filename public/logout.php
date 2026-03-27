<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

auth_logout();
flash_set('success', 'Logged out.');
redirect('/index.php');

