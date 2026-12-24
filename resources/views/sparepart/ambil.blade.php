@extends('adminlte::page')

@section('title', 'Ambil Part')

@section('content_header')
    <h1 class="h4 mb-0">Ambil Part</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <meta name="csrf-token" content="{{ csrf_token() }}">

            @if (session('berhasil'))
                <div class="alert alert-success" role="status">{{ session('berhasil') }}</div>
            @endif
            <div class="alert alert-danger d-none" role="alert" id="pesan-gagal"></div>

            {{-- Langkah 1: unit mana --}}
            <div id="panel-unit">
                <form method="GET" action="{{ route('sparepart.ambil') }}" class="input-group mb-2">
                    <input type="search" name="cari" id="cari-unit" value="{{ $cari }}" class="form-control"
                           placeholder="CBID atau nomor seri" aria-label="Cari CBID atau nomor seri">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari semua</button>
                    </div>
                </form>

                <button type="button" class="btn btn-outline-secondary btn-block mb-2" id="tombol-lain">
                    Bukan untuk unit pelanggan
                </button>
                <div class="card card-body d-none" id="isian-lain">
                    <label for="keterangan">Dipakai untuk apa?</label>
                    <input type="text" id="keterangan" class="form-control mb-2" maxlength="500"
                           placeholder="mis. unit pinjaman, stok meja kerja">
                    <button type="button" class="btn btn-primary btn-block" id="tombol-lanjut">Pilih part</button>
                </div>

                <div class="list-group mb-3">
                    @forelse ($daftarUnit as $baris)
                        <button type="button" class="list-group-item list-group-item-action pilih-unit"
                                data-id="{{ $baris->id }}"
                                data-judul="{{ $baris->cbid }} · {{ $baris->merek }} {{ $baris->model }}"
                                data-cocok="{{ implode(',', $baris->cocok) }}">
                            <strong>{{ $baris->cbid }} · {{ $baris->merek }} {{ $baris->model }}</strong><br>
                            <span>{{ $baris->serial }}</span><br>
                            <small class="text-muted">{{ $baris->pelanggan }}</small>
                        </button>
                    @empty
                        <div class="list-group-item text-muted">Tidak ada unit yang cocok.</div>
                    @endforelse
                </div>

                @if ($riwayat->isNotEmpty())
                    <h2 class="h6">Pengambilan terakhir</h2>
                    <ul class="list-group mb-3">
                        @foreach ($riwayat as $unit)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="mr-2">
                                    {{ optional($unit->jenis)->nama }} {{ $unit->serial }}<br>
                                    <small class="text-muted">
                                        @if ($unit->cbid)
                                            CB {{ $unit->cbid }}
                                        @elseif ($unit->check_book_id)
                                            Check Book tidak ditemukan
                                        @else
                                            {{ $unit->keterangan }}
                                        @endif
                                        @if ($unit->diambil_pada)
                                            · {{ $unit->diambil_pada->copy()->timezone('Asia/Jakarta')->format('d M H:i') }}
                                        @endif
                                    </small>
                                </div>
                                @if ($unit->boleh_batal)
                                    <button type="button" class="btn btn-outline-danger btn-sm batal-ambil"
                                            data-url="{{ route('sparepart.ambil.batal', $unit->id) }}">Batal</button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Langkah 2: part apa --}}
            <div id="panel-part" class="d-none">
                <button type="button" class="btn btn-link px-0" id="tombol-kembali">
                    <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Ganti unit
                </button>
                <p class="font-weight-bold mb-2" id="judul-unit"></p>
                <input type="search" id="cari-part" class="form-control mb-2" placeholder="Cari part"
                       aria-label="Cari part">

                <ul class="list-group mb-3" id="daftar-part">
                    @foreach ($daftarJenis as $jenis)
                        <li class="list-group-item baris-part" data-jenis="{{ $jenis->id }}"
                            data-habis="{{ $jenis->sisa === 0 ? 1 : 0 }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="mr-2">
                                    <span class="nama-part">{{ $jenis->nama }}</span>
                                    <span class="badge badge-success d-none tanda-cocok">cocok</span><br>
                                    <small class="text-muted">Sisa {{ $jenis->sisa }}</small>
                                </div>
                                @if ($jenis->sisa === 0)
                                    <span class="badge badge-secondary">Habis</span>
                                @elseif ($jenis->berseri)
                                    <button type="button" class="btn btn-outline-primary pilih-seri">Pilih S/N</button>
                                @else
                                    <button type="button" class="btn btn-primary ambil">Ambil</button>
                                @endif
                            </div>
                            @if ($jenis->berseri && $jenis->sisa > 0)
                                <div class="daftar-seri d-none mt-2">
                                    @foreach ($unitBerseri->get($jenis->id, []) as $unit)
                                        <button type="button" class="btn btn-primary btn-block ambil"
                                                data-unit="{{ $unit->id }}">Ambil {{ $unit->serial ?: '#' . $unit->id }}</button>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
@stop

