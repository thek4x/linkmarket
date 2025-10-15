@extends('panel.layout.app')
@section('content')
    <div class="container-xl pt-5">

        <x-sessionMessage />
        <div class="col-10 m-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kullanıcı Listesi</h3>
                </div>
                <div class="card-body">
                    <livewire:panel.user-table />

                </div>
            </div>
        </div>
        {{-- Livewire bileşeni kullanıcı tablosunu gösterir --}}

    </div>
@endsection
