<? if ($user_right && $site_set['header']): ?>
	<aside class="aside">
		<a class="aside_l" href="/education/"><?=$site['name']?></a>
		<nav class="aside_n">
			<? foreach (['list' => ['Курстар', 'my/list.php', 'graduation-cap'], 'club' => ['Клуб', 'club/admin/users/', 'users-class'], 'users' => ['Қолданушылар', 'users/', 'users'], 'acc' => ['Профиль', 'acc/', 'user']] as $k => $m): ?>
				<a class="aside_i <?=($menu_name==$k || ($k=='list' && in_array($menu_name, ['item', 'lesson']))?'aside_act':'')?>" href="/education/<?=$m[1]?>"><i class="far fa-<?=$m[2]?>"></i><span><?=$m[0]?></span></a>
			<? endforeach ?>
		</nav>
		<div class="aside_u">
			<button type="button" class="aside_i user_edit_pop"><i class="far fa-user-edit"></i><span><?=htmlspecialchars($user['name'])?></span></button>
			<button type="button" class="aside_i user_ph_pop"><i class="far fa-mobile"></i><span>Телефон номерім</span></button>
			<a class="aside_i" href="/education/exit.php"><i class="far fa-sign-out"></i><span>Шығу</span></a>
		</div>
	</aside>
<? endif ?>

<? if ($site_set['header']): ?>
	<div class="header <?=($site_set['mheader']!='false'?'':'mheader_none')?>">
		<div class="bl_c">
			<div class="header_c">
				<a class="logo" href="/education/"><?=$site['name']?></a>
				<div class="header_r">
					<div class="cmenu">
						<? if (!$user_right): ?>
							<a class="cmenu_i <?=($menu_name=='my'?'cmenu_i_act':'')?>" href="/education/my/">Менің курстарым</a>
							<a class="cmenu_i <?=($menu_name=='club'?'cmenu_i_act':'')?>" href="/education/club/">Клуб</a>
						<? else: ?>
							<a class="cmenu_i <?=($menu_name=='list'?'cmenu_i_act':'')?>" href="/education/my/list.php">Курстар</a>	
							<a class="cmenu_i <?=($menu_name=='club'?'cmenu_i_act':'')?>" href="/education/club/admin/users/">Клуб</a>
							<a class="cmenu_i <?=($menu_name=='users'?'cmenu_i_act':'')?>" href="/education/users/">Қолданушылар</a>
						<? endif ?>
						<!-- <a class="cmenu_i <?=($menu_name=='chat'?'cmenu_i_act':'')?>" href="/education/chat/">Чат</a> -->
						<!-- <a class="cmenu_i <?=($menu_name==''?'cmenu_i_act':'')?>" href="/user/homework/">Үй жұмысы</a> -->
						<!-- <a class="cmenu_i <?=($menu_name==''?'cmenu_i_act':'')?>" href="#"></a> -->
					</div>
					<div class="menu cuser">
						<div class="menu_bars cuserc menu_bars_clc">
							<div class="cuser_c"><?=$user['name']?> <?=($user['surname']?substr($user['surname'],0,1).'.':'')?></div>
							<div class="cuser_i">
								<div class="cuser_img <?=($user['img']?'lazy_img':'')?>" data-src="<?=fun::file('users', $user['img'])?>"><?=($user['img']?'':'<i class="fal fa-user"></i>')?></div>
							</div>
						</div>
						<div class="menu_c">
							<div class="menu_ci user_edit_pop">
								<div class="menu_cin"><i class="fal fa-user"></i></div>
								<div class="menu_cih">Менің аккаунтым</div>
							</div>
							<div class="menu_ci user_ph_pop">
								<div class="menu_cin"><i class="fal fa-mobile"></i></div>
								<div class="menu_cih">Телефон номерім</div>
							</div>
							<!-- <a class="menu_ci" href="/education/reviews">
								<div class="menu_cin"><i class="fal fa-comment"></i></div>
								<div class="menu_cih">Менің пікірлерім</div>
							</a> -->
							<a class="menu_ci" href="https://wa.me/<?=$site['whatsapp']?>">
								<div class="menu_cin"><i class="fal fa-comment-dots"></i></div>
								<div class="menu_cih">Көмек (Whatsapp)</div>
							</a>
							<a class="menu_ci" href="/education/exit.php">
								<div class="menu_cin"><i class="fal fa-sign-out"></i></div>
								<div class="menu_cih">Шығу</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<? endif ?>

<? if ($user_right && @$site_set['menu_mb']): ?>
   <div class="pmenu">
      <div class="pmenu_c">
			<div class="pmenu_cm">
				<a class="pmenu_i <?=($menu_name=='list'?'pmenu_i_act':'')?>" href="/education/my/list.php">
					<i class="far fa-graduation-cap"></i>
					<span>курстар</span>
				</a>
				<a class="pmenu_i <?=($menu_name=='club'?'pmenu_i_act':'')?>" href="/education/club/admin/users/">
					<i class="far fa-users-class"></i>
					<span>клуб</span>
				</a>
				<a class="pmenu_i pmenu_ibtn" href="/education/course/admin/edit.php" aria-label="Курс қосу">
					<i class="far fa-plus"></i>
				</a>
				<a class="pmenu_i <?=($menu_name=='users'?'pmenu_i_act':'')?>" href="/education/users/">
					<i class="far fa-users"></i>
					<span>қыздар</span>
				</a>
				<a class="pmenu_i <?=($menu_name=='acc'?'pmenu_i_act':'')?>" href="/education/acc/">
					<i class="far fa-user"></i>
					<span>профиль</span>
					<!-- <span><?=$user['name']?> <?=($user['surname']?substr($user['surname'],0,1).'.':'')?></span> -->
				</a>
			</div>
      </div>
   </div>
<? endif ?>

<div class="app">

	<? if ($site_set['header']): ?>
		<div class="uhead">
			<? if (@$site_set['utop_bk']): ?>
				<a class="uhead_lb clc_back" <?=($site_set['utop_bk']!=' '?'href="/education/'.$site_set['utop_bk'].'"':'')?>>
					<i class="fal fa-long-arrow-left"></i>
				</a>
			<? endif ?>
			<h4 class="uhead_c"><?=$site_set['utop_nm']?></h4>
			<a href="/education/acc/">
				<div class="cuser_i">
					<div class="cuser_img <?=($user['img']?'lazy_img':'')?>" data-src="<?=fun::file('users', $user['img'])?>"><?=($user['img']?'':'<i class="fal fa-user"></i>')?></div>
				</div>
			</a>
		</div>
	<? endif ?>