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
        'monitoring' => 'サイトがどれだけ速く応答するか、そもそも応答するかを、自分のサーバーで測ります。',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'サーバーの応答時間、訪問者の Web Vitals、稼働率を、日・週・月ごとに示します。',
            'about' => '「サーバー」では、リクエストにかかる時間と、最も遅いルートやデータベースクエリがわかります。「訪問者」では、実際のブラウザーで Cookie なしに測った Web Vitals がわかります。「稼働率」では、各チェックと最近のインシデントがわかります。サーバーの時間は p50、p75、p95 で、Web Vitals は Google がサイトを評価する p75 で示します。',
            'steps' => [
                '期間を選び、必要なら一つのサイト、言語、デバイスに絞ります。',
                '最も遅いルートやページを確認し、クリックするとその分だけのレポートが見られます。',
                '遅いクエリを開くと、日ごとの時間と、それが実行されるルートがわかります。',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => '応答するかを確かめるために毎分開くアドレスです。各サイトのトップページは自動で入ります。',
            'about' => 'チェックは 1 分に 1 回アドレスを開きます。400 未満の応答なら稼働中、エラー、タイムアウト、接続なしは失敗です。失敗が何回か続くとチェックは停止中となり、インシデントが開かれて通知が送られます。',
            'steps' => [
                '「チェックを追加」をクリックし、https://example.com/contacts のように重要なページの完全なアドレスを入力します。',
                '通知を受け取る人と、何回失敗したら送るかは、「モジュール」にあるこのモジュールの設定で決めます。',
                'あとで戻って、各チェックの状態、応答時間、最後のエラーを確認します。',
            ],
            'empty' => 'モジュールが動き始めるとチェックがここに表示されます。各サイトのトップページは自動で追加されます。',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'アドレスが応答しなかった期間です。いつ始まり、いつ終わり、なぜかがわかります。',
            'about' => 'インシデントは、チェックが何回か続けて失敗すると開かれ、最初に正常な応答があると閉じられます。どちらのときも、モジュールの設定で決めた受信者に通知が送られます。インシデントを書き込むのはチェックだけで、手動では変更できません。',
            'steps' => [
                'インシデントの最後のエラーを読むと、アドレスが応答しなかった理由がわかります。',
                '継続時間と、閉じられているかを確認します。',
            ],
            'empty' => 'チェックが応答を得られなくなると、インシデントがここに表示されます。一覧が空なら、停止したアドレスはありません。',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