@section('js')
    <script type="text/javascript">
        $(document).ready(function () {
            var urlAmbil = @json(route('sparepart.ambil'));
            var cari = @json($cari);
            // '' berarti bukan untuk unit pelanggan
            var checkBookId = '';

            function bukaPart(judul, cocok) {
                var $daftar = $('#daftar-part');

                // cocok dengan model unit dulu, yang habis paling bawah, sisanya urut nama
                var baris = $daftar.children().get();
                baris.sort(function (a, b) {
                    function bobot(el) {
                        return ($(el).data('habis') ? 2 : 0)
                            + ($.inArray(String($(el).data('jenis')), cocok) === -1 ? 1 : 0);
                    }
                    return bobot(a) - bobot(b)
                        || $(a).find('.nama-part').text().localeCompare($(b).find('.nama-part').text());
                });
                $daftar.append(baris);

                $daftar.children().each(function () {
                    var sama = $.inArray(String($(this).data('jenis')), cocok) !== -1;
                    $(this).find('.tanda-cocok').toggleClass('d-none', !sama);
                });

                $('#judul-unit').text(judul);
                $('#panel-unit').addClass('d-none');
                $('#panel-part').removeClass('d-none');
                window.scrollTo(0, 0);
            }

            function kirim(url, metode, data, sesudah) {
                var $tombol = $('.ambil, .batal-ambil').prop('disabled', true);
                $('#pesan-gagal').addClass('d-none');

                $.ajax({
                    url: url,
                    method: metode,
                    data: data,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
                }).done(sesudah).fail(function (xhr) {
                    var isi = xhr.responseJSON || {};
                    var pesan = isi.errors
                        ? $.map(isi.errors, function (daftar) { return daftar[0]; }).join(' ')
                        : (isi.message || 'Gagal menyimpan. Periksa sambungan lalu coba lagi.');

                    $('#pesan-gagal').text(pesan).removeClass('d-none');
                    $tombol.prop('disabled', false);
                    window.scrollTo(0, 0);
                });
            }

            // muat ulang tetap di unit yang sama, supaya part kedua tinggal satu ketukan
            function muatUlang(pilihan) {
                var param = {};
                if (cari !== '') { param.cari = cari; }
                if (pilihan) { $.extend(param, pilihan); }
                var query = $.param(param);
                window.location.href = urlAmbil + (query ? '?' + query : '');
            }

            $('.pilih-unit').on('click', function () {
                checkBookId = $(this).data('id');
                bukaPart($(this).data('judul'), String($(this).data('cocok')).split(','));
            });

            $('#tombol-lain').on('click', function () {
                $('#isian-lain').toggleClass('d-none');
                $('#keterangan').focus();
            });

            $('#tombol-lanjut').on('click', function () {
                var keterangan = $.trim($('#keterangan').val());
                if (keterangan === '') {
                    $('#keterangan').addClass('is-invalid').focus();
                    return;
                }
                $('#keterangan').removeClass('is-invalid');
                checkBookId = '';
                bukaPart('Bukan untuk unit pelanggan: ' + keterangan, []);
            });

            $('#tombol-kembali').on('click', function () {
                $('#panel-part').addClass('d-none');
                $('#panel-unit').removeClass('d-none');
            });

            $('#cari-part').on('input', function () {
                var teks = $(this).val().toLowerCase();
                $('.baris-part').each(function () {
                    $(this).toggle($(this).find('.nama-part').text().toLowerCase().indexOf(teks) !== -1);
                });
            });

            // saring daftar yang sudah ada sambil mengetik; "Cari semua" menjangkau status lain
            $('#cari-unit').on('input', function () {
                var teks = $(this).val().toLowerCase();
                $('.pilih-unit').each(function () {
                    $(this).toggleClass('d-none', $(this).text().toLowerCase().indexOf(teks) === -1);
                });
            });

            $('.pilih-seri').on('click', function () {
                $(this).closest('.baris-part').find('.daftar-seri').toggleClass('d-none');
            });

            $('.ambil').on('click', function () {
                var data = {
                    sparepart_type_id: $(this).closest('.baris-part').data('jenis'),
                    sparepart_unit_id: $(this).data('unit') || '',
                    check_book_id: checkBookId,
                    keterangan: checkBookId === '' ? $.trim($('#keterangan').val()) : ''
                };

                kirim(urlAmbil, 'POST', data, function () {
                    if (checkBookId === '') {
                        sessionStorage.setItem('ambil-keterangan', data.keterangan);
                        muatUlang({lain: 1});
                    } else {
                        muatUlang({unit: checkBookId});
                    }
                });
            });

            $('.batal-ambil').on('click', function () {
                if (!window.confirm('Batalkan pengambilan ini?')) {
                    return;
                }
                kirim($(this).data('url'), 'DELETE', {}, function () { muatUlang(); });
            });

            // kembali ke unit yang baru saja dipakai
            var alamat = new URLSearchParams(window.location.search);
            if (alamat.get('unit')) {
                $('.pilih-unit[data-id="' + parseInt(alamat.get('unit'), 10) + '"]').trigger('click');
            } else if (alamat.get('lain')) {
                $('#keterangan').val(sessionStorage.getItem('ambil-keterangan') || '');
                $('#isian-lain').removeClass('d-none');
                $('#tombol-lanjut').trigger('click');
            }
        });
    </script>
@stop
