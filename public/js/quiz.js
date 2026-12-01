import { perguntas, recomendar } from './recomendador.js';

const catalogo = JSON.parse(document.getElementById('catalogo-quiz').textContent);
const porId = new Map(catalogo.map((jogo) => [jogo.id, jogo]));
const form = document.getElementById('escolhas');
const anterior = document.getElementById('anterior');
const continuar = document.getElementById('continuar');
const resultados = document.getElementById('resultados');
const respostas = {};
let passo = 0;

function elemento(tag, texto, classe) {
  const el = document.createElement(tag);
  if (texto) el.textContent = texto;
  if (classe) el.className = classe;
  return el;
}

function mostrarPergunta() {
  const [chave, pergunta, opcoes] = perguntas[passo];
  document.getElementById('passo').textContent = 'Pergunta ' + (passo + 1) + ' de 4';
  document.getElementById('andamento').value = passo + 1;
  document.getElementById('pergunta').textContent = pergunta;
  const lista = document.getElementById('opcoes');
  lista.replaceChildren();
  for (const [valor, texto] of Object.entries(opcoes)) {
    const label = elemento('label', '', 'alternativa');
    const radio = elemento('input');
    radio.type = 'radio';
    radio.name = 'resposta';
    radio.value = valor;
    radio.checked = respostas[chave] === valor;
    radio.required = true;
    label.append(radio, elemento('span', texto));
    lista.append(label);
  }
  anterior.hidden = passo === 0;
  continuar.textContent = passo === 3 ? 'Descobrir meus jogos' : 'Continuar →';
}

function mostrarResultado() {
  form.hidden = true;
  document.getElementById('passo').textContent = 'Resultado';
  resultados.append(elemento('h2', 'Seus jogos'));
  const lista = recomendar(respostas, catalogo);
  if (!lista.length)
    resultados.append(elemento('p', 'Os jogos com esse perfil estão sem estoque no momento.'));
  for (const rec of lista) {
    const g = porId.get(rec.id);
    const card = elemento('article', '', 'recomendacao');
    if (g.imagem) {
      const img = elemento('img');
      img.src = g.imagem;
      img.alt = '';
      card.append(img);
    }
    const desc = elemento('div');
    const link = elemento('a', 'Abrir jogo', 'secundario');
    link.href = g.url;
    const fav = elemento('form');
    fav.method = 'post';
    fav.action = g.favorito;
    for (const [nome, valor] of [
      ['_csrf', document.getElementById('quiz').dataset.csrf],
      ['acao', 'salvar'],
    ]) {
      const campo = elemento('input');
      campo.type = 'hidden';
      campo.name = nome;
      campo.value = valor;
      fav.append(campo);
    }
    fav.append(elemento('button', 'Favoritar', 'link'));
    const acoes = elemento('div', '', 'acoes');
    acoes.append(link, fav);
    desc.append(elemento('h3', g.titulo), elemento('p', rec.explicacao), acoes);
    card.append(desc);
    resultados.append(card);
  }
  const novo = elemento('button', 'Refazer o quiz', 'link');
  novo.onclick = () => {
    location.reload();
  };
  resultados.append(novo);
}

anterior.onclick = () => {
  passo--;
  mostrarPergunta();
};
form.onsubmit = (event) => {
  event.preventDefault();
  respostas[perguntas[passo][0]] = form.elements.resposta.value;
  if (passo === perguntas.length - 1) mostrarResultado();
  else {
    passo++;
    mostrarPergunta();
  }
};
mostrarPergunta();
