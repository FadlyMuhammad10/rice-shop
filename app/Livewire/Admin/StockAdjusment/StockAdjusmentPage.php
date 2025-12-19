<?php

namespace App\Livewire\Admin\StockAdjusment;

use Livewire\Component;
use App\Livewire\Admin\Page;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\StockMutation;

class StockAdjusmentPage extends Page
{
    use WithPagination, WithoutUrlPagination;

    public function create():void
    {
        $this->redirect(route('cms.stockAdjusment.create'));
    }
    public function render()
    {
        return $this->cmsView('livewire.admin.stockAdjusment.stock-adjusment-page',
            [
                'stockAdjusments' => StockMutation::where('type',StockMutation::TYPE_ADJUSTMENT)->with(['product'])->paginate(10)
        ]);
    }
}
