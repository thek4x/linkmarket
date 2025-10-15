@extends('panel.layout.app')

@section('content')
    <div class="container-xl pt-5">

        {{-- Session mesajlarını göstermek için component --}}
        <x-sessionMessage />

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Kullanıcı Düzenle: {{ $user->name }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('panel.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kullanıcı Adı Alanı --}}
                    <div class="mb-3">
                        <label class="form-label" for="name">Kullanıcı Adı</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- E-posta Alanı --}}
                    <div class="mb-3">
                        <label class="form-label" for="email">E-posta Adresi</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Şifre Alanı (Opsiyonel Güncelleme) --}}
                    <div class="mb-3">
                        <label class="form-label" for="password">Şifre (Değiştirmek istemiyorsanız boş bırakın)</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">
                            Kredi
                            <span class="badge bg-azure ms-2 text-white"
                                id="credit-badge">{{ $user?->kredi ?? old('kredi', 5) }}</span>
                        </label>
                        <input type="range" class="form-range @error('kredi') is-invalid @enderror" name="kredi"
                            id="credit-range" min="0" max="100" step="1"
                            value="{{ $user?->kredi ?? old('kredi', 5) }}"
                            oninput="document.getElementById('credit-badge').textContent=this.value" required>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>0</span><span>100</span>
                        </div>
                        @error('credit')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Kaydet Butonu --}}
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>
                            Değişiklikleri Kaydet
                        </button>
                        <a href="#" class="btn btn-secondary ms-2">
                            <i class="ti ti-arrow-left me-2"></i>
                            Geri Dön
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
