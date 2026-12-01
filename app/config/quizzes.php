<?php
return [
    'cyberpunk' => [
        'titulo' => 'Qual personagem de Cyberpunk 2077 você é?',
        'perguntas' => [
            [
                'Night City te deve um favor. O que você pede?',
                [
                    'judy' => 'Uma oficina só minha',
                    'johnny' => 'Um palco sem censura',
                    'panam' => 'Um carro para buscar minha gente',
                ],
            ],
            [
                'Um amigo some depois de uma missão. Seu primeiro passo?',
                [
                    'panam' => 'Juntar o grupo e pegar a estrada',
                    'judy' => 'Rever as gravações procurando pistas',
                    'johnny' => 'Ir direto cobrar quem sabe de algo',
                ],
            ],
            [
                'Sua noite livre tem qual trilha?',
                [
                    'johnny' => 'Guitarras no volume máximo',
                    'panam' => 'Rádio no carro durante a viagem',
                    'judy' => 'Fones enquanto mexo num projeto',
                ],
            ],
            [
                'O que faz você mudar de lado?',
                [
                    'judy' => 'Descobrir que alguém foi usado',
                    'johnny' => 'Ver uma corporação mandando em tudo',
                    'panam' => 'Alguém abandonar a equipe',
                ],
            ],
        ],
        'resultados' => [
            'judy' => [
                'Judy Alvarez',
                'Você prefere observar, criar e cuidar de quem confia em você. Na oficina de Judy, já teria um projeto pela metade e alguém para ajudar.',
            ],
            'johnny' => [
                'Johnny Silverhand',
                'Você faz barulho quando tentam decidir por você. Em Night City, sua mensagem chegaria primeiro pelo amplificador.',
            ],
            'panam' => [
                'Panam Palmer',
                'Você escolhe a estrada e leva os seus junto. Para você, lealdade se mede por quem aparece na hora apertada.',
            ],
        ],
    ],
    'lucia' => [
        'titulo' => 'A Lucia te namoraria na vida real?',
        'perguntas' => [
            [
                'Vocês marcaram de sair e caiu um temporal. Você…',
                [
                    'par' => 'Propõe um plano B e pergunta se ela topa',
                    'amizade' => 'Transforma a noite em chamada com a turma',
                    'solo' => 'Vai fazer outra coisa por conta própria',
                ],
            ],
            [
                'Ela te conta um sonho de largar tudo e viajar. O que você responde?',
                [
                    'solo' => 'Meu roteiro é outro',
                    'par' => 'Qual seria a primeira parada?',
                    'amizade' => 'Conheço alguém que daria ótimas dicas',
                ],
            ],
            [
                'Qual seria seu primeiro presente?',
                [
                    'amizade' => 'Uma lembrança da piada do grupo',
                    'solo' => 'Um vale para cada um escolher o seu',
                    'par' => 'Algo que ela comentou sem perceber',
                ],
            ],
            [
                'Domingo sem compromisso combina com…',
                [
                    'par' => 'Um café demorado a dois',
                    'amizade' => 'Churrasco com os amigos',
                    'solo' => 'Tempo para meus próprios projetos',
                ],
            ],
        ],
        'resultados' => [
            'par' => [
                'Ela marcaria um segundo encontro',
                'Você aparece, escuta e deixa espaço para ela escolher. Nessa versão de fã, Lucia já estaria sugerindo o próximo rolê.',
            ],
            'amizade' => [
                'Parceria de rolê',
                'Vocês têm química para rir e confiar um no outro. O desfecho deste quiz é amizade com cadeira garantida no grupo.',
            ],
            'solo' => [
                'Cada um na sua estrada',
                'Sua independência falou mais alto. Nesse encontro imaginário, vocês terminariam a noite com planos diferentes.',
            ],
        ],
    ],
];
