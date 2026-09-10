<?php

namespace App\Console\Commands;

use App\Models\Classroom;
use App\Models\Employee;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Scopes\ExcludesSandboxSeminarsScope;
use App\Models\Seminar;
use Illuminate\Console\Command;

class SandboxSetup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sandbox:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create (or refresh) the sandbox school, classroom, and sample seminars used by sandbox API tokens';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $school = School::firstOrCreate(
            ['is_sandbox' => true],
            ['name' => 'Sandbox', 'active' => true]
        );

        $instructor = Employee::firstOrCreate(
            ['username' => 'sandbox-instructor'],
            ['firstname' => 'Sandbox', 'lastname' => 'Instructor', 'active' => true]
        );

        $classroom = Classroom::withoutGlobalScope(ExcludesSandboxScope::class)->updateOrCreate(
            ['school_id' => $school->id, 'name' => 'Sandbox Classroom'],
            [
                'active' => true,
                'teen_price' => 350,
                'ext_price' => 400,
                'adv_price' => 450,
                'lxl_price' => 65,
                'lxl_discount_price' => 60,
                'point_price' => 125,
                'permit_test_price' => 25,
                'road_test_price' => 75,
                'evaluation_price' => 150,
                'instructor_course_price' => 500,
                'hand_controls_price' => 200,
                'insurance_price' => 40,
            ]
        );

        $seminars = [
            ['class_type' => 'Beginner', 'days' => 7, 'sale_price' => 350],
            ['class_type' => 'BTW Only', 'days' => 14, 'sale_price' => 65],
            ['class_type' => 'Point Reduction', 'days' => 21, 'sale_price' => 125],
        ];

        foreach ($seminars as $seminar) {
            Seminar::withoutGlobalScope(ExcludesSandboxSeminarsScope::class)->updateOrCreate(
                [
                    'classroom_id' => $classroom->id,
                    'class_type' => $seminar['class_type'],
                ],
                [
                    'employee_id' => $instructor->id,
                    'date' => now()->addDays($seminar['days']),
                    'full' => false,
                    'cancelled' => false,
                    'sale_price' => $seminar['sale_price'],
                ]
            );
        }

        $this->info("Sandbox school ready (id {$school->id}), classroom '{$classroom->name}' (id {$classroom->id}), ".count($seminars).' seminars seeded.');
        $this->line('Issue a sandbox token with: php artisan api-clients:create "Name" --sandbox');

        return self::SUCCESS;
    }
}
