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
        'monitoring' => 'Quanto velocemente risponde il sito e se risponde, misurato sul tuo server.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Tempi di risposta del server, Web Vitals dei visitatori e disponibilità, per giorno, settimana o mese.',
            'about' => '«Server» mostra quanto durano le richieste, con le route e le query al database più lente. «Visitatori» mostra i Web Vitals misurati nei browser reali, senza cookie. «Disponibilità» mostra ogni controllo e gli incidenti recenti. I tempi del server sono indicati come p50, p75 e p95; i Web Vitals al p75, il valore con cui Google valuta un sito.',
            'steps' => [
                'Scegli il periodo e, se ti serve solo uno, il sito, la lingua o il dispositivo.',
                'Guarda le route e le pagine più lente: clicca su una per vedere il report solo per quella.',
                'Apri una query lenta per vedere il suo tempo giorno per giorno e le route in cui viene eseguita.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Indirizzi aperti ogni minuto per verificare che rispondano. La home page di ogni sito è già qui.',
            'about' => 'Ogni controllo apre il suo indirizzo una volta al minuto. Una risposta sotto 400 significa che è attivo; un errore, un timeout o l’assenza di connessione sono un fallimento. Dopo alcuni fallimenti di fila il controllo risulta giù: si apre un incidente e parte un avviso.',
            'steps' => [
                'Clicca «Aggiungi un controllo» e inserisci l’indirizzo completo di una pagina importante, come https://example.com/contacts.',
                'Imposta chi riceve gli avvisi e dopo quanti fallimenti nelle impostazioni del modulo, in «Moduli».',
                'Torna qui per vedere lo stato, il tempo di risposta e l’ultimo errore di ogni controllo.',
            ],
            'empty' => 'I controlli compaiono qui appena il modulo è in funzione: la home page di ogni sito viene aggiunta da sola.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'I periodi in cui un indirizzo non ha risposto, con inizio, fine e motivo.',
            'about' => 'Un incidente si apre quando un controllo fallisce più volte di fila e si chiude alla prima risposta buona. Entrambi inviano un avviso ai destinatari impostati nelle impostazioni del modulo. Gli incidenti vengono registrati solo dai controlli e non si possono modificare a mano.',
            'steps' => [
                'Leggi l’ultimo errore di un incidente per capire perché l’indirizzo non ha risposto.',
                'Controlla la sua durata e se è chiuso.',
            ],
            'empty' => 'Gli incidenti compaiono qui quando un controllo smette di ricevere risposta. Un elenco vuoto significa che nessun indirizzo è stato giù.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
