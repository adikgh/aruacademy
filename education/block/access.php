<? // access period field: the database keeps days, the admin sees months and dates. $access_days - current value ?>
<div class="form_im acs">
	<div class="form_span">Оқушыға курс қанша уақыт ашық тұрады?</div>
	<div class="acs_c">
		<? foreach ([30 => '1 ай', 60 => '2 ай', 90 => '3 ай', 180 => '6 ай', 365 => '1 жыл'] as $d => $n): ?>
			<button type="button" class="acs_i" data-days="<?=$d?>"><?=$n?></button>
		<? endforeach ?>
	</div>
	<div class="form_imc acs_in">
		<input type="tel" inputmode="numeric" maxlength="4" class="form_txt cours_access" placeholder="Немесе күн санын жазыңыз" data-lenght="1" value="<?=(int)$access_days?>" />
		<i class="fal fa-calendar-alt form_icon"></i>
		<span class="acs_d">күн</span>
	</div>
	<div class="acs_p" aria-live="polite"></div>
</div>
