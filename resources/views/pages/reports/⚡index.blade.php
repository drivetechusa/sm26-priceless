<?php

use App\Models\Lesson;
use App\Models\Student;
use App\Traits\PDF_forms;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component {
    use PDF_forms;

    public $tpt_start;
    public $tpt_end;
    public $activity_start;
    public $activity_end;
    public $enrollment_start;
    public $enrollment_end;
    public $workzone_start;
    public $workzone_end;
    public $payroll_start;
    public $payroll_end;
    public $roper_start;
    public $roper_end;
    public $roper_check_start;
    public $roper_check_end;
    public $roper_check_paid;
    public $roper_check_number;
    public $current_year;
    public $quarter;
    public $quarter_year;
    public $yearly_year;
    public $zipcode_year;

    public function mount()
    {
        $this->current_year = today()->year;
    }

    public function runTptReport()
    {
        $this->validate([
            'tpt_start' => 'required|date',
            'tpt_end' => 'required|date'
        ]);
        $start = \Carbon\Carbon::parse($this->tpt_start);
        $end = \Carbon\Carbon::parse($this->tpt_end);
        $pdf = $this->tpt_report($start, $end);
        return response()->streamDownload(function () use ($pdf) {
            $pdf->Output();
        }, 'tpt-report.pdf');

    }

    public function runActivityReport()
    {
        $this->validate([
            'activity_start' => 'required|date',
            'activity_end' => 'required|date'
        ]);
        $pdf = $this->monthly_activity_report($this->activity_start, $this->activity_end);
        return response()->streamDownload(function () use ($pdf) {
            $pdf->Output();
        }, 'activity-report.pdf');
    }

    public function runEnrollmentReport()
    {
        $this->validate([
            'enrollment_start' => 'required|date',
            'enrollment_end' => 'required|date'
        ]);
        $start = \Carbon\Carbon::parse($this->enrollment_start);
        $end = \Carbon\Carbon::parse($this->enrollment_end);
        $pdf = $this->enrollment_report($start, $end);
        $this->openPdfInNewTab($pdf, 'enrollment-report');
    }

    public function runPayrollReport()
    {
        $this->validate([
            'payroll_start' => 'required|date',
        ]);
        $start = \Carbon\Carbon::parse($this->payroll_start);
        $pdf = $this->payroll_report($start);
        $this->openPdfInNewTab($pdf, 'payroll-report');
    }

    protected function openPdfInNewTab($pdf, string $prefix): void
    {
        $dir = storage_path('app/tmp');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file = $prefix . '-' . Str::random(16) . '.pdf';
        file_put_contents($dir . '/' . $file, $pdf->Output('', 'S'));
        $this->dispatch('open-report-tab', url: route('reports.view', ['file' => $file]));
    }

    public function runWorkzoneReport()
    {
        $this->validate([
            'workzone_start' => 'required|date',
            'workzone_end' => 'required|date'
        ]);

        return (new \App\Exports\WorkzoneSafetyExport($this->workzone_start, $this->workzone_end))->download('workzone_safety_' . time() . '.xlsx');
    }

    public function runRoperInvoice()
    {
        $this->validate([
            'roper_start' => 'required',
            'roper_end' => 'required'
        ]);

        $start = Carbon::parse($this->roper_start)->startOfDay();
        $end = Carbon::parse($this->roper_end)->endOfDay();
        $lessons = App\Models\Scheduler\Lesson::whereBetween('start_time', [$start, $end])->where('zone_id', 47)->where('complete', 1)->orderBy('start_time')->get();
        $pdf = $this->invoice($lessons);
        $this->openPdfInNewTab($pdf, 'roper-invoice');
    }

    public function quarter_income_report()
    {
        $this->validate([
            'quarter' => 'required',
            'quarter_year' => 'required'
        ]);
        $pdf = $this->quarterly_income_report($this->quarter, $this->quarter_year);
        return response()->streamDownload(function () use ($pdf) {
            $pdf->Output();
        }, 'quarterly-income-report.pdf');
    }

    public function runYearlyIncome()
    {
        $this->validate([
            'yearly_year' => 'required'
        ]);
        $pdf = $this->yearly_income_report($this->yearly_year);
        return response()->streamDownload(function () use ($pdf) {
            $pdf->Output();
        }, 'yearly-income-report.pdf');
    }

    public function runYearlyZipcodeIncome()
    {
        $this->validate([
            'zipcode_year' => 'required'
        ]);
        $pdf = $this->yearly_zipcode_report($this->zipcode_year);
        return response()->streamDownload(function () use ($pdf) {
            $pdf->Output();
        }, 'yearly-zipcode-income-report.pdf');
    }

    public function applyRoperCheck(): void
    {
        $this->validate([
            'roper_check_start' => 'required',
            'roper_check_end' => 'required',
            'roper_check_paid' => 'required',
            'roper_check_number' => 'required',
        ]);

        $start = Carbon::parse($this->roper_check_start)->startOfDay();
        $end = Carbon::parse($this->roper_check_end)->endOfDay();
        $lessons = App\Models\Scheduler\Lesson::whereBetween('start_time', [$start, $end])->where('zone_id', 47)->where('complete', 1)->orderBy('start_time')->get();

        foreach ($lessons as $lesson) {
            $student = Student::where('stu_web_id', '=', $lesson->student_id)->first();
            $student->payments()->create([
                'amount' => 250.00,
                'date' => Carbon::parse($this->roper_check_paid),
                'type' => 'Check',
                'check_number' => $this->roper_check_number,
                'employee_id' => auth()->id(),
                'updated_by' => auth()->id(),
                'last_update' => now(),
                'created_at' => now(),
                'updated_at' => now(),
                'remarks' => 'Roper Check Payment'
            ]);
        }

        Flux::toast('Roper payments applied');
    }
}
?>

