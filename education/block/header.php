<!DOCTYPE html>
<html lang="<?=$lang?>" id="html" class="html" ver="<?=$ver?>">
<head>

	<? $menu = mysqli_fetch_array(db::query("select * from `site_menu` where name = '$menu_name' and type = 'edu'")); ?>
	<? include dirname(__FILE__).'/../../block/head.php'; ?>
	<? if ($user_right) $css[] = 'education/adm'; ?>
	<? include dirname(__FILE__).'/../../block/link.php'; ?>

</head>
<body id="body" class="body <?=($user_right && $site_set['header']?'adm':'')?>">

	<? // include "preloader.php"; ?>
	
	<? include "menu.php"; ?>