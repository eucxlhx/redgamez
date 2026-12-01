# RedGamez

**Relatório da disciplina de Programação Web**

| Identificação | Dados |
|---|---|
| Projeto | RedGamez, loja de jogos e central de comunidade |
| Integrante | Maria Fernanda Bicalho Veloso |
| Tema | Comércio eletrônico de jogos para PC, consoles e dispositivos móveis |
| Repositório do trabalho | [github.com/eucxlhx/redgamez](https://github.com/eucxlhx/redgamez) |

![Página inicial da RedGamez](docs/prints/01-home.png)

## Objetivo e experiência de uso

A RedGamez permite encontrar um jogo a partir de preferências pessoais ou filtros, acompanhar seu preço, montar um carrinho e registrar uma compra. O cliente consulta seus pedidos e avalia os jogos comprados. A equipe administra contas, catálogo, estoque e vendas pelo painel.

Esta versão amplia a loja PHP do projeto anterior. Mantém a estrutura MVC, os cinco cadastros e o histórico de pedidos de demonstração. A instalação usa diretório, banco e cookie de sessão próprios. A aplicação acadêmica simula o fechamento de pedidos por Pix, cartão ou boleto.

## Instalação e execução

1. Extraia o ZIP e copie a pasta **redgamez** para `C:\xampp\htdocs\`. O arquivo principal deve estar em `C:\xampp\htdocs\redgamez\index.php`.
2. No XAMPP, inicie **Apache** e **MySQL**.
3. Em [phpMyAdmin](http://localhost/phpmyadmin/), abra **Início → Importar**, selecione `C:\xampp\htdocs\redgamez\database\redgamez.sql` e execute a importação. Use a conta local com permissão para criar o banco, as tabelas e a rotina temporária de instalação. A instalação padrão do XAMPP usa `root` sem senha.
4. Acesse a [loja](http://localhost/redgamez/) ou o [login administrativo](http://localhost/redgamez/index.php?url=admin/login). Se o banco tiver senha, ajuste `app/config/config.php`.

O SQL inicializa um banco vazio chamado `redgamez`. Ao atualizar a edição anterior da RedGamez, o instalador acrescenta as opiniões da comunidade e atualiza o e-mail do cliente de teste. Pedidos, senhas, favoritos e estoques existentes são preservados. A loja antiga pode ser aberta em paralelo. O banner, a fonte, a logo, as capas e os quizzes acompanham o ZIP. Apenas vídeos e fontes editoriais externas precisam de internet.

[Guia curto de instalação no Windows](INSTALAR-WINDOWS.md) · [Testes executados](docs/testes.md) · [Roteiro do vídeo](docs/video-2-minutos.md)

## Acessos de demonstração

| Área | Perfil e nome | E-mail | Senha |
|---|---|---|---|
| Loja | Cliente Evandro | `evandro@gmail.com` | `123456` |
| Painel | Administrador Evandro | `evandro@gmail.com` | `admin123` |
| Painel | Administrador | `admin@gamestock.com` | `admin123` |
| Painel | Gerente Camila Rocha | `gerente@gamestock.com` | `gerente123` |

Evandro usa o mesmo e-mail nas duas áreas. O login da loja e o do painel consultam tabelas separadas, com senhas e permissões próprias.

## Tecnologias e organização

- PHP 8, programação orientada a objetos e MVC. O projeto usa PDO e prepared statements na comunicação com MySQL/MariaDB.
- HTML, CSS e JavaScript nativos. O quiz de recomendação usa módulos JavaScript. A aplicação roda diretamente no Apache, sem compilação de frontend ou instalação de pacotes.
- InnoDB, chaves estrangeiras, restrições de unicidade e transações de estoque. O login usa sessões, `password_hash()` e `password_verify()`. Formulários POST incluem token CSRF.
- `index.php` recebe a requisição, inicia a sessão `REDGAMEZSESSID`, carrega as classes e chama `Router`. As rotas de `app/routes.php` associam endereço e método HTTP a um controlador. O controlador chama os modelos e entrega os dados a uma view.

| Caminho | Responsabilidade |
|---|---|
| `app/config/` | Conexão, limites e perguntas dos quizzes de fã |
| `app/core/` | Roteamento, PDO, classe base de modelo, renderização, sessão, CSRF e upload |
| `app/models/` | Entidades e regras de catálogo, preço, pedidos, cupons, avaliações e desejos |
| `app/controllers/` | Fluxos públicos, autenticação e painel |
| `app/views/` | Layouts e telas de loja, comunidade, login e administração |
| `public/` | CSS, JavaScript, tipo de letra local, identidade visual e capas |
| `database/redgamez.sql` | Instalação e dados de demonstração |
| `docs/` | Diagramas, prints, fontes, testes e roteiro do vídeo |

## Catálogo e comunidade

O catálogo inicial contém **34 títulos, dos quais 10 são de terror**. Foram mantidos jogos da origem, ajustados os nomes e associados arquivos de capa a cada edição. Entre os títulos estão **The Legend of Zelda: Breath of the Wild**, **LEGO Batman: The Videogame**, **Minecraft**, **The Sims 4** (jogo base gratuito), **Blue Prince**, **Cyberpunk 2077**, **GTA V Enhanced** e **GTA IV: The Complete Edition**. Resident Evil 4, Silent Hill 2 e Dead Space usam os remakes descritos nas fichas.

Na vitrine, a busca por nome combina plataforma da edição oferecida, gênero, classificação brasileira, idioma e preço mínimo ou máximo. O preço filtrado leva em conta a oferta unitária pública vigente. A ordenação aceita nome, menor preço, maior preço ou unidades vendidas em pedidos confirmados. A paginação preserva os filtros. Quando a fonte não informa a classificação brasileira, a ficha indica **Não informada**. O filtro de idioma indica suporte no jogo e inclui texto ou legendas.

Cada ficha reúne capa, descrição, plataforma, classificação, idiomas, estoque, compra, favorito, trailer e vídeos na seção **Quem já jogou**. Os links identificam os canais, como Cellbit VODS e Northernlion em Blue Prince, ou Lives do alanzoka e theRadBrad em Cyberpunk 2077. O preço de vitrine fica salvo ao favoritar e é comparado ao preço atual na lista de desejos. A avaliação aceita nota de 1 a 5 e comentário. O sistema verifica pedidos pagos, enviados ou entregues da conta para aquele jogo ao gravar e ao exibir a avaliação. As duas avaliações pré-carregadas são identificadas como **Dados de teste**.

Na seção **Opiniões de quem joga**, visitantes leem os comentários e clientes conectados podem publicar ou editar uma opinião por jogo. Os 34 jogos iniciais têm duas opiniões fictícias específicas sobre o título. Os perfis de demonstração são identificados na própria ficha. As avaliações de compradores continuam em uma seção independente.

A **Central de Comunidade** apresenta o calendário de lançamentos, o recorte manual da Steam e a cobertura do The Game Awards, com fonte, ano e data. O ranking **Mais vendidos na RedGamez** é recalculado a partir das unidades nos pedidos pagos, enviados e entregues. O conteúdo editorial pode citar títulos fora do catálogo. Baldur’s Gate 3 e Elden Ring integram a seleção de RPGs com histórico de alto número de jogadores simultâneos na Steam. [SteamDB](https://steamdb.info/charts/?category=2&sort=peak)

[Fontes de todas as capas, trailers e gameplays](docs/midias.md) · [Steam Charts](https://store.steampowered.com/charts/mostplayed) · [The Game Awards](https://thegameawards.com/categories) · [Calendário de lançamentos](https://www.gamesradar.com/video-game-release-dates/)

## Como o quiz recomenda

O controlador lê do banco os IDs, títulos e links dos jogos com estoque. O módulo `public/js/recomendador.js` cruza esses dados com 20 perfis editoriais. Objetivo vale quatro pontos, atrativo vale três, ritmo e companhia valem dois cada. A preferência explícita por jogar só ou acompanhado elimina perfis incompatíveis. “Tanto faz” deixa as duas opções abertas. Empates se resolvem pelo título. O resultado mostra até três jogos, com uma frase que liga as escolhas à atividade concreta de cada título.

Para ver a diferença, combine investigação, ritmo calmo, jogo solo e quebra-cabeças. **Blue Prince** aparece em primeiro pela investigação dos cômodos da mansão. Troque para construção, ritmo livre, companhia e liberdade criativa. **Minecraft** passa à frente. Cada resultado abre a ficha ou salva o jogo nos desejos. Os quizzes de fã de **Cyberpunk 2077** e **Lucia** têm quatro perguntas próprias e três resultados cada. A resposta mais frequente define o perfil. Em empate, vence o primeiro perfil escolhido entre os empatados.

[Módulo de recomendação que serviu de base](https://chatgpt.com/space/page_f8421e9e7b548191aebf0c5dd13afa8a)

## Preço, cupom e estoque

| Regra | Comportamento |
|---|---|
| Oferta do dia | Desconto de 20% em um título. O destaque alterna diariamente entre SOMA, Blue Prince e Outlast, no fuso de Brasília. |
| Black Friday | Cyberpunk 2077 recebe 25% da sexta-feira seguinte à quarta quinta-feira de novembro até a segunda-feira subsequente, inclusive. A campanha aparece durante esse intervalo. |
| Combo GTA | Cada unidade de GTA V dá 50% em uma unidade de GTA IV no mesmo pedido. Remover o GTA V elimina o benefício correspondente. |
| Lucky Box | Cada conta pode girar uma vez por semana, de segunda a domingo, no horário de Brasília. O percentual sorteado é 5%, 10%, 15% ou 20%. O cliente pode aplicar ou retirar o cupom no carrinho. |
| Acúmulo | Primeiro entram as promoções dos itens. Depois o cupom incide sobre o saldo. O cálculo usa centavos inteiros e rateia o cupom entre as linhas. |
| Consumo | O cupom é gravado como utilizado na mesma transação da compra. Pedido que falha preserva o cupom. Cancelar devolve as unidades ao estoque e mantém o cupom consumido. |
| Histórico | Cada linha guarda quantidade, preço original, campanha e descontos. O cabeçalho guarda o bruto, a promoção, o cupom, a taxa e o total. Alterações posteriores do catálogo preservam o valor registrado. |

**Exemplo do seed.** GTA V custa R$ 99,99 e GTA IV custa R$ 79,90. Com uma unidade de cada, o bruto é R$ 179,89 e o desconto no GTA IV é R$ 39,95. O total antes do cupom é R$ 139,94. Um cupom de 10% desconta R$ 13,99 e deixa o total em R$ 125,95.

## Área administrativa e requisitos acadêmicos

| CRUD | Operações disponíveis |
|---|---|
| Usuário | Listar, cadastrar, editar perfil ou senha e excluir integrantes da equipe. Acesso de administrador. |
| Cliente | Listar, buscar, cadastrar, editar e excluir clientes sem pedidos. Cadastro público cria perfil de cliente. |
| Categoria | Listar, cadastrar, editar e excluir gêneros sem jogos vinculados. |
| Game | Listar, cadastrar, editar metadados e preço, enviar uma capa e excluir um jogo sem vendas. Upload de JPG, PNG e WebP com validação de conteúdo e limite de 2 MB. |
| Pedido | Listar e consultar itens, lançar pelo painel, editar status ou pagamento, cancelar e excluir. Cancelamentos e exclusões devolvem estoque uma única vez. |

O painel também inclui dashboard, pedidos por status, estoque baixo, vendas mensais e relatório imprimível por período e status. O gerente cuida da operação da loja. A administração de usuários fica restrita ao administrador. A aplicação bloqueia o login por 15 minutos após cinco tentativas inválidas.

## Diagramas

**Diagrama de classes do domínio.** As setas de triângulo aberto indicam herança de `Model`. Os modelos compartilham a conexão de `Database`. `Pedido` coordena preço, cupom e estoque em uma transação. `Interacao` concentra as ações de desejos, comentários e avaliações.

![Classes do domínio](docs/diagramas/classes.png)

**Modelo do banco.** Um cliente possui pedidos, giros, desejos, comentários e avaliações. A tabela de comentários vincula a publicação ao jogo e aceita um apelido fictício nos exemplos de demonstração. Cada pedido pode conter vários jogos por meio de `itens_pedido`. As tabelas de desejos e avaliações têm chave composta por cliente e jogo. A unicidade de cliente e semana em `giros` também vale quando a mesma conta usa duas sessões.

![Modelo relacional](docs/diagramas/banco.png)

[Diagrama de classes editável](docs/diagramas/classes.dot) · [Modelo do banco editável](docs/diagramas/banco.dot) · [Definição integral das tabelas](database/redgamez.sql)

## Telas da versão entregue

| Descoberta | Compra | Administração |
|---|---|---|
| [Home no celular](docs/prints/02-mobile.png) | [Carrinho com combo e cupom](docs/prints/05-carrinho.png) | [Dashboard](docs/prints/07-painel.png) |
| [Resultado explicado do quiz](docs/prints/03-quiz-resultado.png) | [Histórico do cliente](docs/prints/06-meus-pedidos.png) | [Pedido e seus descontos](docs/prints/08-pedido-painel.png) |
| [Filtros combinados](docs/prints/04-filtros.png) | [Página de Blue Prince](docs/prints/10-jogo.png) | [Relatório de vendas](docs/prints/11-relatorio.png) |
| [Central de Comunidade](docs/prints/09-comunidade.png) | [Campanhas e Lucky Box](docs/prints/13-ofertas.png) | [Acesso à conta](docs/prints/14-login.png) |
| [Opiniões sobre Blue Prince](docs/prints/12-opinioes.png) | | |

![Indicações explicadas pelo quiz](docs/prints/03-quiz-resultado.png)

![Carrinho com descontos discriminados](docs/prints/05-carrinho.png)

A identidade visual inclui o [dragão em SVG](public/marca/dragao.svg), o [PNG transparente de 1024 × 1024](public/marca/dragao.png) e o [favicon multirresolução](public/marca/favicon.ico). O símbolo foi redesenhado em curvas vetoriais a partir do perfil circular do dragão enviado. O banner panorâmico da home é a imagem fornecida para a RedGamez.
