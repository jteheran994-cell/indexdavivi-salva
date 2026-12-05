<?php
$u = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($u === '/ping') { header('Content-Type: text/plain'); echo 'ok'; exit; }
if (preg_match('#^/Api-portalDavivienda/API/frontend/([A-Za-z]+)/?$#', $u, $m)) {
    $f = __DIR__ . '/api-data/' . $m[1] . '.json';
    header('Content-Type: application/json; charset=utf-8');
    if (is_file($f)) { readfile($f); } else { echo '{}'; }
    exit;
}
if ($u !== '/' && is_file(__DIR__ . $u)) { return false; }
header('Content-Type: text/html; charset=utf-8');
readfile(__DIR__ . '/index.html');