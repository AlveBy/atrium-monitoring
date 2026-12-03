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
        'monitoring' => 'La rapidité avec laquelle le site répond, et s’il répond tout court, mesurée sur votre propre serveur.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Temps de réponse du serveur, Web Vitals des visiteurs et disponibilité, par jour, semaine ou mois.',
            'about' => '« Serveur » montre la durée des requêtes, avec les routes et les requêtes de base de données les plus lentes. « Visiteurs » montre les Web Vitals mesurés dans de vrais navigateurs, sans cookies. « Disponibilité » montre chaque vérification et les incidents récents. Les temps du serveur sont donnés en p50, p75 et p95 ; les Web Vitals en p75, la valeur sur laquelle Google note un site.',
            'steps' => [
                'Choisissez la période, et le site, la langue ou l’appareil si vous n’en voulez qu’un.',
                'Regardez les routes et les pages les plus lentes : cliquez sur l’une d’elles pour voir le rapport qui la concerne seule.',
                'Ouvrez une requête lente pour voir sa durée par jour et les routes où elle s’exécute.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Des adresses ouvertes chaque minute pour vérifier qu’elles répondent. La page d’accueil de chaque site y figure d’office.',
            'about' => 'Chaque vérification ouvre son adresse une fois par minute. Une réponse inférieure à 400 signifie que l’adresse est disponible ; une erreur, un délai dépassé ou une absence de connexion est un échec. Après quelques échecs consécutifs, la vérification passe à l’état indisponible : un incident est ouvert et une alerte est envoyée.',
            'steps' => [
                'Cliquez sur « Ajouter une vérification » et saisissez l’adresse complète d’une page importante, comme https://example.com/contacts.',
                'Indiquez dans les réglages du module, sous « Modules », qui reçoit les alertes et après combien d’échecs.',
                'Revenez plus tard pour voir l’état, le temps de réponse et la dernière erreur de chaque vérification.',
            ],
            'empty' => 'Les vérifications apparaissent ici dès que le module fonctionne : la page d’accueil de chaque site est ajoutée d’office.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Les périodes pendant lesquelles une adresse n’a pas répondu, avec leur début, leur fin et leur cause.',
            'about' => 'Un incident s’ouvre quand une vérification échoue plusieurs fois de suite et se ferme à la première bonne réponse. Dans les deux cas, une alerte part aux destinataires fixés dans les réglages du module. Les incidents ne sont écrits que par les vérifications et ne peuvent pas être modifiés à la main.',
            'steps' => [
                'Lisez la dernière erreur d’un incident pour comprendre pourquoi l’adresse n’a pas répondu.',
                'Vérifiez sa durée et s’il est clos.',
            ],
            'empty' => 'Les incidents apparaissent ici quand une vérification ne reçoit plus de réponse. Une liste vide signifie qu’aucune adresse n’a été indisponible.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
