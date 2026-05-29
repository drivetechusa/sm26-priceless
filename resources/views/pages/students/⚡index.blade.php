<?php

use App\Models\Student;
use App\Traits\SearchableTable;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')]
class extends Component {
    use WithPagination, SearchableTable;

    public function mount()
    {
        $this->searchFields = ['type','status'];
    }

    #[Computed]
    public function students()
    {
        $query = Student::query()->whereIn('school_id', [5,6,7,9,10,12]);
        $this->applySearch($query);
        $query->orderBy('created_at');
        return $query->paginate(13);
    }
};
?>

<div class="space-y-4">
    <p>Students List</p>
    <div class="flex gap-2">
        <flux:input wire:model.live.debounce.2s="search" placeholder="Search" icon="magnifying-glass" clearable/>

{{--        <flux:button wire:click="toggleActive" variant="primary">{{$this->active ? 'Archived' : 'Active'}}</flux:button>--}}

    </div>
    <div>
        <flux:table :paginate="$this->students" >
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Type</flux:table.column>
                <flux:table.column>Hours</flux:table.column>
                <flux:table.column>Active</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($this->students as $student)
                    <livewire:rows.student :student="$student" :key="$student->id"/>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </div>
</div>