<div
    x-data
    x-on:open-report-tab.window="window.open($event.detail.url, '_blank')"
>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">3rd Party Tester</flux:heading>
            </div>
            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="tpt_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="tpt_end" size="sm"/>
            </div>
            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runTptReport" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>

        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">SC Activity Report</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="activity_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="activity_end" size="sm"/>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runActivityReport" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Enrollment Report</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="enrollment_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="enrollment_end" size="sm"/>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runEnrollmentReport" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">SC Workzone Report</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="workzone_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="workzone_end" size="sm"/>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runWorkzoneReport" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Payroll</flux:heading>
            </div>
            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="payroll_start" size="sm"/>

            </div>
            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runPayrollReport" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>

        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Roper Invoice</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="roper_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="roper_end" size="sm"/>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runRoperInvoice" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Quarterly Income</flux:heading>
            </div>
            <div class="space-y-4">
                <flux:select wire:model="quarter" label="Quarter" size="sm">
                    <flux:select.option>Select Quarter...</flux:select.option>
                    <flux:select.option value="1">Jan - Mar</flux:select.option>
                    <flux:select.option value="2">Apr - Jun</flux:select.option>
                    <flux:select.option value="3">Jul - Sep</flux:select.option>
                    <flux:select.option value="4">Oct - Dec</flux:select.option>
                </flux:select>
                <flux:select wire:model="quarter_year" label="Year" size="sm">
                    <flux:select.option>Select Year...</flux:select.option>
                    @for ($i = 0; $i <= 10; $i++)
                        <flux:select.option value="{{$current_year - $i}}">{{$current_year - $i}}</flux:select.option>
                    @endfor
                </flux:select>

            </div>
            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="quarter_income_report" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Yearly Income</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:select wire:model="yearly_year" label="Year" size="sm">
                    <flux:select.option>Select Year...</flux:select.option>
                    @for ($i = 0; $i <= 10; $i++)
                        <flux:select.option value="{{$current_year - $i}}">{{$current_year - $i}}</flux:select.option>
                    @endfor
                </flux:select>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runYearlyIncome" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Yearly Income by Zipcode</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:select wire:model="zipcode_year" label="Year" size="sm">
                    <flux:select.option>Select Year...</flux:select.option>
                    @for ($i = 0; $i <= 10; $i++)
                        <flux:select.option value="{{$current_year - $i}}">{{$current_year - $i}}</flux:select.option>
                    @endfor
                </flux:select>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="runYearlyZipcodeIncome" size="sm">Run Report
                </flux:button>
            </div>
        </flux:card>

        <flux:card class="space-y-4">
            <div>
                <flux:heading size="lg">Apply Roper Check</flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Start" type="date" wire:model="roper_check_start" size="sm"/>
                <flux:input label="End" type="date" wire:model="roper_check_end" size="sm"/>
                <flux:input label="Payment Date" type="date" wire:model="roper_check_paid" size="sm"/>
                <flux:input label="Check Number" wire:model="roper_check_number" size="sm"/>
            </div>

            <div class="space-y-2">
                <flux:button variant="primary" class="w-full" wire:click="applyRoperCheck" size="sm">Apply Check
                </flux:button>
            </div>
        </flux:card>
        {{--        <flux:card class="space-y-4">--}}
        {{--            <div>--}}
        {{--                <flux:heading size="lg">Quarterly Income</flux:heading>--}}
        {{--            </div>--}}
        {{--            <div class="space-y-4">--}}
        {{--                <flux:select wire:model="quarter" label="Quarter" size="sm">--}}
        {{--                    <flux:select.option>Select Quarter...</flux:select.option>--}}
        {{--                    <flux:select.option value="1">Jan - Mar</flux:select.option>--}}
        {{--                    <flux:select.option value="2">Apr - Jun</flux:select.option>--}}
        {{--                    <flux:select.option value="3">Jul - Sep</flux:select.option>--}}
        {{--                    <flux:select.option value="4">Oct - Dec</flux:select.option>--}}
        {{--                </flux:select>--}}
        {{--                <flux:select wire:model="quarter_year" label="Year" size="sm">--}}
        {{--                    <flux:select.option>Select Year...</flux:select.option>--}}
        {{--                    @for ($i = 0; $i <= 10; $i++)--}}
        {{--                        <flux:select.option value="{{$current_year - $i}}">{{$current_year - $i}}</flux:select.option>--}}
        {{--                    @endfor--}}
        {{--                </flux:select>--}}

        {{--            </div>--}}
        {{--            <div class="space-y-2">--}}
        {{--                <flux:button variant="primary" class="w-full" wire:click="quarter_income_report" size="sm">Run Report</flux:button>--}}
        {{--            </div>--}}
        {{--        </flux:card>--}}
        {{--        <flux:card class="space-y-4">--}}
        {{--            <div>--}}
        {{--                <flux:heading size="lg">Yearly Income</flux:heading>--}}
        {{--            </div>--}}

        {{--            <div class="space-y-4">--}}
        {{--                <flux:select wire:model="yearly_year" label="Year" size="sm">--}}
        {{--                    <flux:select.option>Select Year...</flux:select.option>--}}
        {{--                    @for ($i = 0; $i <= 10; $i++)--}}
        {{--                        <flux:select.option value="{{$current_year - $i}}">{{$current_year - $i}}</flux:select.option>--}}
        {{--                    @endfor--}}
        {{--                </flux:select>--}}
        {{--            </div>--}}

        {{--            <div class="space-y-2">--}}
        {{--                <flux:button variant="primary" class="w-full" wire:click="runYearlyIncome" size="sm">Run Report</flux:button>--}}
        {{--            </div>--}}
        {{--        </flux:card>--}}
    </div>
</div>
