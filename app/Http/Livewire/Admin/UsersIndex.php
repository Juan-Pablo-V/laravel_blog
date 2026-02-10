<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class UsersIndex extends Component
{


    protected $paginationTheme = "bootstrap";
    public $search = "";
    
    public function updatingSeach(){
        $this->resetPage();
    }
    
    public function render()
    {
        $users = User::where("name","like", "%".$this->search . "%")
        ->orWhere("email","like", "%".$this->search . "%")->latest("id")->paginate();
        return view('livewire.admin.users-index', compact("users"));
    }
}
