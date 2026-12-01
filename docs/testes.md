# Verificação da entrega

**Data da execução:** 30/11/2026, horário de Brasília. A aplicação foi executada em Linux com **Apache 2.4.68, PHP 8.2.32, MariaDB 11.8.9 e Chromium**. Também houve uma rodada com PHP 8.4.27 e seu servidor de desenvolvimento. As requisições usaram a pasta virtual `/redgamez/`, as rotas reais e um banco descartável importado do SQL do projeto. Os prints foram capturados nas telas da aplicação durante as operações.

| Fluxo | Verificação executada | Resultado |
|---|---|---|
| Origem e instalação | Extração do ZIP, alteração de uma cópia de PHP e comparação byte a byte. Importação em servidor que já tinha uma base de controle com o nome antigo. Alteração de um estoque na base nova e reimportação do instalador. | A cópia ficou editável. O registro de controle e o estoque alterado foram preservados. |
| Apache | Abertura de `/redgamez/` e verificação das restrições dos diretórios internos. | Home carregada. Os endereços diretos do SQL e da configuração responderam 403. |
| Acessos | Login real do cliente Evandro, dos dois admins e da gerente. Tentativa de abrir o painel sem sessão, área de usuários com gerente, cadastro público e logout. | Credenciais conferidas. Redirecionamento e separação de perfis funcionaram. |
| Capas e fichas | Inspeção das artes reunidas em uma folha de contato e abertura das 34 fichas. Conferência da imagem local carregada e dos destinos de trailer e gameplay em cada página. | 34 imagens presentes. A arte antiga de acesso antecipado de Hades II foi substituída. O canal do gameplay é identificado em cada ficha. |
| Filtros | Combinação de terror, PC, português, máximo de R$ 100 e menor preço. Aplicação adicional de classificação de 18 anos. Consultas separadas por 6 anos, mobile, abreviação GTA IV, limites mínimo e máximo e ordenação. | Sete jogos antes do filtro etário. Os preços vieram em ordem crescente e dentro do limite. |
| Quiz principal | Execução das 300 combinações com os títulos e IDs fornecidos pela própria loja. Conferência de até três resultados válidos, explicações com o nome do jogo e dois fluxos completos no navegador. | 15 títulos diferentes ficaram em primeiro. Investigação calma e puzzles deram Blue Prince. Construção livre em companhia deu Minecraft. |
| Quizzes de fã | Quatro respostas em cada quiz, repetidas com dois padrões de preferências. | Os dois quizzes geraram desfechos diferentes conforme as respostas. |
| Favoritos | Inclusão pelo quiz, logout, novo login, redução do preço no banco de teste e remoção pela lista. Inclusão iniciada sem login e concluída depois da autenticação. | A mesma conta recuperou a lista. A queda real apareceu e o item pôde ser removido. |
| Lucky Box | Giro, atualização da página, logout, nova sessão e repetição do POST por outra sessão da mesma conta. Tentativa de reutilizar cupom consumido. Simulação de virada semanal movendo o giro de teste para a semana anterior. | Um registro por cliente e semana. O percentual persistiu. O segundo uso foi recusado e a semana seguinte permitiu um novo giro. |
| Ofertas e total | Compra de GTA IV, adição de GTA V, retirada de GTA V e nova adição. Compra com cupom após o combo. Verificação do carrinho, linhas de pedido, banco e painel. Compra separada das campanhas diária e Black Friday vigentes na data do teste. | O desconto do combo entrou e saiu no GTA IV. Na execução dos prints, o bruto de R$ 179,89 caiu para R$ 139,94 pelo combo e para R$ 125,95 com o cupom de 10%. Dois GTA IV com um GTA V deram desconto em somente uma unidade. |
| Estoque e cancelamento | Compra simples de uma unidade e cancelamento pelo painel. Repetição com GTA V + GTA IV e cupom. Segundo envio do cancelamento. Falta de estoque no segundo jogo de outro pedido. | O estoque diminuiu e voltou ao valor inicial nos dois cenários. O cancelamento repetido não duplicou a devolução. A falha no segundo jogo não gravou pedido e preservou o cupom. |
| Avaliações | Tentativa de avaliar sem compra, edição de avaliação de um jogo comprado, confirmação de pagamento pelo painel, avaliação e posterior cancelamento da única compra daquele jogo. | A conta só pôde avaliar com pedido válido. Após o cancelamento, a avaliação deixou de aparecer. As avaliações pré-carregadas mostram a identificação de teste. |
| Cinco CRUDs | Criação, consulta, edição e exclusão de cliente, usuário, categoria, jogo e pedido. O jogo de teste recebeu um PNG pelo formulário de upload. | Operações concluídas. O upload foi salvo e a imagem de teste foi removida ao excluir o jogo. |
| Tela e navegação | Abertura da home nas larguras de 320, 390, 768 e 1440 pixels. Inspeção visual dos recortes desktop e celular. Abertura de comunidade, dashboard e relatório. | A home não apresentou rolagem horizontal nessas larguras. No celular, a arte exibe a personagem e a moto, com o texto apoiado no degradê inferior. |

## Revisão da interface e da comunidade

- Importamos o SQL do ZIP anterior em uma base de teste, salvamos um favorito e alteramos o estoque. Depois de duas importações do novo SQL, conferimos os pedidos, a senha, o favorito e o estoque. O cliente manteve o ID e passou a usar `evandro@gmail.com`. A base ficou com 68 comentários de demonstração.
- Abrimos os 34 jogos como visitante. Cada ficha mostrou duas opiniões fictícias identificadas. A publicação como visitante exigiu login. Em Blue Prince, Evandro publicou, editou a mesma opinião e saiu. O texto editado ficou visível em uma sessão pública, sem selo de compra.
- Conferimos a home, as ofertas, a ficha de Blue Prince, a comunidade, os quizzes, o login e o carrinho nas larguras de 320, 390 e 1440 pixels. Nenhuma dessas telas apresentou rolagem horizontal. No painel a 390 pixels, abrimos o menu e navegamos até Pedidos.
- Conferimos no navegador os títulos da home e das campanhas, os rótulos de gênero e plataforma, as imagens das ofertas e o atalho da Lucky Box. Os arquivos de PHP, HTML das views, CSS, JavaScript e SQL passaram por uma revisão dos comentários no código.

## Operações simultâneas

Oito processos tentaram girar a Lucky Box para a mesma conta e semana. O banco manteve um único giro. Em seguida, duas compras disputaram o mesmo cupom. Apenas uma foi concluída. Quatro processos cancelaram esse pedido ao mesmo tempo e a contagem final dos dois jogos voltou exatamente ao estoque anterior.

## Conferência no computador da apresentação

A execução em Windows com o seu XAMPP e a importação pela interface gráfica da sua versão do phpMyAdmin dependem do seu PC. Depois de instalar, abra a home, entre como cliente e confira se os vídeos externos abrem na rede que será usada para a gravação. A verificação dos vídeos cobriu título, canal e destino dos links. A reprodução integral dos vídeos não fez parte do teste.

As imagens do relatório registram compras feitas no banco descartável. A carga entregue começa com oito pedidos de demonstração e com a Lucky Box disponível para o primeiro giro da semana.
