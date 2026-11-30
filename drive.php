<?php
// Serves a file missing from assets/uploads by redirecting to Google Drive (see .htaccess).
require __DIR__.'/config/drive.php';
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$id = preg_match('~^/assets/uploads/(course|lesson|review|users)/([^/]+)$~u', $path, $m) ? drive_id($m[1], $m[2]) : '';
if ($id === '') {
	http_response_code(404);
	require __DIR__.'/404.php';
	exit;
}
header('Cache-Control: public, max-age=3600');
header('Location: '.(preg_match('~\.(jpe?g|png|webp|gif)$~i', $m[2]) ? "https://lh3.googleusercontent.com/d/$id=w1600" : "https://drive.google.com/file/d/$id/view"), true, 302);
