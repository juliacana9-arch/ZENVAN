// ---- Formulario: valida y abre WhatsApp con el mensaje ya escrito (no necesita servidor) ----
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  if (!form) return;
  const WHATSAPP = form.dataset.wa;
  const status = document.getElementById('formStatus');
  const phone = form.elements.telefono;
  const required = [...form.querySelectorAll('[required]')];

  const checkPhone = () => phone.setCustomValidity(phone.value.replace(/\D/g, '').length >= 8 ? '' : 'invalid');

  function showError(input, show){
    const field = input.closest('.field');
    field.classList.toggle('has-error', show);
    if (show) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
    field.querySelector('.field-error').textContent = show ? input.dataset.error : '';
  }

  // Al corregir un campo marcado, el error desaparece enseguida
  required.forEach(input => input.addEventListener('input', () => {
    if (input === phone) checkPhone();
    if (input.closest('.field').classList.contains('has-error') && input.checkValidity()) showError(input, false);
  }));

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    checkPhone();
    let firstInvalid = null;
    required.forEach(input => {
      const ok = input.checkValidity();
      showError(input, !ok);
      if (!ok && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid){
      status.textContent = 'Revisa los campos marcados para continuar.';
      firstInvalid.focus();
      return;
    }
    const d = new FormData(form);
    const text = [
      form.dataset.saludo || 'Hola, quiero información de ZENVAN.',
      `Nombre: ${d.get('nombre').trim()}`,
      d.get('empresa').trim() ? `Empresa: ${d.get('empresa').trim()}` : '',
      `Teléfono: ${d.get('telefono').trim()}`,
      d.get('maquina') ? `Me interesa: ${d.get('maquina')}` : '',
      d.get('mensaje').trim() ? `Mensaje: ${d.get('mensaje').trim()}` : ''
    ].filter(Boolean).join('\n');
    window.open(`https://wa.me/${WHATSAPP}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    status.textContent = 'Listo: se abrió WhatsApp con tu mensaje. Solo presiona enviar.';
  });
});
