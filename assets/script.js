document.addEventListener('DOMContentLoaded', ()=>{
	const forms = document.querySelectorAll('.snack-form');
	forms.forEach(form=>{
		form.addEventListener('submit', async (e)=>{
			e.preventDefault();
			const snack = form.dataset.snack;
			const price = Number(form.dataset.price);
			const cashEl = form.querySelector('input[name="cash"]');
			const qtyEl = form.querySelector('input[name="qty"]');
			const resultEl = form.querySelector('.result');

			const cashRaw = cashEl.value;
			const qtyRaw = qtyEl.value;

			resultEl.textContent = 'Processing...';
			resultEl.className = 'result';

			try {
			const resp = await fetch('api/purchase.php', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ snack, cash: cashRaw, qty: qtyRaw })
				});

				const data = await resp.json();
				if (resp.ok && data.success) {
					resultEl.textContent = `${data.message} Change: PHP ${Number(data.change).toFixed(2)}`;
					resultEl.classList.add('success');
				} else {
					// when resp.ok is true but success false, or resp not ok
					const msg = data && data.message ? data.message : 'Unknown server error';
					resultEl.textContent = `Error: ${msg}`;
					resultEl.classList.add('error');
				}
			} catch (err) {
				resultEl.textContent = 'Network or server error';
				resultEl.classList.add('error');
			}
		});
	});
});

