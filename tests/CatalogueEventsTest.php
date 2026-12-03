<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Monitoring\Tests;

use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\Site;
use Atrium\Monitoring\Models\Incident;
use Atrium\Monitoring\Models\UptimeCheck;
use Atrium\Monitoring\Uptime\Notifier;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

/**
 * "An address stopped answering" and "answers again" in the event catalogue,
 * about the incident and its site.
 */
final class CatalogueEventsTest extends TestCase
{
    public function test_both_events_are_in_the_catalogue_by_name(): void
    {
        $events = app(Events::class)->all();

        $this->assertSame('An address stopped answering', $events['monitoring.incident.opened']->labelText());
        $this->assertSame('An address answers again', $events['monitoring.incident.resolved']->labelText());
        $this->assertSame(Incident::class, $events['monitoring.incident.opened']->subjectModel());
        $this->assertSame('atrium.monitoring.incident.resolved', $events['monitoring.incident.resolved']->hook());
    }

    public function test_an_incident_is_announced_with_its_address_and_site(): void
    {
        Mail::fake();
        Carbon::setTestNow('2026-11-16 10:07:00');
        $site = Site::query()->create(['code' => 'shop', 'name' => 'Shop', 'domains' => ['shop.test'], 'active' => true]);
        $check = UptimeCheck::query()->create(['site_id' => $site->id, 'name' => 'Demo shop', 'url' => 'https://shop.test/']);
        $incident = Incident::query()->create(['check_id' => $check->id, 'started_at' => Carbon::parse('2026-11-16 10:00:00'), 'failures' => 3, 'last_error' => 'HTTP 500']);
        /** @var list<Occurrence> $heard */
        $heard = [];
        Hook::on('atrium.event.occurred', static function (Occurrence $occurrence) use (&$heard): void {
            $heard[] = $occurrence;
        });
        app(Events::class)->listen();

        app(Notifier::class)->opened($incident);
        $incident->resolved_at = Carbon::parse('2026-11-16 10:05:00');
        app(Notifier::class)->resolved($incident);

        $this->assertSame(['monitoring.incident.opened', 'monitoring.incident.resolved'], array_map(static fn (Occurrence $o): string => $o->event, $heard));
        $this->assertSame($site->id, $heard[0]->site());
        $this->assertTrue($heard[0]->subject?->is($incident));
        $this->assertSame([
            'check' => 'Demo shop',
            'url' => 'https://shop.test/',
            'started_at' => '2026-11-16T10:00:00+00:00',
            'resolved_at' => null,
            'minutes' => 7,
            'error' => 'HTTP 500',
        ], $heard[0]->data);
        $this->assertSame(['2026-11-16T10:05:00+00:00', 5], [$heard[1]->data['resolved_at'], $heard[1]->data['minutes']]);
    }

    public function test_an_incident_whose_address_is_gone_has_no_site_and_no_address(): void
    {
        $incident = new Incident(['started_at' => Carbon::parse('2026-11-16 10:00:00')]);

        $this->assertNull($incident->site_id);
        $data = app(Events::class)->all()['monitoring.incident.opened']->data([$incident]);
        $this->assertSame([null, null], [$data['check'], $data['url']]);
    }
}
