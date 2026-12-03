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
        'site-health' => 'Sitenin olması gerektiği gibi çalışıp çalışmadığı ve çalışmadığında neyin düzeltileceği.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Sunucu yanıt süreleri, ziyaretçilerin Web Vitals değerleri ve erişilebilirlik; güne, haftaya veya aya göre.',
            'about' => '“Sunucu”, isteklerin ne kadar sürdüğünü, en yavaş rotalar ve veritabanı sorgularıyla birlikte gösterir. “Ziyaretçiler”, gerçek tarayıcılarda çerez kullanmadan ölçülen Web Vitals değerlerini gösterir. “Erişilebilirlik”, her kontrolü ve son olayları gösterir. Sunucu süreleri p50, p75 ve p95 olarak verilir; Web Vitals ise Google’ın bir siteyi değerlendirdiği değer olan p75 ile.',
            'steps' => [
                'Dönemi seçin; yalnızca birine ihtiyacınız varsa siteyi, dili veya cihazı da seçin.',
                'En yavaş rotalara ve sayfalara bakın: yalnızca onun raporunu görmek için birine tıklayın.',
                'Günlere göre süresini ve çalıştığı rotaları görmek için yavaş bir sorguyu açın.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Yanıt verip vermediklerini görmek için her dakika açılan adresler. Her sitenin ana sayfası buraya kendiliğinden eklenir.',
            'about' => 'Her kontrol, adresini dakikada bir açar. 400’ün altındaki bir yanıt çalışıyor demektir; hata, zaman aşımı veya bağlantı olmaması başarısızlıktır. Arka arkaya birkaç başarısızlıktan sonra kontrol çalışmıyor sayılır: bir olay açılır ve uyarı gönderilir.',
            'steps' => [
                '“Kontrol ekle” düğmesine tıklayın ve https://example.com/contacts gibi önemli bir sayfanın tam adresini girin.',
                'Uyarıları kimin alacağını ve kaç başarısızlıktan sonra gönderileceğini “Modüller” altındaki modül ayarlarında belirleyin.',
                'Her kontrolün durumunu, yanıt süresini ve son hatasını görmek için daha sonra geri gelin.',
            ],
            'empty' => 'Modül çalışmaya başladığında kontroller burada görünür: her sitenin ana sayfası kendiliğinden eklenir.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Bir adresin yanıt vermediği süreler; ne zaman başladıkları, bittikleri ve nedenleriyle.',
            'about' => 'Bir kontrol arka arkaya birkaç kez başarısız olduğunda bir olay açılır ve ilk sağlıklı yanıtla kapanır. Her ikisinde de modülün ayarlarında belirlenen alıcılara uyarı gönderilir. Olayları yalnızca kontroller yazar ve elle değiştirilemezler.',
            'steps' => [
                'Adresin neden yanıt vermediğini görmek için bir olayın son hatasını okuyun.',
                'Süresini ve kapanıp kapanmadığını kontrol edin.',
            ],
            'empty' => 'Bir kontrol yanıt alamamaya başladığında olaylar burada görünür. Boş bir liste, hiçbir adresin çökmediği anlamına gelir.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
