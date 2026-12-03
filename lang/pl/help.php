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
        'monitoring' => 'Jak szybko witryna odpowiada i czy w ogóle odpowiada, mierzone na Twoim własnym serwerze.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Czasy odpowiedzi serwera, Web Vitals odwiedzających i dostępność, według dnia, tygodnia lub miesiąca.',
            'about' => '„Serwer” pokazuje, ile trwają żądania, z najwolniejszymi trasami i zapytaniami do bazy danych. „Odwiedzający” pokazuje Web Vitals zmierzone w prawdziwych przeglądarkach, bez plików cookie. „Dostępność” pokazuje każde sprawdzenie i ostatnie incydenty. Czasy serwera podawane są jako p50, p75 i p95; Web Vitals jako p75, czyli wartość, według której Google ocenia witrynę.',
            'steps' => [
                'Wybierz okres oraz, jeśli potrzebujesz tylko jednego, witrynę, język lub urządzenie.',
                'Spójrz na najwolniejsze trasy i strony: kliknij jedną, aby zobaczyć raport tylko dla niej.',
                'Otwórz wolne zapytanie, aby zobaczyć jego czas według dni i trasy, na których jest wykonywane.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Adresy otwierane co minutę, aby sprawdzić, czy odpowiadają. Strona główna każdej witryny jest tu automatycznie.',
            'about' => 'Każde sprawdzenie otwiera swój adres raz na minutę. Odpowiedź poniżej 400 oznacza, że adres działa; błąd, przekroczenie czasu lub brak połączenia to niepowodzenie. Po kilku niepowodzeniach z rzędu sprawdzenie uznaje adres za niedostępny: otwierany jest incydent i wysyłany alert.',
            'steps' => [
                'Kliknij „Dodaj sprawdzenie” i wpisz pełny adres ważnej strony, na przykład https://example.com/contacts.',
                'Ustaw, kto dostaje alerty i po ilu niepowodzeniach, w ustawieniach modułu, w sekcji „Moduły”.',
                'Wróć tu, aby zobaczyć stan, czas odpowiedzi i ostatni błąd każdego sprawdzenia.',
            ],
            'empty' => 'Sprawdzenia pojawiają się tutaj, gdy moduł zacznie działać: strona główna każdej witryny jest dodawana automatycznie.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Okresy, w których adres nie odpowiadał, z ich początkiem, końcem i przyczyną.',
            'about' => 'Incydent otwiera się, gdy sprawdzenie kilka razy z rzędu się nie powiedzie, i zamyka przy pierwszej poprawnej odpowiedzi. W obu przypadkach wysyłany jest alert do odbiorców ustawionych w ustawieniach modułu. Incydenty zapisują wyłącznie sprawdzenia i nie można ich zmieniać ręcznie.',
            'steps' => [
                'Przeczytaj ostatni błąd incydentu, aby zobaczyć, dlaczego adres nie odpowiadał.',
                'Sprawdź czas jego trwania i to, czy jest zamknięty.',
            ],
            'empty' => 'Incydenty pojawiają się tutaj, gdy sprawdzenie przestaje dostawać odpowiedź. Pusta lista oznacza, że żaden adres nie był niedostępny.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
