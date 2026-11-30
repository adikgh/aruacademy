<?php

// aruacademy.kz is for students, adm.aruacademy.kz is for admins.
// false turns the split off: everything works on one domain as before.
const ADM_SPLIT = true;

$host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
$is_adm = strpos($host, 'adm.') === 0;

// pages that only the admin domain opens
function adm_path($url) {
	return (bool)preg_match('~^/(admin|education/(my/list\.php|users|club/admin|course/admin))(/|$)~i', preg_replace('~/{2,}~', '/', rawurldecode($url)));
}

// may this user sign in on this domain
function host_allows($right) {
	global $is_adm;
	return !ADM_SPLIT || $is_adm === (bool)$right;
}

// public pages, they have no signed in user
function host_public() {
	global $is_adm;
	if (ADM_SPLIT && $is_adm && basename($_SERVER['SCRIPT_NAME']) !== '404.php') go('/education/');
}

// old admin folder and admin pages do not exist on the student domain
function host_admin_only() {
	global $is_adm;
	if (!ADM_SPLIT || $is_adm) return;
	http_response_code(404);
	exit('404');
}
