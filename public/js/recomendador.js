const perguntas = [
  [
    'objetivo',
    'O que você quer fazer hoje?',
    {
      investigar: 'Desvendar um mistério',
      construir: 'Construir algo meu',
      lutar: 'Dominar um combate',
      sobreviver: 'Sobreviver ao perigo',
      explorar: 'Explorar um mundo',
    },
  ],
  [
    'ritmo',
    'Que ritmo combina com você hoje?',
    {
      calmo: 'Sem pressa',
      tenso: 'Tensão constante',
      intenso: 'Ação intensa',
      livre: 'Seguir meu próprio ritmo',
    },
  ],
  [
    'companhia',
    'Como pretende jogar?',
    {
      solo: 'Por conta própria',
      juntos: 'Com outra pessoa',
      qualquer: 'Tanto faz',
    },
  ],
  [
    'atrativo',
    'O que te faz voltar a um jogo?',
    {
      puzzles: 'Pistas e quebra-cabeças',
      liberdade: 'Liberdade de criação',
      historia: 'Uma boa história',
      desafio: 'Desafios para dominar',
      equipe: 'Trabalho em equipe',
    },
  ],
];
const perfis = [
  ['Blue Prince', 'investigar explorar', 'calmo', 'solo', 'puzzles'],
  ['Minecraft', 'construir explorar sobreviver', 'livre calmo', 'solo juntos', 'liberdade equipe'],
  ['The Sims 4', 'construir', 'livre calmo', 'solo', 'liberdade historia'],
  ['LEGO Batman: The Videogame', 'lutar explorar', 'livre', 'solo juntos', 'puzzles equipe'],
  ['The Legend of Zelda: Breath of the Wild', 'explorar', 'livre', 'solo', 'puzzles liberdade'],
  ['Cyberpunk 2077', 'explorar lutar', 'intenso livre', 'solo', 'historia'],
  ['Resident Evil 4', 'sobreviver lutar', 'intenso tenso', 'solo', 'desafio'],
  ['Silent Hill 2', 'investigar sobreviver', 'tenso', 'solo', 'historia puzzles'],
  ['Alan Wake 2', 'investigar sobreviver', 'tenso', 'solo', 'historia'],
  ['Alien: Isolation', 'sobreviver', 'tenso', 'solo', 'desafio'],
  ['SOMA', 'investigar sobreviver', 'tenso', 'solo', 'historia'],
  ['Outlast', 'sobreviver', 'tenso', 'solo', 'desafio'],
  ['Phasmophobia', 'investigar sobreviver', 'tenso', 'solo juntos', 'equipe'],
  ['Little Nightmares', 'sobreviver explorar', 'tenso', 'solo', 'puzzles'],
  ['Portal 2', 'investigar', 'calmo', 'solo juntos', 'puzzles equipe'],
  ['Stardew Valley', 'construir explorar', 'livre calmo', 'solo juntos', 'liberdade equipe'],
  ['Elden Ring', 'lutar explorar', 'intenso livre', 'solo juntos', 'desafio'],
  ['Hades', 'lutar', 'intenso', 'solo', 'desafio historia'],
  ['It Takes Two', 'explorar', 'livre', 'juntos', 'puzzles equipe'],
  ['Outer Wilds', 'investigar explorar', 'livre', 'solo', 'puzzles historia'],
];
const motivosJogo = {
  'Blue Prince': 'desvendar os segredos de uma mansão cujos cômodos você escolhe',
  Minecraft: 'construir abrigos e experimentar com blocos',
  'The Sims 4': 'criar casas e inventar histórias para seus Sims',
  'LEGO Batman: The Videogame': 'combinar os trajes de Batman e Robin nos quebra-cabeças de Gotham',
  'The Legend of Zelda: Breath of the Wild': 'traçar seu caminho pelos santuários de Hyrule',
  'Cyberpunk 2077': 'escolher suas alianças e missões em Night City',
  'Resident Evil 4': 'equilibrar munição e ação para escapar do vilarejo',
  'Silent Hill 2': 'investigar os enigmas que a névoa esconde',
  'Alan Wake 2': 'cruzar pistas de Saga com a narrativa de Alan',
  'Alien: Isolation': 'improvisar esconderijos enquanto o xenomorfo caça',
  SOMA: 'investigar o que restou das consciências em uma base submarina',
  Outlast: 'atravessar corredores hostis guiando-se pela câmera',
  Phasmophobia: 'identificar fantasmas cruzando evidências paranormais',
  'Little Nightmares': 'usar o cenário para escapar dos habitantes da Bocarra',
  'Portal 2': 'resolver câmaras de teste conectando portais',
  'Stardew Valley': 'cultivar sua fazenda no ritmo das estações',
  'Elden Ring': 'aprender os padrões dos chefes das Terras Intermédias',
  Hades: 'experimentar dádivas divinas a cada fuga do submundo',
  'It Takes Two': 'dividir ferramentas e resolver obstáculos a dois',
  'Outer Wilds': 'decifrar um sistema solar que reinicia a cada ciclo',
};
const preferencias = {
  investigar: 'investigação',
  construir: 'construção',
  lutar: 'combate',
  sobreviver: 'sobrevivência',
  explorar: 'exploração',
  calmo: 'ritmo sem pressa',
  tenso: 'tensão constante',
  intenso: 'ação intensa',
  livre: 'ritmo livre',
  solo: 'jogo solo',
  juntos: 'jogar em companhia',
  puzzles: 'quebra-cabeças',
  liberdade: 'liberdade criativa',
  historia: 'uma boa história',
  desafio: 'desafio',
  equipe: 'trabalho em equipe',
};
const listaNatural = new Intl.ListFormat('pt-BR', { style: 'long', type: 'conjunction' });
const normalizar = (titulo) => titulo.trim().toLocaleLowerCase('pt-BR').normalize('NFC');
function recomendar(respostas, jogos) {
  for (const [chave, , opcoes] of perguntas) {
    if (!Object.hasOwn(opcoes, respostas[chave])) throw new Error('Resposta inválida: ' + chave);
  }
  const porTitulo = new Map(jogos.map((jogo) => [normalizar(jogo.titulo), jogo]));
  const pesos = [4, 2, 2, 3];
  const resultados = [];
  for (const [titulo, ...atributos] of perfis) {
    const jogo = porTitulo.get(normalizar(titulo));
    if (!jogo) continue;
    const companhia = respostas.companhia;
    if (companhia !== 'qualquer' && !atributos[2].split(' ').includes(companhia)) continue;
    let pontos = 0;
    const motivos = [];
    perguntas.forEach(([chave, , opcoes], i) => {
      if (atributos[i].split(' ').includes(respostas[chave])) {
        pontos += pesos[i];
        motivos.push(preferencias[respostas[chave]]);
      }
    });
    if (motivos.length)
      resultados.push({
        id: jogo.id,
        titulo: jogo.titulo,
        pontos,
        explicacao:
          'Para quem escolheu ' +
          listaNatural.format(motivos) +
          ', ' +
          titulo +
          ' permite ' +
          motivosJogo[titulo] +
          '.',
      });
  }
  return resultados
    .sort((a, b) => b.pontos - a.pontos || a.titulo.localeCompare(b.titulo, 'pt-BR'))
    .slice(0, 3);
}
export { perguntas, recomendar };
