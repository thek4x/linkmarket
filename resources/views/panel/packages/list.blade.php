@extends('panel.layout.app')
@section('content')
    <div class="col-10 row row-cards" style="margin:0 auto;">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Üyelik Paketleri</h3>
                <div class="ms-auto">
                    <a href="{{ route('panel.packages.create') }}" class="btn btn-primary">Yeni Paket Ekle</a>
                </div>
            </div>
            <div class="card-body row">
                @foreach ($list as $package)
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white justify-content-center">
                                <h3 class="card-title">Paket {{ $package->name }}</h3>
                            </div>
                            <div class="card-body text-center">
                                <p class="card-text">{{ $package->description }}</p>
                                <p class="card-text"><strong>Fiyat:</strong> {{ $package->price }} ₺</p>
                                <div class="row">
                                    <div class="col"><a href="{{ route('panel.packages.show', $package->id) }}"
                                            class="btn btn-primary w-75">Detaylar</a></div>
                                    <div class="col"><a href="#" class="btn btn-danger w-75 swall_delete"
                                            data-id="{{ $package->id }}"
                                            data-route="{{ route('panel.packages.delete') }}">Sil</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                  
                @endforeach
            </div>
        </div>

    </div>
@endsection
