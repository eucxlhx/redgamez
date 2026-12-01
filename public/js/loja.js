const faixa = document.querySelector('[data-faixa]');
if (faixa) {
  const slides = [...faixa.querySelectorAll('.slide')];
  const pausa = faixa.querySelector('[data-pausa]');
  let indice = 0;
  let parado = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function mover(delta) {
    slides[indice].hidden = true;
    indice = (indice + delta + slides.length) % slides.length;
    slides[indice].hidden = false;
  }
  function atualizar() {
    pausa.dataset.parado = parado ? 'sim' : 'nao';
    pausa.textContent = '';
    pausa.setAttribute('aria-label', parado ? 'Retomar rotação' : 'Pausar rotação');
  }
  faixa.querySelector('[data-anterior]').onclick = () => mover(-1);
  faixa.querySelector('[data-proxima]').onclick = () => mover(1);
  pausa.onclick = () => {
    parado = !parado;
    atualizar();
  };
  atualizar();
  setInterval(() => {
    if (!parado && !document.hidden && !faixa.matches(':hover, :focus-within')) mover(1);
  }, 6500);
}

const disco = document.querySelector('.disco');
if (disco) {
  const resultado = Number(disco.parentElement.dataset.resultado);
  const indice = [5, 10, 15, 20].indexOf(resultado);
  if (indice >= 0) disco.style.transform = 'rotate(' + -(indice * 90 + 45) + 'deg)';
  const giro = document.querySelector('[data-giro]');
  if (giro)
    giro.onsubmit = (event) => {
      event.preventDefault();
      giro.querySelector('button').disabled = true;
      disco.classList.add('girando');
      setTimeout(() => giro.submit(), matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 700);
    };
}
