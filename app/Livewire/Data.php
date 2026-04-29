<?php

namespace App\Livewire;

use App\Models\Student;
use Livewire\Component;

class Data extends Component
{
    public function render()
    {
        $students = Student::all();
        return view('data', ['title' => 'Data Master Murid']);
    }
}
