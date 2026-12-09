<?php
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$action = $_GET['action'] ?? '';
$raw = file_get_contents('php://input');
$body = json_decode($raw ?: '{}', true) ?: [];

$configPath = __DIR__ . '/config.php';
$config = file_exists($configPath) ? require $configPath : require __DIR__ . '/config.example.php';

if ($action === 'login') {
    $pin = trim((string)($body['pin'] ?? ''));
    foreach ($config['users'] ?? [] as $u) {
        if (!empty($u['pin_hash']) && hash_equals((string)$u['pin_hash'], hash('sha256', $pin))) {
            echo json_encode(['ok' => true, 'user' => ['name' => $u['name'], 'initials' => $u['initials'], 'role' => $u['role']]]);
            exit;
        }
        if (!empty($u['pin']) && hash_equals((string)$u['pin'], $pin)) {
            echo json_encode(['ok' => true, 'user' => ['name' => $u['name'], 'initials' => $u['initials'], 'role' => $u['role']]]);
            exit;
        }
    }
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Invalid PIN']);
    exit;
}

if ($action === 'uptime') {
    $sites = $config['sites'] ?? [];
    $handles = [];
    $mh = curl_multi_init();

    foreach ($sites as $i => $s) {
        $ch = curl_init($s['url']);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_NOBODY         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_USERAGENT      => 'NV-Pocket-Telemetry/1.0',
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $handles[$i] = ['ch' => $ch, 'site' => $s, 'start' => microtime(true)];
        curl_multi_add_handle($mh, $ch);
    }

    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running) curl_multi_select($mh, 0.2);
    } while ($running > 0 && $status === CURLM_OK);

    $results = [];
    foreach ($handles as $h) {
        $ch = $h['ch'];
        $s = $h['site'];
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $total_t = (float)curl_getinfo($ch, CURLINFO_TOTAL_TIME);
        $err = curl_error($ch);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
        $ms = (int)round(($total_t > 0 ? $total_t : (microtime(true) - $h['start'])) * 1000);
        $results[] = [
            'name' => $s['name'],
            'url'  => $s['url'],
            'tag'  => $s['tag'],
            'code' => $code,
            'ms'   => $ms,
            'ok'   => ($code >= 200 && $code < 400),
            'err'  => $err ?: null,
        ];
    }
    curl_multi_close($mh);

    echo json_encode(['ok' => true, 'checked_at' => date('H:i:s'), 'sites' => $results]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Invalid action']);
