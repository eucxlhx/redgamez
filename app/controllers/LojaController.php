<?php

class LojaController extends Controller
{
    public function index(): void
    {
        $modelo = new Game();
        $filtros = [];
        foreach (['buscar', 'categoria', 'plataforma', 'idade', 'idioma', 'min', 'max', 'ordem'] as $campo) {
            $filtros[$campo] = is_string($_GET[$campo] ?? '') ? trim($_GET[$campo] ?? '') : '';
        }
        $lista = $modelo->catalogo($filtros);
        $total = count($lista);
        $paginas = max(1, (int) ceil($total / JOGOS_POR_PAGINA));
        $pagina = min($paginas, max(1, (int) ($_GET['pagina'] ?? 1)));
        $games = array_slice($lista, ($pagina - 1) * JOGOS_POR_PAGINA, JOGOS_POR_PAGINA);
        $categorias = (new Categoria())->listarCategorias();
        $home = !array_filter($filtros, 'strlen') && $pagina === 1;
        $this->view(
            'loja/index',
            compact('games', 'total', 'pagina', 'paginas', 'filtros', 'categorias', 'home') + [
                'titulo' => 'Loja',
                'campanhas' => $home ? $modelo->jogosEmOferta() : [],
            ],
        );
    }

    public function jogo(int $id): void
    {
        $game = (new Game())->buscarGamePorId($id);
        if (!$game) {
            http_response_code(404);
            require __DIR__ . '/../views/erros/404.php';
            return;
        }
        $conta = new Interacao();
        $cliente = (int) (Auth::cliente()['id'] ?? 0);
        $curadoria = require __DIR__.'/../config/gameplays.php';
        $this->view('loja/jogo', [
            'titulo' => $game['titulo'],
            'game' => $game,
            'outroGameplay' => $curadoria[$game['codigo'] ?? ''] ?? null,
            'comentarios' => $conta->comentarios($id),
            'avaliacoes' => $conta->avaliacoes($id),
            'podeAvaliar' => $cliente && $conta->comprou($cliente, $id),
            'salvo' => $cliente && in_array($id, array_column($conta->favoritos($cliente), 'id')),
        ]);
    }

    public function desejos(): void
    {
        Auth::exigirCliente();
        $this->view('loja/desejos', [
            'titulo' => 'Lista de desejos',
            'games' => (new Interacao())->favoritos(Auth::cliente()['id']),
        ]);
    }

    public function favorito(int $id): void
    {
        if (!Auth::cliente() && ($_POST['acao'] ?? '') === 'salvar') {
            $_SESSION['favorito_pendente'] = $id;
        }
        Auth::exigirCliente();
        $game = (new Game())->buscarGamePorId($id);
        if ($game) {
            (new Interacao())->favorito(Auth::cliente()['id'], $game, ($_POST['acao'] ?? '') === 'salvar');
        }
        $this->redirecionar(($_POST['voltar'] ?? '') === 'jogo' ? 'jogo/' . $id : 'desejos');
    }

    public function comentar(int $id): void
    {
        Auth::exigirCliente();
        $texto = is_string($_POST['texto'] ?? null) ? trim($_POST['texto']) : '';
        if ($texto !== '' && mb_strlen($texto) <= 700 && (new Game())->buscarGamePorId($id)) {
            (new Interacao())->comentar(Auth::cliente()['id'], $id, $texto);
            $this->flash('success', 'Sua opinião foi publicada.');
        } else {
            $this->flash('warning', 'Escreva uma opinião de até 700 caracteres.');
        }
        header('Location: ' . url('jogo/' . $id) . '#conversa');
        exit;
    }

    public function avaliar(int $id): void
    {
        Auth::exigirCliente();
        $ok = (new Interacao())->avaliar(
            Auth::cliente()['id'],
            $id,
            (int) ($_POST['nota'] ?? 0),
            $this->campo('comentario'),
        );
        $this->flash(
            $ok ? 'success' : 'warning',
            $ok ? 'Avaliação salva.' : 'Confira a compra, a nota e o comentário.',
        );
        $this->redirecionar('jogo/' . $id);
    }

    public function ofertas(): void
    {
        $cliente = Auth::cliente();
        $this->view('loja/ofertas', [
            'titulo' => 'Ofertas',
            'campanhas' => (new Game())->jogosEmOferta(),
            'giro' => $cliente ? (new LuckyBox())->atual($cliente['id']) : null,
        ]);
    }

    public function girar(): void
    {
        Auth::exigirCliente();
        (new LuckyBox())->girar(Auth::cliente()['id']);
        $this->redirecionar('ofertas');
    }
}
