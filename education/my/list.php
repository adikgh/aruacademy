<? include "../../config/core_edu.php";

	// Қолданушыны тексеру
	if (!$user_right) go('/education/');

	// course 
	$cours = db::query("select * from cours where arh is null ORDER BY ins_dt DESC");
	
	$course_arh = db::query("select * from cours where arh = 1 ORDER BY ins_dt DESC");


	// Сайттың баптаулары
	$menu_name = 'list';
	$site_set['utop_nm'] = 'Курстар';
	$site_set['pmenu'] = true;
	// $css = ['education/main', 'education/cours'];
	// $js = ['education/main', 'education/admin'];

	// $pod_menu_name = 'all';
	// $site_set['utop_nm'] = 'Курстар';
	// $site_set['um_menu'] = true;
	// $site_set['utop'] = false;
	// // $site_set['ut_l'] = false;

	$css = ['education/cours'];
	$js = ['admin/cours'];
?>
<? include "../block/header.php"; ?>

	<div class="ucours">
		<div class="bl_c">

			<div class="">
				<div class="head_c">
					<h4>Курстар</h4>
				</div>

				<div class="uc_d">

					<a class="uc_di uc_do" href="/education/course/admin/edit.php">
						<i class="fal fa-plus"></i>
						<span>Курс қосу</span>
					</a>

					<? while($cours_d = mysqli_fetch_array($cours)): ?>
						<? $cours_id = $cours_d['id']; ?>
						<? $pack_d = fun::pack_one($cours_d['id']); ?>

						<div class="uc_di">
							<a class="uc_dio" href="../course/admin/?id=<?=$cours_d['id']?>">
								<div class="uc_di_img">
									<div class="uc_di_imgc <?=($cours_d['img']?'lazy_img':'')?>" data-src="<?=fun::file('course', $cours_d['img'])?>"></div>
									<div class="uc_dip">
										<? if ($cours_d['category_id']): ?><div class="uc_dipi"><?=fun::category_name($cours_d['category_id'], $lang)?></div><? endif ?>
									</div>
								</div>
								<div class="uc_dic">
									<div class="uc_dih"><?=$cours_d['name_'.$lang]?><?=($cours_d['add_name_'.$lang]?' ('.$cours_d['add_name_'.$lang].')':'')?></div>
									<div class="uc_din">
										<? if ($pack_d && ($pack_d['price'] || $pack_d['price_sole'])): ?>
											<div class="uc_did">
												<? if ($pack_d['price_sole']): ?>
													<div class="uc_did_s fr_price"><?=$pack_d['price']?></div>
													<div class="uc_did_p fr_price"><?=$pack_d['price_sole']?></div>
												<? else: ?> <div class="uc_did_p fr_price"><?=$pack_d['price']?></div> <? endif ?>
											</div>
										<? elseif ($cours_d['price'] || $cours_d['price_sole']): ?>
											<div class="uc_did">
												<? if ($cours_d['price_sole']): ?>
													<div class="uc_did_s fr_price"><?=$cours_d['price']?></div>
													<div class="uc_did_p fr_price"><?=$cours_d['price_sole']?></div>
												<? else: ?> <div class="uc_did_p fr_price"><?=$cours_d['price']?></div> <? endif ?>
											</div>
										<? endif ?>
									</div>
								</div>
							</a>
							<a class="btn btn_cm btn_dd2 uc_di_btn" href="/education/course/admin/edit.php?id=<?=$cours_d['id']?>" aria-label="Курсты өзгерту" title="Курсты өзгерту"><i class="far fa-pen"></i></a>
						</div>
					<? endwhile ?>
				
				</div>
			</div>
			
			<div class="">
				<div class="head_c">
					<h5>Архив курстар</h5>
				</div>

				<div class="uc_d">

					<? while($cours_d = mysqli_fetch_array($course_arh)): ?>
						<div class="uc_di">
							<a class="uc_dio" href="../course/admin/?id=<?=$cours_d['id']?>">
								<div class="uc_di_img">
									<div class="uc_di_imgc <?=($cours_d['img']?'lazy_img':'')?>" data-src="<?=fun::file('course', $cours_d['img'])?>"></div>
									<div class="uc_dip">
										<div class="uc_dipi">Архив</div>
									</div>
								</div>
								<div class="uc_dic">
									<div class="uc_dih"><?=$cours_d['name_'.$lang]?></div>
								</div>
							</a>
							<a class="btn btn_cm btn_dd2 uc_di_btn" href="/education/course/admin/edit.php?id=<?=$cours_d['id']?>" aria-label="Курсты өзгерту" title="Курсты өзгерту"><i class="far fa-pen"></i></a>
						</div>
					<? endwhile ?>
				
				</div>
			</div>

		</div>
	</div>

<? include "../block/footer.php"; ?>
