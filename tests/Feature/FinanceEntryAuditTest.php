<?php

use App\Models\FinanceCategory;
use App\Models\FinanceEntry;
use App\Models\School;
use App\Models\User;
use App\Services\Subscriptions\SubscriptionManager;
use Database\Seeders\RoleSeeder;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    $this->seed(RoleSeeder::class);

    $this->school = School::create([
        'name' => 'Hope Primary',
        'slug' => 'hope',
        'email' => 'hope@example.com',
        'school_type' => 'primary',
    ]);
    SubscriptionManager::startTrial($this->school);
    FinanceCategory::ensureDefaults($this->school->id);

    $this->actingAs(User::factory()->create(['school_id' => $this->school->id])->assignRole('School Admin'));
});

it('audits finance entries and records the reason when one is voided', function () {
    $entry = FinanceEntry::create([
        'school_id' => $this->school->id,
        'type' => 'expense',
        'finance_category_id' => FinanceCategory::where('school_id', $this->school->id)
            ->where('type', 'expense')
            ->whereNull('system_key')
            ->value('id'),
        'entry_date' => '2026-10-02',
        'amount' => 120000,
        'description' => 'Fuel',
        'method' => 'cash',
    ]);

    $entry->void('Entered twice');

    $voidActivity = Activity::query()
        ->where('subject_type', $entry->getMorphClass())
        ->where('subject_id', $entry->getKey())
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($voidActivity)->not->toBeNull()
        ->and(data_get($voidActivity?->attribute_changes, 'attributes.void_reason'))->toBe('Entered twice')
        ->and(data_get($voidActivity?->attribute_changes, 'attributes.voided_by'))->toBe(auth()->user()->name);
});
