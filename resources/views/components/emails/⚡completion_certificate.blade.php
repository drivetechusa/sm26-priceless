<?php

use App\Models\Letter;
use App\Models\Student;
use Livewire\Component;

new class extends Component {
    public Student $student;
    public Letter $letter;

    public function mount($id)
    {
        $this->student = Student::find($id);
        $this->letter = Letter::where('name', 'Completion Certificate')->firstOrFail();
    }

    public function sendCompletionCertificate()
    {
        \Illuminate\Support\Facades\Mail::to($this->student->notification_emails)->send(new \App\Mail\CompletionCertificate($this->student, $this->letter));
        $this->student->notes()->create([
            'note' => 'Completion certificate emailed.',
            'instructor_id' => auth()->id(),
            'created' => now(),
            'last_update' => now(),
            'updated_by' => auth()->id(),
        ]);
        $this->dispatch('note-added');
        Flux::toast('Completion Certificate has been sent.');
    }
};
?>

<flux:navmenu.item wire:click="sendCompletionCertificate">Completion Certificate</flux:navmenu.item>
