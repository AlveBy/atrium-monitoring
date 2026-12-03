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
        'monitoring' => '网站响应有多快、是否有响应，在您自己的服务器上测量。',
    ],

    'pages' => [
        'monitoring' => [
            'summary' => '服务器响应时间、访客的 Web Vitals 和可用性，按天、周或月查看。',
            'about' => '“服务器”显示请求耗时，以及最慢的路由和数据库查询。“访客”显示在真实浏览器中、不使用 Cookie 测得的 Web Vitals。“可用性”显示每项检查和最近的故障。服务器时间按 p50、p75 和 p95 给出；Web Vitals 按 p75 给出，这是 Google 评估网站所用的值。',
            'steps' => [
                '选择时间段；如果只需要某一个网站、语言或设备，也可以选择。',
                '查看最慢的路由和页面：点击其中一个，即可单独查看它的报告。',
                '打开一个慢查询，查看它按天的耗时以及运行它的路由。',
            ],
            'related' => ['uptime_checks', 'monitoring_incidents', 'errors'],
        ],
        'uptime_checks' => [
            'summary' => '每分钟打开一次以确认有响应的地址。每个网站的首页会自动加入。',
            'about' => '每项检查每分钟打开一次其地址。状态码低于 400 的响应视为正常；错误、超时或无法连接视为失败。连续失败几次后，检查被判定为宕机：会创建一个故障并发出提醒。',
            'steps' => [
                '点击“添加检查”，输入重要页面的完整地址，例如 https://example.com/contacts。',
                '在“模块”中本模块的设置里，设置谁接收提醒，以及失败多少次后提醒。',
                '之后回来查看每项检查的状态、响应时间和最近的错误。',
            ],
            'empty' => '模块运行后，检查会显示在这里：每个网站的首页会自动添加。',
            'related' => ['monitoring_incidents', 'monitoring'],
        ],
        'monitoring_incidents' => [
            'summary' => '某个地址没有响应的时段，包括开始、结束时间和原因。',
            'about' => '检查连续失败几次时会创建故障，收到第一个正常响应时故障关闭。两种情况都会向模块设置中的接收人发送提醒。故障只由检查写入，不能手动修改。',
            'steps' => [
                '阅读故障的最近错误，了解地址为何没有响应。',
                '查看它的持续时间以及是否已关闭。',
            ],
            'empty' => '当某项检查得不到响应时，故障会显示在这里。列表为空表示没有地址宕机过。',
            'related' => ['uptime_checks', 'monitoring'],
        ],
    ],
];
