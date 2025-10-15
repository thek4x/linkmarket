<?php

namespace App\Livewire\Panel;

use App\Enum\Panel\LinkStatusEnum;
use App\Models\LinksModel;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class LinksTable extends PowerGridComponent
{
    public string $tableName = 'links-table-qomphr-table';

    public function setUp(): array
    {
        $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return LinksModel::query()->with('options');
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('link')
            ->add('link_html', function (LinksModel $model) {
                return '<a href="' . e($model->link) . '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-danger">' . e($model->link) . '</a>';
            })
            ->add('status')
            ->add('status_formatted', function (LinksModel $model) {
                return LinkStatusEnum::labelFrom($model->status);
            })
            ->add('options.yontem')
            ->add('created_at');
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id'),
            Column::make('Ekli link', 'link_html')
                ->sortable()
                ->searchable(),
            Column::make('Durumu', 'status_formatted')->placeholder('durum bilgisi')
                ->sortable()
                ->searchable(),
            Column::add()->title('Yöntem')->field('options.yontem'),
            Column::make('Eklenme Tarihi', 'created_at')
                ->sortable()
                ->searchable(),


            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [];
    }

    #[\Livewire\Attributes\On('check')]
    public function check($id)
    {
        // test için
        info("Check event çalıştı! ID: " . $id);

        // veya bir işlem
        $link = LinksModel::find($id);
        if ($link) {
            $link->status = 'kontrol edildi';
            $link->save();
        }
        $this->js('toastr.success("Link kontrol edildi! ID: ' . $id . '")');
        $this->dispatch('pg:eventRefresh-LinksTable');
    }

    public function actions(LinksModel $row): array
    {
        return [
            Button::add('edit')
                ->slot('Düzenle')
                ->id()
                ->class('btn btn-primary')
                ->route('panel.links.edit', ['link' => $row->id]),
            Button::add('delete')
                ->slot('Sil')
                ->id()
                ->class('btn btn-danger')
                ->route('panel.links.delete', ['link' => $row->id]),
            Button::add('check')
                ->class('btn btn-info')
                ->slot('Check Link')
                ->tooltip('Linki kontrol et')
                ->dispatch('check', ['id' => $row->id]),
                
                


        ];
    }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
