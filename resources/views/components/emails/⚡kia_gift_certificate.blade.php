<?php

use App\Models\Student;
use Livewire\Component;

new class extends Component {
    public Student $student;

    public function mount($id)
    {
        $this->student = Student::find($id);
    }

    public function sendKiaGiftCertificate()
    {
        \Illuminate\Support\Facades\Mail::to($this->student->notification_emails)->send(new \App\Mail\KiaGiftCertificate($this->student));
        $this->student->notes()->create([
            'note' => 'Kia gift certificate emailed.',
            'instructor_id' => auth()->id(),
            'created' => now(),
            'last_update' => now(),
            'updated_by' => auth()->id(),
        ]);
        $this->dispatch('note-added');
        Flux::toast('Kia Gift Certificate has been sent.');
    }
};
?>

<flux:navmenu.item wire:click="sendKiaGiftCertificate">Kia Gift Certificate</flux:navmenu.item>
