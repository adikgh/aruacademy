// course add / edit page
{
	const form = document.querySelector('.ced')
	const api = '/education/course/admin/get.php'
	const save = form.querySelector('[type=submit]')
	const days = form.querySelector('.cours_access')
	const hint = form.querySelector('.acs_p')
	let busy = false

	// access period: month buttons, days and the end date
	const showAccess = () => {
		const n = parseInt(days.value) || 0
		form.querySelectorAll('.acs_i').forEach(b => b.classList.toggle('acs_act', +b.dataset.days === n))
		if (!n) return hint.textContent = 'Күн санын жазыңыз'
		const end = new Date()
		end.setDate(end.getDate() + n)
		const date = [end.getDate(), end.getMonth() + 1].map(v => String(v).padStart(2, '0')).join('.') + '.' + end.getFullYear()
		hint.textContent = `Мысалы, бүгін қосылған оқушыға ${date} дейін ашық болады`
	}
	form.querySelectorAll('.acs_i').forEach(b => b.addEventListener('click', () => { days.value = b.dataset.days; showAccess() }))
	days.addEventListener('input', () => { days.value = days.value.replace(/\D/g, '').replace(/^0+/, ''); showAccess() })
	showAccess()

	// card preview and the lesson opening rule
	const f = form.elements
	const pre = form.querySelector('.ced_rn')
	const num = el => el.value.replace(/\D/g, '')
	const money = v => v ? v.replace(/\B(?=(\d{3})+$)/g, ' ') + ' тг' : ''
	const period = n => !n ? '' : n === 365 ? '1 жыл ашық' : n % 30 === 0 && n < 365 ? n / 30 + ' ай ашық' : n + ' күн ашық'
	const draw = () => {
		const [b, price, p] = pre.children
		b.textContent = f.name.value || 'Курстың атауы'
		price.textContent = money(num(f.price_sole) || num(f.price))
		if (num(f.price_sole) && num(f.price)) {
			const old = document.createElement('s')
			old.textContent = money(num(f.price))
			price.prepend(old)
		}
		p.textContent = period(parseInt(days.value) || 0)
		const type = +f.open_type.value, start = Math.max(1, +f.open_start.value || 1), every = Math.max(1, +f.open_days.value || 1)
		form.querySelector('.ced_op').hidden = !type
		const what = type === 1 ? 'бөлім' : 'сабақ'
		form.querySelector('.ced_opt').textContent = `Оқушы қосылғанда алғашқы ${start} ${what} ашық тұрады, келесі ${what} әр ${every} күн сайын ашылады`
	}
	form.addEventListener('input', draw)
	form.addEventListener('click', e => { if (e.target.closest('.acs_i')) draw() })
	draw()

	// photo
	const file = form.querySelector('.ced_file')
	file.addEventListener('change', async () => {
		if (!file.files[0]) return
		const body = new FormData()
		body.append('file', file.files[0])
		save.disabled = true
		try {
			const r = await (await fetch(api + '?add_item_photo', { method: 'POST', body })).json()
			if (r.error) return mess(r.error)
			form.elements.img.value = r.file
			form.querySelector('.ced_ri').style.backgroundImage = `url('/assets/uploads/course/${encodeURIComponent(r.file)}')`
		} catch (e) { mess('Фото жүктелмеді, қайта көріңіз') }
		finally { save.disabled = false; file.value = '' }
	})

	// save
	form.addEventListener('submit', async e => {
		e.preventDefault()
		if (busy) return
		if (!parseInt(days.value)) { days.focus(); return mess('Күн санын жазыңыз') }
		const body = new FormData(form)
		body.append('access', days.value)
		for (const k of ['price', 'price_sole']) body.set(k, body.get(k).replace(/\D/g, ''))
		for (const k of ['new', 'soon', 'selling', 'offer']) body.set(k, form.elements[k].checked ? 1 : '')
		const id = form.dataset.id
		if (id > 0) body.append('id', id)
		busy = save.disabled = true
		try {
			const r = await (await fetch(api + (id > 0 ? '?item_edit' : '?item_add'), { method: 'POST', body })).text()
			if (r === 'plus') return location.href = id > 0 ? '/education/course/admin/?id=' + id : '/education/my/list.php'
			mess(r)
		} catch (e) { mess('Сақталмады, қайта көріңіз') }
		busy = save.disabled = false
	})
}
