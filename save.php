<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
  exit;
}

// Prefer FormData field 'csv'
$csv = isset($_POST['csv']) ? $_POST['csv'] : null;

// Fallback for text/plain POST
if ($csv === null) {
  $csv = file_get_contents('php://input');
}

if ($csv === false || strlen($csv) === 0) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Empty request body']);
  exit;
}

// Size guard (5 MB) for CSV only
if (strlen($csv) > 5 * 1024 * 1024) {
  http_response_code(413);
  echo json_encode(['ok' => false, 'error' => 'Payload too large']);
  exit;
}

$dir = '/home/ubuntu/GTRIP_data';
if (!is_dir($dir)) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Data directory not found']);
  exit;
}

if (!isset($_POST['sub_n'])) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Missing sub_n']);
  exit;
}

if (!isset($_POST['sub_id'])) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Missing sub_id']);
  exit;
}

$sub_id = preg_replace('/[^0-9A-Za-z_-]/', '', $_POST['sub_id']);
$sub_n = preg_replace('/[^0-9A-Za-z_-]/', '', $_POST['sub_n']);
$ts = date('Ymd');
$fname = 'GTRIP_' . $ts . '_' . $sub_n . '_' . $sub_id . '.csv';
$path = $dir . '/' . $fname;

if (file_put_contents($path, $csv) === false) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Failed to write file']);
  exit;
}

echo json_encode(['ok' => true, 'file' => $fname]);
?>
