<?php

use App\Enums\StudentStatus;
use App\Models\Student;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    public Student $student;
    #[Validate('required')]
    public StudentStatus $status;

    public function mount()
    {
        $this->status = $this->student->status;
    }

    public function updateStatus()
    {
        $this->validate();
        $this->student->status = $this->status;

        $this->student->save();

        Flux::toast('Status Updated.');
        Flux::modals()->close();
        $this->dispatch("student-updated.{$this->student->id}");
    }
};
?>

<flux:table.row>
    <flux:table.cell>{{ $student->id }}</flux:table.cell>
    <flux:table.cell>{{ $student->lastname }}, {{$student->firstname}}</flux:table.cell>
    <flux:table.cell>{{ in_array($student->status, App\Enums\StudentStatus::cases()) ? $student->status->label() : 'Not Defined' }}</flux:table.cell>
    <flux:table.cell>{{ in_array($student->type ,App\Enums\StudentTypes::cases()) ? $student->type->value : 'Not Defined'  }}</flux:table.cell>
    <flux:table.cell>{{ $student->drive_time_purchased  }} / {{$student->drive_time_completed}}</flux:table.cell>
    <flux:table.cell>
        <flux:dropdown align="end">
            <flux:button icon="ellipsis-horizontal" size="sm" variant="ghost" inset="top bottom"/>
            <flux:menu>
                <flux:menu.item href="{{route('students.show', ['id' => $student->id])}}" icon="eye">Show
                </flux:menu.item>
                <flux:modal.trigger :name="'change-status-'.$student->id">
                    <flux:menu.item>Change Status</flux:menu.item>
                </flux:modal.trigger>
            </flux:menu>
        </flux:dropdown>
        <flux:modal :name="'change-status-'.$student->id" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Change Status</flux:heading>
                    <flux:text class="mt-2">Make changes to your personal details.</flux:text>
                </div>
                <form wire:submit="updateStatus" class="space-y-6">
                    <div>
                        <flux:heading size="lg">Update Status</flux:heading>
                    </div>
                    <flux:select wire:model="status" label="Status">
                        @foreach (\App\Enums\StudentStatus::cases() as $status)
                            <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <div class="flex">
                        <flux:spacer/>

                        <flux:button type="submit" variant="primary">Update Status</flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>
    </flux:table.cell>
</flux:table.row>
