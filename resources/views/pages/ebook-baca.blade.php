@php
    $pdf = asset('ebook/'.$e['slug'].'.pdf').'?v='.filemtime(public_path('ebook/'.$e['slug'].'.pdf'));
    $dir = 'img/ebook/halaman/'.$e['slug'].'/';
    $v = filemtime(public_path($dir.'1.webp'));
@endphp
@extends('layouts.app', ['title' => $e['tajuk'], 'description' => __('Baca :tajuk terus di laman Muafakat Care, selak halaman seperti buku. Percuma, tanpa perlu mendaftar.', ['tajuk' => $e['tajuk']])])
@section('content')
<section class="baca" id="baca">
    <div class="wrap">
        <div class="baca-kepala">
            <a class="baca-balik" href="{{ lr('ebook') }}">← {{ __('Semua eBook') }}</a>
            <h1>{{ $e['tajuk'] }}</h1>
            <p>{{ $e['sub'] }}</p>
        </div>
        <div class="baca-pentas">
            <div class="buku" id="buku">
                @for ($i = 1; $i <= $e['hal']; $i++)
                    <div class="muka"><img src="{{ asset($dir.$i.'.webp') }}?v={{ $v }}" alt="{{ $e['tajuk'] }}: {{ __('Muka surat :n', ['n' => $i]) }}" width="900" height="1277" @if ($i > 2) loading="lazy" @endif draggable="false"></div>
                @endfor
            </div>
        </div>
        <div class="baca-bar">
            <button type="button" class="baca-nav" id="baca-sebelum" aria-label="{{ __('Halaman sebelum') }}" hidden>‹</button>
            <span class="baca-kira" id="baca-kira" aria-live="polite" hidden>{{ __('Halaman') }} <b>1</b> / {{ $e['hal'] }}</span>
            <button type="button" class="baca-nav" id="baca-seterus" aria-label="{{ __('Halaman seterusnya') }}" hidden>›</button>
            <button type="button" class="btn btn-ghost" id="baca-penuh" hidden>{{ __('Skrin penuh') }}</button>
            <a class="btn btn-red" href="{{ $pdf }}" download="{{ $e['slug'] }}.pdf">{{ __('Muat Turun eBook') }}</a>
        </div>
        <p class="baca-petua" id="baca-petua" hidden>{{ __('Selak dengan menyeret penjuru halaman, leret di telefon, atau guna kekunci anak panah.') }}</p>
    </div>
</section>
<script src="{{ asset('js/page-flip.js') }}?v={{ filemtime(public_path('js/page-flip.js')) }}"></script>
<script>
(function () {
    var buku = document.getElementById('buku'), baca = document.getElementById('baca');
    if (!window.St || !buku) return;
    var tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var sebelum = document.getElementById('baca-sebelum'), seterus = document.getElementById('baca-seterus');
    var kira = document.getElementById('baca-kira'), penuh = document.getElementById('baca-penuh');
    baca.classList.add('selak');
    var pf = new St.PageFlip(buku, {
        width: 420, height: 596, size: 'stretch',
        minWidth: 240, maxWidth: 700, minHeight: 340, maxHeight: 994,
        showCover: true, maxShadowOpacity: 0.4, flippingTime: tenang ? 1 : 800, mobileScrollSupport: true
    });
    pf.loadFromHTML(buku.querySelectorAll('.muka'));
    var jumlah = pf.getPageCount();
    function kemas() {
        var i = pf.getCurrentPageIndex();
        var dua = pf.getOrientation() === 'landscape' && i > 0 && i + 1 < jumlah; // dua muka surat terbuka
        kira.querySelector('b').textContent = dua ? (i + 1) + '–' + (i + 2) : i + 1;
        sebelum.disabled = i === 0;
        seterus.disabled = i + (dua ? 2 : 1) >= jumlah;
        // Muat lebih awal beberapa halaman di hadapan supaya selakan tidak menunggu gambar.
        for (var n = i + 1; n <= Math.min(jumlah - 1, i + 4); n++) { var g = pf.getPage(n).getElement().querySelector('img'); if (g) g.loading = 'eager'; }
    }
    pf.on('flip', kemas); pf.on('changeOrientation', kemas);
    sebelum.addEventListener('click', function () { pf.flipPrev(); });
    seterus.addEventListener('click', function () { pf.flipNext(); });
    document.addEventListener('keydown', function (ev) {
        if (ev.target.closest('input, textarea, select')) return;
        if (ev.key === 'ArrowLeft') pf.flipPrev(); else if (ev.key === 'ArrowRight') pf.flipNext();
    });
    [sebelum, seterus, kira, document.getElementById('baca-petua')].forEach(function (el) { el.hidden = false; });
    if (baca.requestFullscreen) {
        penuh.hidden = false;
        penuh.addEventListener('click', function () { document.fullscreenElement ? document.exitFullscreen() : baca.requestFullscreen(); });
    }
    kemas();
})();
</script>
@endsection
