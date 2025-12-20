<?php

namespace App\Livewire\Admin\StockAdjusment;

use Livewire\Component;
use App\Livewire\Admin\Page;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\StockMutation;
use Carbon\Carbon;

class StockAdjusmentPage extends Page
{
    use WithPagination, WithoutUrlPagination;
    public $start_date;
    public $end_date;

    public function mount(): void
    {
        $this->start_date = Carbon::today()->toDateString();
        $this->end_date   = Carbon::today()->toDateString();
    }
    public function create():void
    {
        $this->redirect(route('cms.stockAdjusment.create'));
    }
    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }
    public function render()
    {
        return $this->cmsView('livewire.admin.stockAdjusment.stock-adjusment-page',
            [
                'stockAdjusments' => StockMutation::query()->whereBetween('history_date', [
                    Carbon::parse($this->start_date)->startOfDay(),
                    Carbon::parse($this->end_date)->endOfDay(),
                ])->where('type',StockMutation::TYPE_ADJUSTMENT)->with(['product'])->paginate(10)
        ]);
    }
}
