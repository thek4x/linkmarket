@extends('panel.layout.app')
@section('content')
    <div class="container-xl pt-5">
        <div class="row row-cards">
            <div class="col-12">

                <form class="card" method="POST"
                    action="{{ Route::is('*.create') ? route('panel.links.create') : route('panel.links.update', $link?->id) }}"
                    id="linkSubmitForm" novalidate>
                    @csrf
                    @method(Route::is('*.create') ? 'POST' : 'PUT')

                    <div class="card-header">
                        <h3 class="card-title">Link Bilgileri</h3>
                    </div>

                    <div class="card-body">
                        <x-errors-any />
                        {{-- Link (URL) --}}
                        <div class="mb-3">
                            <label class="form-label required">Link</label>
                            <div class="input-group">
                                <span class="input-group-text">https://</span>
                                <input type="text" name="link" inputmode="url"
                                    class="form-control @error('link') is-invalid @enderror" placeholder="ornek.com/sayfa"
                                    value="{{ $link?->link ?? old('link') }}" required>
                            </div>
                            <div class="form-hint">Alan adını veya tam yolu girin. Protokol otomatik “https://”.</div>
                            @error('link')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- DA --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    Domain Authority (DA)
                                    <span class="badge bg-blue ms-2 text-white" id="da-badge">{{ old('da', 30) }}</span>
                                </label>
                                <input type="range" class="form-range @error('da') is-invalid @enderror" name="da"
                                    id="da-range" min="0" max="100" step="1"
                                    value="{{ $link?->options?->da ?? old('da', 30) }}"
                                    oninput="document.getElementById('da-badge').textContent=this.value" required>
                                <div class="d-flex justify-content-between small text-secondary">
                                    <span>0</span><span>100</span>
                                </div>
                                @error('da')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PA --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    Page Authority (PA)
                                    <span class="badge bg-blue ms-2 text-white" id="pa-badge">{{ old('pa', 25) }}</span>
                                </label>
                                <input type="range" class="form-range @error('pa') is-invalid @enderror" name="pa"
                                    id="pa-range" min="0" max="100" step="1"
                                    value="{{ $link?->options?->pa ?? old('pa', 25) }}"
                                    oninput="document.getElementById('pa-badge').textContent=this.value" required>
                                <div class="d-flex justify-content-between small text-secondary">
                                    <span>0</span><span>100</span>
                                </div>
                                @error('pa')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Skor --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    spam
                                    <span class="badge bg-green ms-2 text-white"
                                        id="score-badge">{{ old('spam', 50) }}</span>
                                </label>
                                <input type="range" class="form-range @error('spam') is-invalid @enderror" name="spam"
                                    id="score-range" min="0" max="100" step="1"
                                    value="{{ $link?->options?->spam ?? old('spam', 50) }}"
                                    oninput="document.getElementById('score-badge').textContent=this.value" required>
                                <div class="d-flex justify-content-between small text-secondary">
                                    <span>0</span><span>100</span>
                                </div>
                                @error('spam')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kredi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    Kredi
                                    <span class="badge bg-azure ms-2 text-white"
                                        id="credit-badge">{{ old('kredi', 0) }}</span>
                                </label>
                                <input type="range" class="form-range @error('kredi') is-invalid @enderror" name="kredi"
                                    id="credit-range" min="0" max="100" step="1"
                                    value="{{ $link?->options?->kredi ?? old('kredi', 5) }}"
                                    oninput="document.getElementById('credit-badge').textContent=this.value" required>
                                <div class="d-flex justify-content-between small text-secondary">
                                    <span>0</span><span>100</span>
                                </div>
                                @error('credit')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Yöntem</label>
                                <div class="col-6 float-start">
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" name="yontem" value="php"
                                            @isset($link?->options) ? @checked($link?->options?->yontem == 'php') : 'checked' @endisset />
                                        <span class="form-check-label">PHP</span>
                                    </label>
                                </div>
                                <div class="col-6 float-start">
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" name="yontem" value="js"
                                            @isset($link?->options) ? @checked($link?->options?->yontem == 'js') : '' @endisset />
                                        <span class="form-check-label">JS</span>
                                    </label>
                                </div>

                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Eklenecek kod alanı</label>
                                <div id="inject_code" style="height:300px;width:100%;">
                                    {{ $link?->options?->kod ?? '' }}
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            {{-- Not: Opsiyonel açıklama --}}
                            <div class="mb-2">
                                <label class="form-label">Not (opsiyonel)</label>
                                <textarea name="note" rows="2" class="form-control @error('note') is-invalid @enderror"
                                    placeholder="İçerik, kategori, niş vb. notlar…">{{ $link?->options?->note ?? old('note') }}</textarea>
                                @error('note')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label required">Durum</label>
                                <label class="form-colorinput">
                                    <input name="color" type="checkbox" value="azure" class="form-colorinput-input"
                                        @if (Route::is('*.edit')) @checked($link?->status) @else {{ 'checked' }} @endif /><span
                                        class="form-colorinput-color bg-azure"></span>
                                </label>
                            </div>

                        </div>

                    </div>


                    <div class="card-footer d-flex">
                        <a href="{{ url()->previous() }}" class="btn btn-link">Vazgeç</a>
                        <button type="submit" class="btn btn-primary ms-auto submitBtn">
                            Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.3/ace.js"></script>
        <script>
            const editor = ace.edit("inject_code");
            editor.setTheme("ace/theme/monokai");
            editor.session.setMode("ace/mode/php");
            editor.setOptions({
                fontSize: "14px",
                showPrintMargin: false
            });
        </script>
        {{-- Basit senkronizasyon: sayfa yüklendiğinde badge'leri güncelle --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                ['da', 'pa', 'score', 'credit'].forEach(function(k) {
                    var r = document.getElementById(k + '-range');
                    var b = document.getElementById((k === 'score' ? 'score' : k) + '-badge');
                    if (r && b) b.textContent = r.value;
                });
            });
        </script>
    @endpush
    </div>
@endsection
