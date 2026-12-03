<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\ServiceSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceScheduleHoursTest extends TestCase
{
    use RefreshDatabase;

    public function test_visit_slots_follow_the_configured_start_and_end(): void
    {
        AppSetting::put('field_visit_start', '10:00');
        AppSetting::put('field_visit_end', '18:00');

        foreach (['09:59:00', '10:00:00', '17:59:00', '18:00:00'] as $time) {
            ServiceSchedule::create([
                'type' => 'time',
                'term_type' => 'short_term',
                'label' => $time,
                'value' => 'hours_test_' . $time,
                'is_active' => true,
                'start_time' => $time,
            ]);
        }

        $times = ServiceSchedule::active()->ofType('time')->withinVisitHours()
            ->where('value', 'like', 'hours_test_%')->orderBy('start_time')->pluck('start_time')->all();

        $this->assertSame(['10:00:00', '17:59:00'], $times);
    }
}
