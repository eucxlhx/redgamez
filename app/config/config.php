<?php

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'redgamez');

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

define('JOGOS_POR_PAGINA', 12);
define('MAX_TENTATIVAS_LOGIN', 5);
define('MINUTOS_BLOQUEIO', 15);
define('PASTA_IMAGENS', __DIR__ . '/../../public/imagens/games/');
define('TAMANHO_MAX_IMAGEM', 2 * 1024 * 1024);  

date_default_timezone_set('America/Sao_Paulo');
