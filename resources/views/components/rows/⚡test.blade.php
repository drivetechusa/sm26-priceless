<?php

use App\Livewire\Forms\TestingForm;
use Livewire\Component;

new class extends Component {
    public \App\Models\Tpttest $test;
    public TestingForm $form;

    public function mount()
    {
        $this->form->setTpttest($this->test);
    }

    public function save(): void
    {
        $this->form->update();

        $this->modal('edit-test')->close();

        $this->dispatch('test-created');
    }
};
?>

<flux:table.row>
    <flux:table.cell>{{$test->date->format('m/d/y H:ia')}}</flux:table.cell>
    <flux:table.cell>{{$test->test_type}}</flux:table.cell>
    <flux:table.cell>{{$test->route}}</flux:table.cell>
    <flux:table.cell>{{$test->status}}</flux:table.cell>
    <flux:table.cell>{{$test->so_id}}</flux:table.cell>
    <flux:table.cell>
        <flux:dropdown align="end">
            <flux:button icon="ellipsis-horizontal" size="sm" variant="ghost" inset="top bottom"/>

            <flux:menu>
                <flux:modal.trigger name="edit-test">
                    <flux:menu.item icon="pencil-square">Edit Test</flux:menu.item>
                </flux:modal.trigger>
                <flux:modal.trigger :name="'delete-test-' . $this->test->id">
                    <flux:menu.item icon="trash">Delete Test</flux:menu.item>
                </flux:modal.trigger>
            </flux:menu>
        </flux:dropdown>
        <flux:modal :name="'delete-test-' . $this->test->id" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Delete test?</flux:heading>
                    <flux:text class="mt-2">
                        You're about to delete this test.<br>
                        This action cannot be reversed.
                    </flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>
                    <flux:button wire:click="$parent.removeTest({{$this->test->id}})" variant="danger">Delete project</flux:button>
                </div>
            </div>
        </flux:modal>

        <flux:modal name="edit-test" flyout variant="flyout">
            <form wire:submit="save" class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Test</flux:heading>
                    <flux:text class="mt-2">Edit a test record for this student.</flux:text>
                </div>

                <flux:field>
                    <flux:label>Date *</flux:label>
                    <flux:input wire:model="form.date" type="datetime-local" required/>
                    <flux:error name="form.date"/>
                </flux:field>

                <flux:select wire:model="form.test_type" label="Test Type *">
                    <flux:select.option>Select test type...</flux:select.option>
                    <flux:select.option value="Knowledge">Knowledge</flux:select.option>
                    <flux:select.option value="Skills">Skills</flux:select.option>
                </flux:select>
                <flux:select wire:model="form.route" placeholder="Select route" label="Route *">
                    <flux:select.option value="">Select route...</flux:select.option>
                    <flux:select.option>Goose Creek</flux:select.option>
                    <flux:select.option>Mount Pleasant</flux:select.option>
                    <flux:select.option>West Ashley</flux:select.option>
                </flux:select>


                <flux:select wire:model="form.status" label="Status *">
                    <flux:select.option>Select status...</flux:select.option>
                    <flux:select.option value="Scheduled">Scheduled</flux:select.option>
                    <flux:select.option value="Cancelled">Cancelled</flux:select.option>
                    <flux:select.option value="Pass">Pass</flux:select.option>
                    <flux:select.option value="Fail">Fail</flux:select.option>
                </flux:select>

                <flux:field>
                    <flux:label>Receipt #</flux:label>
                    <flux:input wire:model="form.so_id" type="number" placeholder="Enter Receipt #"/>
                    <flux:error name="form.so_id"/>
                </flux:field>

                <flux:field>
                    <flux:label>Test ID</flux:label>
                    <flux:input wire:model="form.test_id" type="number" placeholder="Enter Test ID"/>
                    <flux:error name="form.test_id"/>
                </flux:field>

                <div class="space-y-3">
                    <flux:checkbox wire:model.boolean="form.walk_in" label="Walk In"/>
                    <flux:checkbox wire:model.boolean="form.substitute" label="Substitute"/>
                    <flux:checkbox wire:model.boolean="form.complete" label="Complete"/>
                </div>

                <div class="flex">
                    <flux:spacer/>

                    <flux:button type="submit" variant="primary">Save Test</flux:button>
                </div>
            </form>
        </flux:modal>
    </flux:table.cell>
</flux:table.row>
