@extends('panel.layout.app')
@section('content')
    <div class="container-xl pt-5">

        <x-sessionMessage />
        <div class="col-10 m-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $payment->user->name }} Ödeme Bildirimi</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Paket</th>
                            <td>{{ $payment->package->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Ödeme Yöntemi</th>
                            <td>{{ $payment->method }}</td>
                        </tr>
                        <tr>
                            <th>Cüzdan Adresi</th>
                            <td>{{ $payment->wallet_address }}</td>
                        </tr>
                        <tr>
                            <th>Ödeme Hash</th>
                            <td>{{ $payment->payment_hash ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>SS</th>
                            <td>
                                @if ($payment->ss)
                                    <a href="{{ asset('storage/' . $payment->ss) }}" target="_blank"
                                        width="250">Görüntüle</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Ödeme Durumu</th>
                            <td>
                                {!! App\Enum\Panel\PaymentStatusEnum::labelFrom($payment->payment_status) !!}
                            </td>
                        </tr>
                        <tr>
                            <th>Oluşturulma Tarihi</th>
                            <td>{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Ödeme İşlemleri</th>
                            <form action="{{ route('panel.payments.update', ['payment' => $payment->id]) }}" id="ajaxForm">
                                @method('PUT')
                                @if (!$payment->payment_status)
                                    <input type="hidden" name="payment_status" value="1" />
                                    <td><button class="btn btn-md btn-success">Ödemeyi Onayla</button></td>
                                @else
                                    <input type="hidden" name="payment_status" value="0" />
                                    <td><button class="btn btn-md btn-danger">Ödemeyi İptal Et</button></td>
                                @endif
                            </form>
                        </tr>
                    </table>

                </div>
            </div>
        </div>
    @endsection
