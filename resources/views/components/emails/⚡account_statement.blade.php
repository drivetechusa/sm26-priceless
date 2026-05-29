<?php

use App\Models\Student;
use Livewire\Component;

new class extends Component {


    public Student $student;

    public function mount($id)
    {
        $this->student = Student::find($id);
    }

    public function sendAccountStatementEmail()
    {
        \Illuminate\Support\Facades\Mail::to($this->student->notification_emails)->send(new \App\Mail\AccountStatementEmail($this->student));
        $this->student->notes()->create([
            'note' => 'Account statement emailed.',
            'instructor_id' => auth()->id(),
            'created' => now(),
            'last_update' => now(),
            'updated_by' => auth()->id(),
        ]);
        $this->dispatch('note-added');
        Flux::toast('Account Statement Email has been sent.');
    }
};
?>

<flux:navmenu.item wire:click="sendAccountStatementEmail">Account Statement</flux:navmenu.item>
