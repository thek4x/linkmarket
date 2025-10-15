@extends('panel.layout.app')
@section('content')
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-8 m-auto">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Üyelik Paketi Formu</h3>
                    </div>
                    <form method="POST" action="{{ $viewInfo['route'] }}" id="ajaxForm">
                        @csrf
                        @method($viewInfo['method'])
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Paket Adı <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $package->name ?? '') }}" required
                                    placeholder="Örn: 30 Günlük Premium">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Paket Açıklaması</label>
                                <textarea class="form-control" id="description" name="description" rows="3"
                                    placeholder="Paketin kısa bir açıklaması. virgüllü yazınca madde sayılır">{{ old('description', $package->description ?? '') }}</textarea>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Fiyat (TL) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0"
                                        class="form-control @error('price') is-invalid @enderror" id="price"
                                        name="price" value="{{ old('price', $package->price ?? '0.00') }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="duration_days" class="form-label">Süre (Gün) <span
                                            class="text-danger">*</span></label>
                                    <select name="duration_days" id="duration_days" class="form-select mb-2">
                                        <option value="15" @selected(old('duration_days', $package->duration_days ?? '') == 15)>15 Gün</option>
                                        <option value="30" @selected(old('duration_days', $package->duration_days ?? '') == 30)>30 Gün</option>
                                        <option value="60" @selected(old('duration_days', $package->duration_days ?? '') == 60)>60 Gün</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label required">
                                        Kredi
                                        <span class="badge bg-azure ms-2 text-white"
                                            id="credit-badge">{{ old('base_credits', $package->base_credits ?? 5) }}</span>
                                    </label>
                                    <input type="range" class="form-range @error('base_credits') is-invalid @enderror"
                                        name="base_credits" id="credit-range" min="0" max="500" step="0"
                                        value="{{ old('base_credits', $package->base_credits ?? 5) }}"
                                        oninput="document.getElementById('credit-badge').textContent=this.value" required>
                                    <div class="d-flex justify-content-between small text-secondary">
                                        <span>0</span><span>100</span>
                                    </div>
                                    @error('base_credits')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>


                            </div>

                            <hr>

                            <div class="mb-3 form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" @checked(old('is_active', $package->is_active ?? true))>
                                <label class="form-check-label" for="is_active">
                                    Paket Satışta (Aktif)
                                </label>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection
