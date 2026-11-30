<? include "../../../config/core_edu.php";

	// Қолданушыны тексеру
	if (!$user_right) go('/education/');

	// Курс деректері: id болмаса - жаңа курс
	$cours_id = (int)($_GET['id'] ?? 0);
	$cours_d = $cours_id ? fun::cours($cours_id) : [];
	if ($cours_id && !$cours_d) go('/education/my/list.php');
	$info_d = $cours_id ? (fun::cours_info($cours_id) ?: []) : [];
	$category = db::query("select * from category order by id asc");

	function val($row, $key) { return htmlspecialchars((string)($row[$key] ?? '')); }

	// Сайттың баптаулары
	$menu_name = 'list';
	$site_set['menu_mb'] = false;
	$site_set['utop_nm'] = $cours_id ? 'Курсты өзгерту' : 'Курс қосу';
	$site_set['utop_bk'] = $cours_id ? 'course/admin/?id='.$cours_id : 'my/list.php';
	$css = ['education/cours', 'education/item'];
	$js = ['admin/cours_edit'];
?>
<? include "../../block/header.php"; ?>

	<div class="uitem">
		<div class="bl_c">

			<form class="ced" data-id="<?=$cours_id?>">
				<div class="ced_t">
					<div class="ced_tn">
						<a href="/education/my/list.php">Курстар</a><? if ($cours_id): ?> <span aria-hidden="true">/</span> <a href="/education/course/admin/?id=<?=$cours_id?>"><?=val($cours_d, 'name_kz')?></a><? endif ?>
						<h1 class="ced_h"><?=$site_set['utop_nm']?></h1>
					</div>
					<div class="ced_s">
						<a class="btn btn_cl" href="/education/<?=$site_set['utop_bk']?>">Бас тарту</a>
						<button type="submit" class="btn">Сақтау</button>
					</div>
				</div>

				<div class="ced_c">
					<div class="ced_b">
						<div class="form_im">
							<label class="form_span" for="ced_name">Курстың атауы</label>
							<input id="ced_name" type="text" class="form_txt" name="name" required maxlength="255" placeholder="Атауын жазыңыз" value="<?=val($cours_d, 'name_kz')?>" />
						</div>

						<? if ($cours_id && fun::pack_sum($cours_id)): ?><p class="ced_n">Бұл курста пакеттер бар. Пакеттің өз мерзімі мен бағасы толтырылса, оқушыға солар қолданылады.</p><? endif ?>
						<? $access_days = $cours_d['access'] ?? 60; include '../../block/access.php'; ?>

						<div class="ced_2">
							<div class="form_im">
								<label class="form_span" for="ced_price">Бағасы</label>
								<input id="ced_price" type="tel" class="form_txt fr_price" name="price" placeholder="30.000 тг" value="<?=val($cours_d, 'price')?>" />
							</div>
							<div class="form_im">
								<label class="form_span" for="ced_sole">Жеңілдікпен</label>
								<input id="ced_sole" type="tel" class="form_txt fr_price" name="price_sole" placeholder="Жоқ" value="<?=val($cours_d, 'price_sole')?>" />
							</div>
							<div class="form_im">
								<label class="form_span" for="ced_cat">Бағыты</label>
								<select id="ced_cat" class="form_txt" name="category_id">
									<option value="">Таңдалмаған</option>
									<? while ($cat_d = mysqli_fetch_assoc($category)): ?>
										<option value="<?=$cat_d['id']?>" <?=($cat_d['id'] == ($cours_d['category_id'] ?? '')?'selected':'')?>><?=htmlspecialchars($cat_d['name_'.$lang])?></option>
									<? endwhile ?>
								</select>
							</div>
							<div class="form_im">
								<label class="form_span" for="ced_type">Сабақтар қалай ашылады?</label>
								<select id="ced_type" class="form_txt" name="open_type">
									<? foreach ([0 => 'Бәрі бірден', 1 => 'Бөлім-бөліммен, уақыт өткен сайын', 2 => 'Сабақ-сабақпен, уақыт өткен сайын'] as $k => $n): ?>
										<option value="<?=$k?>" <?=((int)($cours_d['open_type'] ?? 0) === $k?'selected':'')?>><?=$n?></option>
									<? endforeach ?>
								</select>
							</div>
						</div>
						<div class="ced_op" hidden>
							<div class="ced_2">
								<div class="form_im">
									<label class="form_span" for="ced_start">Басында нешеуі ашық?</label>
									<input id="ced_start" type="number" min="1" class="form_txt" name="open_start" value="<?=(int)($cours_d['open_start'] ?? 0) ?: 1?>" />
								</div>
								<div class="form_im">
									<label class="form_span" for="ced_days">Келесісі неше күн сайын?</label>
									<input id="ced_days" type="number" min="1" class="form_txt" name="open_days" value="<?=(int)($cours_d['open_days'] ?? 0) ?: 7?>" />
								</div>
							</div>
							<p class="ced_p ced_opt" aria-live="polite"></p>
						</div>

						<h2>Сайтта көрсету</h2>
						<div class="ced_w">
							<? foreach (['selling' => 'Сатылымда', 'offer' => 'Басты бетте', 'new' => 'Жаңа', 'soon' => 'Жуырда'] as $k => $n): ?>
								<label class="ced_ch"><input type="checkbox" role="switch" name="<?=$k?>" <?=(!empty($cours_d[$k])?'checked':'')?> /><span><?=$n?></span></label>
							<? endforeach ?>
						</div>
						<div class="ced_2">
							<div class="form_im">
								<label class="form_span" for="ced_item">Сабақ саны</label>
								<input id="ced_item" type="number" min="0" class="form_txt" name="item" placeholder="12" value="<?=val($info_d, 'item')?>" />
							</div>
							<div class="form_im">
								<label class="form_span" for="ced_assig">Тапсырма саны</label>
								<input id="ced_assig" type="number" min="0" class="form_txt" name="assig" placeholder="3" value="<?=val($info_d, 'assig')?>" />
							</div>
						</div>
						<div class="form_im">
							<label class="form_span" for="ced_site">Курстың беті (aruacademy.kz/cours/…)</label>
							<input id="ced_site" type="text" class="form_txt" name="site" placeholder="Мысалы: bse" value="<?=val($cours_d, 'site')?>" />
						</div>
					</div>

					<aside class="ced_r" aria-label="Оқушы осылай көреді">
						<div class="form_span">Оқушы осылай көреді</div>
						<div class="ced_rc">
							<div class="ced_ri" <?=(!empty($cours_d['img'])?'style="background-image:url(\''.fun::file('course', val($cours_d, 'img')).'\')"':'')?>></div>
							<div class="ced_rn"><b></b><div></div><p></p></div>
						</div>
						<input type="file" id="ced_file" class="ced_file" accept=".png,.jpeg,.jpg,.webp" />
						<label for="ced_file" class="ced_fl">Фотоны ауыстыру</label>
						<input type="hidden" name="img" value="" />
					</aside>
				</div>
			</form>

		</div>
	</div>

<? include "../../block/footer.php"; ?>
