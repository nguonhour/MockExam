<?php

namespace App\Livewire;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;
use Livewire\Component;
use App\Traits\Pagination;

class SupAdminQuesTabPagi extends Component
{
    use WithPagination;
    public function render()
    {
        return view('livewire.sup-admin-ques-tab-pagi');
    }

    public function getQuestionsProperty()
    {
        return DB::table('questions')->paginate(10);
    }

    public function getTotalQuestionsProperty()
    {
        return DB::table('questions')->count();
    }

    public function getCurrentPageProperty()
    {
        return Paginator::resolveCurrentPage();
    }

}
