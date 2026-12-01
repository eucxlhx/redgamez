# RedGamez

| Projeto | Informações |
|---|---|
| Disciplina | Programação Web |
| Integrante | Maria Fernanda Bicalho Veloso |
| Tema | Loja de jogos digitais |
| Repositório | [github.com/eucxlhx/redgamez](https://github.com/eucxlhx/redgamez) |

![Página inicial da RedGamez](docs/prints/01-home.png)

## Descrição do sistema

A RedGamez reúne uma loja de jogos e uma área de comunidade. O catálogo inicial tem 34 títulos, incluindo 10 jogos de terror. Quem já sabe o que quer jogar pode pesquisar pelo nome ou combinar filtros. Quem está em dúvida pode responder ao quiz e receber até três indicações, cada uma acompanhada de uma explicação baseada nas respostas.

O cliente pode criar uma conta, salvar favoritos, comprar jogos e acompanhar seus pedidos. A equipe usa um painel separado para cadastrar produtos, atualizar o estoque, administrar pedidos e consultar vendas. O pagamento é simulado para fins acadêmicos.

## Tecnologias e estrutura

O sistema foi desenvolvido em PHP 8, com programação orientada a objetos e arquitetura MVC. A conexão com o banco relacional MySQL/MariaDB utiliza PDO. As páginas usam HTML e CSS, com JavaScript nos quizzes, na validação de formulários e nas interações da loja.

| Caminho | Função no projeto |
|---|---|
| `index.php` | Inicia a sessão, carrega as classes e encaminha a requisição ao roteador |
| `app/routes.php` | Associa cada rota ao método de um controlador |
| `app/models/` | Consulta e grava os dados e implementa regras de preço, estoque e pedidos |
| `app/views/` | Reúne as telas da loja, da comunidade e do painel |
| `app/controllers/` | Recebe os dados da requisição, chama os modelos e seleciona a tela |
| `app/config/` e `app/core/` | Guardam a configuração, a conexão PDO e os recursos de sessão, autenticação e roteamento |
| `public/` | Contém as capas, o banner, a marca, as folhas de estilo e os scripts |
| `database/redgamez.sql` | Cria o banco, as tabelas, os relacionamentos e os dados de teste |
| `docs/` | Contém diagramas, capturas de tela, fontes das mídias e registro dos testes |

## Funcionalidades da loja

- **Catálogo e busca.** A pesquisa por nome pode ser combinada com plataforma, gênero, idioma, classificação etária e faixa de preço. Por exemplo, é possível procurar jogos de terror para PC, em português, de até R$ 100, em ordem de menor preço.
- **Ficha do jogo.** Exibe capa, descrição, plataforma, idiomas, classificação, estoque, preço, trailer e links para gameplays de criadores.
- **Conta e lista de desejos.** O cadastro pede nome, e-mail, telefone e senha. Os favoritos ficam vinculados à conta. Se o preço cair, a lista mostra o valor registrado ao favoritar e o preço atual.
- **Carrinho e pedidos.** O cliente pode alterar quantidades, remover jogos, aplicar um cupom e consultar o total antes de finalizar a compra. O histórico apresenta os itens e os descontos do pedido.
- **Quizzes e comunidade.** O quiz “Qual jogo combina com você?” considera objetivo, ritmo, companhia e preferências de jogo. A central também reúne dois quizzes de fã, calendário de lançamentos, cobertura do The Game Awards e rankings. “Mais vendidos na RedGamez” usa os pedidos da loja. “Em alta na Steam” identifica a fonte externa e a data da seleção.
- **Comentários e avaliações.** Clientes conectados podem publicar ou editar uma opinião por jogo. Os comentários fictícios usados na demonstração são identificados. A avaliação com nota e selo de compra verificada depende do histórico de pedidos.

## Painel administrativo e CRUDs

O painel exige login da equipe. As cinco classes principais possuem operações de cadastro, consulta, edição e exclusão.

| Classe | Operações disponíveis |
|---|---|
| `Usuario` | Gerenciar as contas da equipe e definir o perfil de administrador ou gerente |
| `Cliente` | Consultar clientes, cadastrar contas, atualizar dados e excluir cadastros |
| `Categoria` | Cadastrar e editar gêneros, consultar categorias e excluir as que não possuem jogos vinculados |
| `Game` | Gerenciar título, categoria, preço, estoque, plataforma e demais informações da ficha, inclusive o upload da capa |
| `Pedido` | Lançar pedidos, consultar os itens, alterar status ou forma de pagamento, cancelar e excluir |

O dashboard apresenta vendas, pedidos por status e informações de estoque. O relatório de vendas permite consultar um período e filtrar por status. O gerenciamento dos usuários da equipe é restrito ao administrador.

## Regras de negócio

1. **Estoque.** A finalização do pedido verifica a quantidade disponível. A gravação do pedido e a baixa das unidades ocorrem na mesma transação. Se faltar estoque para um dos itens, a compra inteira é desfeita. Cancelar um pedido repõe as unidades uma única vez.
2. **Combo GTA.** Cada unidade de GTA V dá 50% de desconto em uma unidade de GTA IV no mesmo carrinho. Ao retirar o GTA V, o sistema recalcula o valor do GTA IV.
3. **Lucky Box.** Cada cliente pode girar a roleta uma vez por semana. O resultado fica salvo na conta. Ao usar o cupom, o percentual incide sobre o valor que já recebeu os descontos das promoções.
4. **Compra verificada.** A conta precisa ter um pedido pago, enviado ou entregue que contenha o jogo. Se a única compra válida for cancelada, a avaliação deixa de aparecer entre as verificadas.
5. **Autenticação.** As senhas são armazenadas com `password_hash()` e conferidas com `password_verify()`. A sessão identifica a conta conectada e os formulários de alteração usam token CSRF.

## Diagrama de classes

Os modelos compartilham a conexão PDO da classe base `Model`. Na compra, `Pedido` reúne os itens, aplica os descontos e atualiza o estoque. `Interacao` concentra favoritos, opiniões e avaliações.

![Diagrama de classes da RedGamez](docs/diagramas/classes.png)

## Modelo do banco de dados

Um cliente pode ter vários pedidos. A tabela `itens_pedido` relaciona cada pedido aos jogos comprados e guarda os valores usados naquela compra. Assim, uma alteração posterior no preço do catálogo preserva o histórico do pedido. As tabelas de favoritos, giros, comentários e avaliações vinculam essas interações às contas ou aos jogos correspondentes.

![Modelo relacional da RedGamez](docs/diagramas/banco.png)

[Consultar o script SQL completo](database/redgamez.sql)

## Instalação e execução no Windows

1. Instale o XAMPP com PHP 8 e inicie **Apache** e **MySQL** pelo painel de controle.
2. Baixe o projeto e extraia os arquivos. Se o GitHub criar uma pasta chamada `redgamez-main`, renomeie-a para `redgamez`.
3. Copie a pasta para `C:\xampp\htdocs`. Confira se o arquivo de entrada está em `C:\xampp\htdocs\redgamez\index.php`.
4. Abra o [phpMyAdmin](http://localhost/phpmyadmin/), clique em **Importar** e selecione `C:\xampp\htdocs\redgamez\database\redgamez.sql`. O script cria o banco `redgamez` e carrega os dados de teste.
5. Abra a [loja](http://localhost/redgamez/) ou o [painel administrativo](http://localhost/redgamez/index.php?url=admin/login).

A configuração padrão usa o usuário MySQL `root` com senha vazia. Caso a instalação local utilize outra senha, ajuste `DB_PASS` em `app/config/config.php`.

## Contas de teste

| Área | Perfil | E-mail | Senha |
|---|---|---|---|
| Loja | Cliente Evandro | `evandro@gmail.com` | `123456` |
| Painel | Administrador Evandro | `evandro@gmail.com` | `admin123` |
| Painel | Gerente Camila Rocha | `gerente@gamestock.com` | `gerente123` |

O cliente e o administrador Evandro usam o mesmo e-mail em cadastros separados. Para comprar, entre pela loja. Para alterar o status de um pedido ou consultar o relatório, entre pelo painel.

## Telas do sistema

### Resultado do quiz

![Resultado com os jogos indicados e os motivos de cada escolha](docs/prints/03-quiz-resultado.png)

### Ficha do jogo e opiniões da comunidade

![Ficha de Blue Prince](docs/prints/10-jogo.png)

![Opiniões sobre Blue Prince com os perfis de demonstração identificados](docs/prints/12-opinioes.png)

### Carrinho com descontos

![Carrinho com os valores do combo, do cupom e do total a pagar](docs/prints/05-carrinho.png)

### Dashboard administrativo

![Dashboard com vendas, pedidos e estoque](docs/prints/07-painel.png)

## Testes

Os testes incluíram compra e cancelamento com conferência do estoque, retirada e reaplicação do combo GTA, cálculo do cupom após a promoção e persistência do giro semanal da Lucky Box. Também foram verificados os cinco CRUDs, o upload de capa, os filtros combinados, os favoritos e a exigência de compra para avaliar um jogo.

No quiz principal, foram executadas 300 combinações de respostas. Investigação, ritmo calmo, jogo solo e puzzles colocaram Blue Prince em primeiro lugar. Construção, ritmo livre, companhia e liberdade criativa levaram a Minecraft. A interface também foi conferida em larguras de celular.

[Resultados detalhados dos testes](docs/testes.md) · [Guia de instalação no Windows](INSTALAR-WINDOWS.md) · [Fontes das mídias](docs/midias.md)
