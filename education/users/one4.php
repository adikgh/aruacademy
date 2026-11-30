<? include "../../config/core_edu.php";

	// Қолданушыны тексеру
	if (!$user_right) header('location: /education/');


	// $cours_id = 5;

	// filter user all
	// if (@$_GET['on'] == 1) $cours_buy_all = db::query("select * from user where `right` is null and locked is null");
	// elseif (@$_GET['off'] == 1) $cours_buy_all = db::query("select * from user where `right` is null and locked is not null");
	// else $cours_buy_all = db::query("select * from user where `right` is null");
	// $page_result = mysqli_num_rows($cours_buy_all);

	// // page number
	// $page = 1; if (@$_GET['page'] && is_int(intval($_GET['page']))) $page = $_GET['page'];
	// $page_age = 50;
	// $page_all = ceil($page_result / $page_age);
	// if ($page > $page_all) $page = $page_all;
	// $page_start = ($page - 1) * $page_age;
	// $number = $page_start;

	// // filter cours
	// if (@$_GET['on'] == 1) $users = db::query("select * from user where `right` is null and locked is null order by id desc limit $page_start, $page_age");
	// elseif (@$_GET['off'] == 1) $users = db::query("select * from user where `right` is null and locked is not null order by id desc limit $page_start, $page_age");
	// else $users = db::query("select * from user where `right` is null order by id desc limit $page_start, $page_age");



	$start_cdate = '2021-01-01';
	$end_cdate = '2021-12-31';

	

	// site setting
	$menu_name = 'users';
	$site_set['um_menu'] = false;
	$site_set['utop'] = false;
	$site_set['header'] = false;
	$site_set['footer'] = false;

	// $css = ['education/admin'];
	$css = ['admin/user'];
	$js = ['education/admin'];
?>
<? include "../block/header.php"; ?>

	<style>
		.bl_c{
			padding: 15px !important;
		}
		.uc_u{
			/* padding: 15px 0; */
		}
		.uc_uiln, .uc_uh_name{
			width: 220px !important;
		}
		.uc_ui_name{
			font-size: 14px;
		}
		.uc_uin_other, .uc_uh_other{
			width: 160px !important;
			font-size: 14px;
		}
	</style>

	<div class="uitem">
		<div class="bl_c">

			<!-- list -->
			<div class="uc_u">
				<div class="uc_uh">
					<div class="uc_uhn">
						<div class="uc_uh_number">#</div>
						<div class="uc_uh_name">Аты-жөні</div>
						<div class="uc_uh_other">Телефон / Почта</div>
						<div class="uc_uh_other">Тіркелген уақыты</div>
					</div>
				</div>
				<div class="uc_uc">
					<? $users = db::query("select * from user where ins_dt BETWEEN '$start_cdate' and '$end_cdate' and `right` is null order by id asc"); ?>
					<? // $users = db::query("select * from user where ins_dt BETWEEN '$start_cdate' and '$end_cdate' and `right` is null order by id asc limit 50"); ?>
					<? $number = 0; $all_price = 0; ?>

					<? if (mysqli_num_rows($users)): ?>
						<? while ($user_d = mysqli_fetch_assoc($users)): ?>
							<? $number++; ?>
							<? $userm_id = $user_d['id']; ?>

							<? $c_buy = db::query("select * from c_buy where user_id = '$userm_id'"); ?>

							<div class="uc_ui">
								<div class="uc_uil">
									<div class="uc_ui_number"><?=$number?></div>
									<div class="uc_uiln">
										<div class="uc_ui_name"><?=$user_d['name']?> <?=$user_d['surname']?></div>
									</div>
									<div class="uc_uin_other">
										<? if ($user_d['phone']): ?> <div class="uc_ui_phone fr_phone" data-name="Телефон:"><?=$user_d['phone']?></div> <? endif ?>
										<? if ($user_d['mail']): ?> <div class="uc_ui_phone" data-name="Почта:"><?=$user_d['mail']?></div> <? endif ?>
									</div>
									<div class="uc_uin_other" data-name="Тіркелген уақыты:">
										<? if ($user_d['ins_dt']): ?> <?=date("d.m.Y", strtotime($user_d['ins_dt']))?> 
										<? else: ?> Белгісіз <? endif ?>
									</div>
								</div>
							</div>

							<? if (mysqli_num_rows($c_buy)): ?>
								<? $price = 0; ?>
								<? while ($c_buy_d = mysqli_fetch_assoc($c_buy)): ?>
									<? $cours_d = fun::cours($c_buy_d['cours_id']); ?>
									<? $pack_d = fun::pack($c_buy_d['pack_id']); ?>
									<div class="uc_ui">
										<div class="uc_uil">
											<div class="uc_ui_number"></div>
											<div class="uc_uiln">
												<div class="uc_ui_name"><?=$cours_d['name_kz']?></div>
											</div>
											<div class="uc_uin_other fr_price">
												<? if (@$pack_d['price']): ?> 
													<?=$pack_d['price']?>
													<? $price = $price + $pack_d['price']; ?>
												<? else: ?>
													<?=$cours_d['price']?>
													<? $price = $price + $cours_d['price']; ?>
												<? endif ?>
											</div>
										</div>
									</div>
								<? endwhile ?>
							<? endif ?>

							<? $all_price = $all_price + $price; ?>

							<? if (mysqli_num_rows($c_buy) > 1): ?>
								<div class="uc_ui">
									<div class="uc_uil">
										<div class="uc_ui_number"></div>
										<div class="uc_uiln">
											<b class="uc_ui_name">Жалпы</b>
										</div>
										<b class="uc_uin_other fr_price"><?=$price?></b>
									</div>
								</div>
							<? endif ?>

						<? endwhile ?>
					<? endif ?>

				</div>	
			</div>
			
			<br>
			
			<div class="uc_u">
				<div class="uc_uc">
					<div class="uc_ui">
						<div class="uc_uil">
							<div class="uc_ui_number"></div>
							<div class="uc_uiln">
								<b class="uc_ui_name">Жалпы барлығы</b>
							</div>
							<b class="uc_uin_other fr_price"><?=$all_price?></b>
						</div>
					</div>
				</div>	
			</div>

		</div>
	</div>

	<script>
		$('.fr_code').mask('0000');
		$('.fr_phone').mask('8 (000) 000-00-00');
		$('.fr_age').mask('00');
		$('.fr_price').mask('# ##0 тг', {reverse: true});
	</script>

<? // include "../block/footer.php"; ?>