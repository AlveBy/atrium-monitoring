<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the monitoring's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/monitoring',

    'groups' => [
        'monitoring' => 'Com que rapidez o site responde e se ele responde, medido no seu próprio servidor.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Tempos de resposta do servidor, Web Vitals dos visitantes e disponibilidade, por dia, semana ou mês.',
            'about' => '“Servidor” mostra quanto tempo as requisições levam, com as rotas e as consultas ao banco de dados mais lentas. “Visitantes” mostra os Web Vitals medidos em navegadores reais, sem cookies. “Disponibilidade” mostra cada verificação e os incidentes recentes. Os tempos do servidor aparecem como p50, p75 e p95; os Web Vitals no p75, o valor pelo qual o Google avalia um site.',
            'steps' => [
                'Escolha o período e, se precisar de um só, o site, o idioma ou o dispositivo.',
                'Veja as rotas e páginas mais lentas: clique em uma para ver o relatório só dela.',
                'Abra uma consulta lenta para ver o tempo dela por dia e as rotas em que ela roda.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Endereços abertos a cada minuto para ver se respondem. A página inicial de cada site já está aqui.',
            'about' => 'Cada verificação abre o seu endereço uma vez por minuto. Uma resposta abaixo de 400 significa no ar; um erro, um tempo esgotado ou a falta de conexão é uma falha. Depois de algumas falhas seguidas, a verificação fica fora do ar: um incidente é aberto e um alerta é enviado.',
            'steps' => [
                'Clique em “Adicionar verificação” e digite o endereço completo de uma página importante, como https://example.com/contacts.',
                'Defina quem recebe os alertas e depois de quantas falhas nas configurações do módulo, em “Módulos”.',
                'Volte para ver o status, o tempo de resposta e o último erro de cada verificação.',
            ],
            'empty' => 'As verificações aparecem aqui assim que o módulo começa a funcionar: a página inicial de cada site é adicionada sozinha.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Períodos em que um endereço não respondeu, com quando começaram, terminaram e por quê.',
            'about' => 'Um incidente se abre quando uma verificação falha várias vezes seguidas e se fecha com a primeira resposta boa. Ambos enviam um alerta aos destinatários definidos nas configurações do módulo. Os incidentes são registrados apenas pelas verificações e não podem ser alterados à mão.',
            'steps' => [
                'Leia o último erro de um incidente para ver por que o endereço não respondeu.',
                'Confira a duração dele e se já está fechado.',
            ],
            'empty' => 'Os incidentes aparecem aqui quando uma verificação deixa de receber resposta. Uma lista vazia significa que nenhum endereço ficou fora do ar.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
