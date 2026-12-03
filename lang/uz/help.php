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
        'monitoring' => 'Sayt qanchalik tez javob beradi va umuman javob beradimi — oʻz serveringizda oʻlchanadi.',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => 'Server javob vaqti, tashrif buyuruvchilarning Web Vitals koʻrsatkichlari va mavjudlik — kun, hafta yoki oy boʻyicha.',
            'about' => '«Server» soʻrovlar qancha vaqt olishini, eng sekin marshrutlar va maʼlumotlar bazasi soʻrovlarini koʻrsatadi. «Tashrif buyuruvchilar» haqiqiy brauzerlarda cookiesiz oʻlchangan Web Vitals koʻrsatkichlarini koʻrsatadi. «Mavjudlik» har bir tekshiruv va soʻnggi hodisalarni koʻrsatadi. Server vaqti p50, p75 va p95 sifatida berilgan; Web Vitals — p75 sifatida, Google saytni shu qiymat boʻyicha baholaydi.',
            'steps' => [
                'Davrni, kerak boʻlsa bitta sayt, til yoki qurilmani tanlang.',
                'Eng sekin marshrutlar va sahifalarni koʻring: faqat unga oid hisobotni koʻrish uchun birini bosing.',
                'Sekin soʻrovni oching va uning kunlar boʻyicha vaqtini hamda u bajariladigan marshrutlarni koʻring.',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => 'Javob berayotganini tekshirish uchun har daqiqada ochiladigan manzillar. Har bir saytning bosh sahifasi bu yerga oʻzi qoʻshiladi.',
            'about' => 'Har bir tekshiruv oʻz manzilini daqiqada bir marta ochadi. Kodi 400 dan kichik javob — manzil ishlayapti; xato, kutish vaqti tugashi yoki ulanish yoʻqligi — nosozlik. Ketma-ket bir necha nosozlikdan keyin tekshiruv «Ishlamayapti» holatiga oʻtadi: hodisa ochiladi va bildirishnoma yuboriladi.',
            'steps' => [
                '«Tekshiruv qoʻshish»ni bosing va muhim sahifaning toʻliq manzilini kiriting, masalan https://example.com/contacts.',
                'Bildirishnomalarni kim olishi va nechta nosozlikdan keyin ekanini «Modullar» boʻlimidagi modul sozlamalarida belgilang.',
                'Har bir tekshiruvning holati, javob vaqti va oxirgi xatosini koʻrish uchun bu yerga qayting.',
            ],
            'empty' => 'Modul ishga tushishi bilan tekshiruvlar shu yerda paydo boʻladi: har bir saytning bosh sahifasi oʻzi qoʻshiladi.',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => 'Manzil javob bermagan vaqt oraliqlari: qachon boshlangan, qachon tugagan va nima sababdan.',
            'about' => 'Hodisa tekshiruv ketma-ket bir necha marta javob olmaganda ochiladi va birinchi muvaffaqiyatli javob bilan yopiladi. Ikkala holatda ham modul sozlamalarida koʻrsatilgan qabul qiluvchilarga bildirishnoma yuboriladi. Hodisalarni faqat tekshiruvlarning oʻzi yozadi, ularni qoʻlda oʻzgartirib boʻlmaydi.',
            'steps' => [
                'Manzil nega javob bermaganini bilish uchun hodisaning oxirgi xatosini oʻqing.',
                'Uning davomiyligini va yopilganini tekshiring.',
            ],
            'empty' => 'Tekshiruv javob olishni toʻxtatganda hodisalar shu yerda paydo boʻladi. Boʻsh roʻyxat birorta ham manzil ishdan chiqmaganini bildiradi.',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
