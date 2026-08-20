{{--
    Partial chip kategori (jenis buku).
    Variabel yang dibutuhkan:
    - $kategori_list : daftar semua kategori (Collection of string)
    - $selected      : array kategori yang sedang aktif dipilih (bisa lebih dari 1 / filter kombinasi)
    - $keyword       : kata kunci pencarian yang sedang aktif (untuk auto-suggest highlight)
    - $routeName     : nama route tujuan ('mainpage' atau 'peminjamanpage')

    Setiap chip tetap berupa link <a> asli (jalan tanpa JS, full reload), tapi juga
    dilengkapi data-attribute supaya JS di navtop.blade.php bisa meng-intercept klik
    dan melakukan filter kombinasi (kata kunci + multi kategori) lewat AJAX tanpa reload.
--}}
@php
    $currentQuery = request()->except(['page']);
@endphp

@if ($kategori_list->count() > 0)
<div class="kategori-chip-row">
    <span class="kategori-chip-label">Kategori:</span>
    @foreach ($kategori_list as $kategori)
        @php
            $isSelected = in_array($kategori, $selected, true);
            $isSuggested = !$isSelected && $keyword !== '' && stripos($kategori, $keyword) !== false;

            $newSelected = $isSelected
                ? array_values(array_diff($selected, [$kategori]))
                : array_merge($selected, [$kategori]);

            $chipQuery = $currentQuery;
            $chipQuery['kategori'] = $newSelected;
        @endphp
        <a href="{{ route($routeName, $chipQuery) }}"
            class="kategori-chip {{ $isSelected ? 'active' : '' }} {{ $isSuggested ? 'suggested' : '' }}"
            data-kategori="{{ $kategori }}"
            data-selected="{{ $isSelected ? '1' : '0' }}"
            title="{{ $isSelected ? 'Klik untuk hapus dari filter' : 'Klik untuk tambah ke filter' }}">
            @if ($isSelected)
                <span class="material-symbols-outlined kategori-chip-check">check</span>
            @endif
            {{ $kategori }}
        </a>
    @endforeach

    @if (count($selected) > 0)
        @php
            $clearQuery = $currentQuery;
            unset($clearQuery['kategori']);
        @endphp
        <a href="{{ route($routeName, $clearQuery) }}" class="kategori-chip kategori-chip-clear" data-clear-kategori="1">
            Hapus filter kategori <span aria-hidden="true">&times;</span>
        </a>
    @endif
</div>
@endif
