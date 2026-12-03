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
        'monitoring' => 'Lo rápido que responde el sitio y si responde, medido en su propio servidor.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Tiempos de respuesta del servidor, Web Vitals de los visitantes y disponibilidad, por día, semana o mes.',
            'about' => '«Servidor» muestra cuánto tardan las peticiones, con las rutas y las consultas a la base de datos más lentas. «Visitantes» muestra los Web Vitals medidos en navegadores reales, sin cookies. «Disponibilidad» muestra cada comprobación y las incidencias recientes. Los tiempos del servidor se dan como p50, p75 y p95; los Web Vitals como p75, el valor con el que Google puntúa un sitio.',
            'steps' => [
                'Elija el periodo y, si solo necesita uno, el sitio, el idioma o el dispositivo.',
                'Mire las rutas y páginas más lentas: haga clic en una para ver el informe solo de ella.',
                'Abra una consulta lenta para ver su tiempo por día y las rutas en las que se ejecuta.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Direcciones que se abren cada minuto para ver si responden. La portada de cada sitio está aquí de forma automática.',
            'about' => 'Cada comprobación abre su dirección una vez por minuto. Una respuesta por debajo de 400 significa que funciona; un error, un tiempo de espera agotado o la falta de conexión es un fallo. Tras varios fallos seguidos, la comprobación pasa a caída: se abre una incidencia y se envía un aviso.',
            'steps' => [
                'Haga clic en «Añadir una comprobación» e introduzca la dirección completa de una página importante, como https://example.com/contacts.',
                'Defina quién recibe los avisos y tras cuántos fallos en los ajustes del módulo, en «Módulos».',
                'Vuelva más tarde para ver el estado, el tiempo de respuesta y el último error de cada comprobación.',
            ],
            'empty' => 'Las comprobaciones aparecen aquí cuando el módulo está en marcha: la portada de cada sitio se añade de forma automática.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Periodos en los que una dirección no respondió, con cuándo empezaron, cuándo terminaron y por qué.',
            'about' => 'Una incidencia se abre cuando una comprobación falla varias veces seguidas y se cierra con la primera respuesta correcta. Ambas cosas envían un aviso a los destinatarios fijados en los ajustes del módulo. Las incidencias solo las escriben las comprobaciones y no se pueden cambiar a mano.',
            'steps' => [
                'Lea el último error de una incidencia para ver por qué la dirección no respondió.',
                'Compruebe su duración y si está cerrada.',
            ],
            'empty' => 'Las incidencias aparecen aquí cuando una comprobación deja de recibir respuesta. Una lista vacía significa que ninguna dirección ha estado caída.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
