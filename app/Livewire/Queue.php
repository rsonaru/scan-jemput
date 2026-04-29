<?php

namespace App\Livewire;

use App\Models\Pickup;
use Livewire\Component;

class Queue extends Component
{
    public function render()
    {
        $data = [
            'title' => 'Antrian Penjemputan Anak',
            'pickups' => Pickup::join('students', 'student_id', '=', 'students.npm')->whereDate('created_at', today())->where('picked_up', false)->orderBy('created_at', 'asc')->get(),
            'time' => now()
        ];

        return view('livewire.queue', $data);
    }
}
