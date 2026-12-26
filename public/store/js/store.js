document.addEventListener('DOMContentLoaded', () => {
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];

  const burger = $('.burger');
  burger?.addEventListener('click', () => {
    burger.setAttribute('aria-expanded', $('.nav').classList.toggle('open'));
  });

  // اللون: يغير الصورة الأساسية ويظهر مقاساته
  const swatches = $$('.swatch');
  swatches.forEach(button => button.addEventListener('click', () => {
    $('#main-image').src = button.dataset.image;
    swatches.forEach(b => {
      b.classList.toggle('on', b === button);
      b.setAttribute('aria-pressed', b === button);
    });
    $$('.sizes').forEach(set => {
      const active = set.dataset.id === button.dataset.id;
      set.hidden = set.disabled = !active;
      $$('input', set).forEach(i => (i.checked = false));
    });
    $('#add').disabled = false;
    $('#hint').hidden = true;
  }));
  if (swatches.length === 1) swatches[0].click();

  $$('.qty').forEach(box => {
    const input = $('input', box);
    $$('button', box).forEach(btn => btn.addEventListener('click', () => {
      const next = Number(input.value) + Number(btn.dataset.step);
      const max = Number(input.max) || Infinity;
      if (next < 1 || next > max) return;
      input.value = next;
      if (box.dataset.submit !== undefined) input.form.submit();
    }));
  });

  const governorate = $('#governorate');
  if (governorate) {
    const receipt = $('#receipt');
    const subtotal = Number(receipt.dataset.subtotal);
    const update = () => {
      const option = governorate.selectedOptions[0];
      const fee = option.value ? Number(option.dataset.fee) : 0;
      $('#fee').textContent = option.value ? fee.toFixed(2) + ' جنيه' : 'اختار المحافظة';
      $('#total').textContent = (subtotal + fee).toFixed(2) + ' جنيه';
    };
    governorate.addEventListener('change', update);
    update();
  }
});
