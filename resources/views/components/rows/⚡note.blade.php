<?php

use Livewire\Component;

new class extends Component
{
    public \App\Models\Note $note;
    public $message = '';

    public function mount()
    {
        $this->message = $this->note->note;
    }

    public function editNote()
    {
        $this->note->note = $this->message;
        $this->note->updated_by = auth()->id();
        $this->note->save();

        Flux::modals()->close();
        Flux::toast('Note updated.');
    }

};
?>

<flux:table.row>
    <flux:table.cell><a href="{{route('students.show', ['id' => $note->student_id])}}">{{ $note->student_id }}</a></flux:table.cell>
    <flux:table.cell>{{ $note->created->format('m/d/y H:ia') }}</flux:table.cell>
    <flux:table.cell>{{ $note->note }} - {{$note->instructor->initials()}}</flux:table.cell>
    <flux:table.cell>
        <flux:dropdown align="end">
            <flux:button icon="ellipsis-horizontal" size="sm" variant="ghost" inset="top bottom"/>

            <flux:menu>
                @can('update-note', [$note])
                    <flux:modal.trigger :name="'edit-note-' . $note->id">
                        <flux:menu.item  icon="pencil-square">Edit</flux:menu.item>
                    </flux:modal.trigger>
                    <flux:modal.trigger :name="'delete-note-' . $note->id" class="mt-2">
                        <flux:menu.item icon="trash">Delete</flux:menu.item>
                    </flux:modal.trigger>
                @endcan
            </flux:menu>
        </flux:dropdown>
        <flux:modal :name="'edit-note-' . $note->id" class="md:w-1/3">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Edit Note</flux:heading>
                    <flux:text class="mt-2">Make changes to your notes.</flux:text>
                </div>
                <form wire:submit="editNote" class="space-y-6">
                    <flux:textarea wire:model="message" />
                    <div class="flex">
                        <flux:spacer />
                        <flux:button type="submit" variant="primary">Save changes</flux:button>
                    </div>
                </form>
            </div>
        </flux:modal>


        <flux:modal :name="'delete-note-' . $note->id" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Delete note?</flux:heading>

                    <flux:text class="mt-2">
                        You're about to delete this note.<br>
                        This action cannot be reversed.
                    </flux:text>
                </div>

                <div class="flex gap-2">
                    <flux:spacer />

                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>

                    <flux:button wire:click="$parent.removeNote({{$note->id}})" variant="danger">Delete note</flux:button>
                </div>
            </div>
        </flux:modal>
    </flux:table.cell>
</flux:table.row>
