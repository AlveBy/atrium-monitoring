<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the monitoring's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/monitoring',

    'groups' => [
        'monitoring' => 'How fast the site answers and whether it answers at all, measured on your own server.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Server response times, visitors\' Web Vitals and uptime, by day, week or month.',
            'about' => 'Server shows how long requests take, with the slowest routes and database queries. Visitors shows the Web Vitals measured in real browsers, without cookies. Uptime shows each check and the recent incidents. Server times are given as p50, p75 and p95; Web Vitals at p75, the value Google rates a site by.',
            'steps' => [
                'Choose the period, and the site, language or device if you need only one.',
                'Look at the slowest routes and pages: click one to see the report for it alone.',
                'Open a slow query to see its time by day and the routes it runs on.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Addresses opened every minute to see that they answer. The front page of each site is here by itself.',
            'about' => 'Each check opens its address once a minute. An answer below 400 is up; an error, a timeout or no connection is a failure. After a few failures in a row the check is down: an incident is opened and an alert goes out.',
            'steps' => [
                'Click Add a check and enter the full address of an important page, such as https://example.com/contacts.',
                'Set who gets the alerts and after how many failures in the module\'s settings, under Modules.',
                'Come back to see the status, the response time and the last error of each check.',
            ],
            'empty' => 'Checks appear here once the module runs: the front page of each site is added by itself.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Stretches of time an address did not answer, with when they started, ended and why.',
            'about' => 'An incident opens when a check fails several times in a row and closes with the first good answer. Both send an alert to the recipients set in the module\'s settings. Incidents are written by the checks only and cannot be changed by hand.',
            'steps' => [
                'Read the last error of an incident to see why the address did not answer.',
                'Check its duration and whether it is closed.',
            ],
            'empty' => 'Incidents appear here when a check stops getting an answer. An empty list means no address has been down.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
