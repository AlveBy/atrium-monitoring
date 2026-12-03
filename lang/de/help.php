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
        'monitoring' => 'Wie schnell die Website antwortet und ob sie überhaupt antwortet, gemessen auf Ihrem eigenen Server.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Antwortzeiten des Servers, Web Vitals der Besucher und Erreichbarkeit, nach Tag, Woche oder Monat.',
            'about' => '„Server“ zeigt, wie lange Anfragen dauern, mit den langsamsten Routen und Datenbankabfragen. „Besucher“ zeigt die Web Vitals, gemessen in echten Browsern, ohne Cookies. „Erreichbarkeit“ zeigt jede Prüfung und die letzten Vorfälle. Serverzeiten werden als p50, p75 und p95 angegeben, Web Vitals als p75, der Wert, nach dem Google eine Website bewertet.',
            'steps' => [
                'Wählen Sie den Zeitraum und, falls Sie nur eines brauchen, die Website, die Sprache oder das Gerät.',
                'Sehen Sie sich die langsamsten Routen und Seiten an: Klicken Sie auf eine, um den Bericht nur für sie zu sehen.',
                'Öffnen Sie eine langsame Abfrage, um ihre Zeit nach Tagen und die Routen zu sehen, in denen sie läuft.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Adressen, die jede Minute aufgerufen werden, um zu sehen, ob sie antworten. Die Startseite jeder Website steht von selbst hier.',
            'about' => 'Jede Prüfung ruft ihre Adresse einmal pro Minute auf. Eine Antwort unter 400 gilt als erreichbar; ein Fehler, eine Zeitüberschreitung oder keine Verbindung ist ein Fehlschlag. Nach einigen Fehlschlägen in Folge gilt die Prüfung als ausgefallen: Ein Vorfall wird eröffnet und eine Benachrichtigung verschickt.',
            'steps' => [
                'Klicken Sie auf „Prüfung hinzufügen“ und geben Sie die vollständige Adresse einer wichtigen Seite ein, etwa https://example.com/contacts.',
                'Legen Sie in den Einstellungen des Moduls unter „Module“ fest, wer die Benachrichtigungen erhält und nach wie vielen Fehlschlägen.',
                'Schauen Sie später wieder vorbei, um Status, Antwortzeit und letzten Fehler jeder Prüfung zu sehen.',
            ],
            'empty' => 'Prüfungen erscheinen hier, sobald das Modul läuft: Die Startseite jeder Website wird von selbst hinzugefügt.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Zeiträume, in denen eine Adresse nicht antwortete, mit Beginn, Ende und Ursache.',
            'about' => 'Ein Vorfall wird eröffnet, wenn eine Prüfung mehrmals hintereinander fehlschlägt, und mit der ersten guten Antwort geschlossen. Beides schickt eine Benachrichtigung an die in den Einstellungen des Moduls festgelegten Empfänger. Vorfälle werden nur von den Prüfungen geschrieben und lassen sich nicht von Hand ändern.',
            'steps' => [
                'Lesen Sie den letzten Fehler eines Vorfalls, um zu sehen, warum die Adresse nicht antwortete.',
                'Prüfen Sie seine Dauer und ob er geschlossen ist.',
            ],
            'empty' => 'Vorfälle erscheinen hier, wenn eine Prüfung keine Antwort mehr bekommt. Eine leere Liste heißt, dass keine Adresse ausgefallen ist.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
