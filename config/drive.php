<?php
// Files of assets/uploads kept on Google Drive: name lookup and upload.
const DRIVE_FOLDERS = [
	'course' => '1pcBOdgKprTWhJbvPxqvFIEFJ0rhk5Ttd',
	'lesson' => '1Z0uKdI0VOJ-CoaHYcRy7w9GtPftBpN_i',
	'review' => '1ClRL4OwZhZpj6-NjhGCXIKFbeWgZlQx7',
	'users'  => '1V7D7Al5nnxu2bxsBWUf0T4yQXawx-5x0',
];
const DRIVE_MAP = __DIR__.'/drive_map.php';

function drive_map(): array {
	return is_file(DRIVE_MAP) ? require DRIVE_MAP : [];
}

function drive_write(array $map): void {
	file_put_contents(DRIVE_MAP, "<?php\nreturn ".var_export($map, true).";\n", LOCK_EX);
	if (function_exists('opcache_invalidate')) opcache_invalidate(DRIVE_MAP, true);
}

// Reads the shared folder list and refreshes the map. Files added to Drive by hand appear here.
function drive_refresh(string $dir): array {
	$map = drive_map();
	$html = @file_get_contents('https://drive.google.com/embeddedfolderview?id='.DRIVE_FOLDERS[$dir]);
	if ($html && preg_match_all('~id="entry-([\w-]+)".*?flip-entry-title">(.*?)</div>~s', $html, $m, PREG_SET_ORDER)) {
		foreach ($m as $f) $map[$dir][html_entity_decode($f[2], ENT_QUOTES, 'UTF-8')] = $f[1];
		drive_write($map);
	} else @touch(DRIVE_MAP);
	return $map;
}

// Drive id of a file, or '' when it is not there. Unknown names re-read the folder at most every 5 minutes.
function drive_id(string $dir, string $name): string {
	$map = drive_map();
	if (empty($map[$dir][$name]) && (!is_file(DRIVE_MAP) || filemtime(DRIVE_MAP) < time() - 300)) $map = drive_refresh($dir);
	return $map[$dir][$name] ?? '';
}

// Sends one uploaded file to Drive through Apps Script (drive.gs). Settings: drive_key.php, see drive_key.example.php.
function drive_upload(string $dir, string $tmp, string $name): string {
	$key = __DIR__.'/drive_key.php';
	$cfg = is_file($key) ? require $key : [];
	if (empty($cfg['url']) || empty($cfg['secret'])) return '';
	$ch = curl_init($cfg['url']);
	curl_setopt_array($ch, [
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => http_build_query([
			'secret' => $cfg['secret'], 'dir' => $dir, 'name' => $name,
			'mime' => (new finfo(FILEINFO_MIME_TYPE))->file($tmp),
			'data' => base64_encode(file_get_contents($tmp)),
		]),
		CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 120,
	]);
	$id = json_decode((string) curl_exec($ch), true)['id'] ?? '';
	curl_close($ch);
	if (!preg_match('/^[\w-]{20,}$/', $id)) return '';
	$map = drive_map(); $map[$dir][$name] = $id; drive_write($map);
	return $id;
}

// Replacement for move_uploaded_file(): to Drive when configured, otherwise to disk as before.
function drive_save(string $tmp, string $dest): bool {
	if (!is_uploaded_file($tmp)) return false;
	return drive_upload(basename(dirname($dest)), $tmp, basename($dest)) !== '' || move_uploaded_file($tmp, $dest);
}
