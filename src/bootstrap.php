<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$storageDir = $root . DIRECTORY_SEPARATOR . 'storage';
$publicDir = $root . DIRECTORY_SEPARATOR . 'public';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionsDir = $storageDir . DIRECTORY_SEPARATOR . 'sessions';
    if (!is_dir($sessionsDir)) {
        @mkdir($sessionsDir, 0777, true);
    }
    if (is_dir($sessionsDir) && is_writable($sessionsDir)) {
        ini_set('session.save_path', $sessionsDir);
    } else {
        $tmp = sys_get_temp_dir();
        if (is_dir($tmp) && is_writable($tmp)) {
            ini_set('session.save_path', $tmp);
        }
    }
    session_start();
}

$baseUrl = '';
$documentRoot = (string)($_SERVER['DOCUMENT_ROOT'] ?? '');
$publicReal = realpath($publicDir);
$docRootReal = $documentRoot !== '' ? realpath($documentRoot) : false;
if ($publicReal !== false && $docRootReal !== false) {
    $publicNorm = str_replace('\\', '/', $publicReal);
    $docNorm = rtrim(str_replace('\\', '/', $docRootReal), '/');
    if ($docNorm !== '' && stripos($publicNorm, $docNorm) === 0) {
        $rel = substr($publicNorm, strlen($docNorm));
        $rel = '/' . ltrim((string)$rel, '/');
        $baseUrl = rtrim($rel, '/');
        if ($baseUrl === '/') {
            $baseUrl = '';
        }
    }
}

$GLOBALS['APP'] = [
    'root' => $root,
    'storageDir' => $storageDir,
    'publicDir' => $publicDir,
    'baseUrl' => $baseUrl,
];

require_once $root . '/src/utils.php';
require_once $root . '/src/storage.php';
require_once $root . '/src/flash.php';
require_once $root . '/src/auth.php';
require_once $root . '/src/cases.php';
require_once $root . '/src/notifications.php';
require_once $root . '/src/layout.php';

flash_init();
auth_bootstrap();
