<?php

namespace App\Livewire;

use App\Enum\Panel\PaymentStatusEnum;
use App\Models\PackagesModel;
use App\Models\PaymentNotifyModel;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class PaymentNotify extends PowerGridComponent
{
    public string $tableName = 'payment-notify-cyoe7u-table';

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
        return PaymentNotifyModel::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('user.name')
            ->add('package.name')
            ->add('package.name_formatted', function (PaymentNotifyModel $payment) {
                return '<span class="badge bg-success text-white">' . $payment->package->name . '</span>';
            })
            ->add('payment_status', function (PaymentNotifyModel $payment) {
                return PaymentStatusEnum::labelFrom($payment->payment_status);
            })
            ->add('created_at', function (PaymentNotifyModel $payment) {
                return $payment->created_at->format('d.m.Y H:i:s');
            });
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id'),
            Column::make('Kullanıcı', 'user.name'),
            Column::make('Aldığı Paket', 'package.name_formatted'),
            Column::make('Ödeme', 'payment_status'),
            Column::make('Bildirim Tarihi', 'created_at')
                ->sortable()
                ->searchable(),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert(' . $rowId . ')');
    }

    public function actions(PaymentNotifyModel $row): array
    {
        return [
            Button::add('view')
                ->slot('Görüntüle')
                ->id()
                ->class('btn btn-sm btn-primary')
                ->route('panel.payments.show', ['payment' => $row->id])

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
