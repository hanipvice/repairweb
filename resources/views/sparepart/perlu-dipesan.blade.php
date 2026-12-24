@extends('adminlte::page')

@section('title', 'Sparepart Perlu Dipesan')

@section('content_header')
    <h1>Sparepart Perlu Dipesan</h1>
@stop

@section('content')
    @php($bolehUbah = auth()->user()->canModifyData())

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (session('berhasil'))
        <div class="alert alert-success" role="status">{{ session('berhasil') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('sparepart.stok') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Stok Sparepart
                </a>
                @if ($bolehUbah)
                    {{-- untuk jenis yang belum menipis, atau barang yang datang tanpa pesanan --}}
                    <button type="button" class="btn btn-outline-primary btn-sm aksi" data-aksi="pesan">
                        Pesan jenis lain
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm aksi" data-aksi="terima">
                        Terima barang tanpa pesanan
                    </button>
                @endif
            </div>

            <p class="text-muted">
                Sisa sudah mencapai batas minimum dan belum ada unit yang sedang dipesan.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-perlu-dipesan">
                    <thead>
                        <tr>
                            <th>Nama Part</th>
                            <th>Merek</th>
                            <th>Model Cocok</th>
                            <th>Sisa</th>
                            <th>Batas Minimum</th>
                            @if ($bolehUbah)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarJenis as $jenis)
                            <tr>
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->brand ?? '-' }}</td>
                                <td>{{ $jenis->model_cocok ?? '-' }}</td>
                                <td>{{ $jenis->sisa }}</td>
                                <td>{{ $jenis->batas_minimum }}</td>
                                @if ($bolehUbah)
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm aksi" data-aksi="pesan"
                                                data-jenis="{{ $jenis->id }}">Tandai dipesan</button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($bolehUbah)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Sedang Dipesan</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Nama Part</th>
                                <th>Merek</th>
                                <th>Sisa</th>
                                <th>Dipesan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sedangDipesan as $jenis)
                                <tr>
                                    <td>{{ $jenis->nama }}</td>
                                    <td>{{ $jenis->brand ?? '-' }}</td>
                                    <td>{{ $jenis->sisa }}</td>
                                    <td>{{ $jenis->dipesan }}</td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm aksi tombol-terima"
                                                data-aksi="terima" data-jenis="{{ $jenis->id }}"
                                                data-jumlah="{{ $jenis->dipesan }}">Terima</button>
                                        <button type="button" class="btn btn-outline-danger btn-sm aksi tombol-batal-pesan"
                                                data-aksi="batal" data-jenis="{{ $jenis->id }}"
                                                data-jumlah="{{ $jenis->dipesan }}">Batal pesan</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">Tidak ada pesanan terbuka.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    @if ($bolehUbah)
        <div class="modal fade" id="modal-aksi" tabindex="-1" aria-labelledby="judul-aksi" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-aksi">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-aksi"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="pesan-gagal"></div>

                        <div class="form-group">
                            <label for="aksi-jenis">Jenis part</label>
                            <select id="aksi-jenis" class="form-control" required>
                                <option value="">Pilih jenis part</option>
                                @foreach ($semuaJenis as $jenis)
                                    <option value="{{ $jenis->id }}" data-berseri="{{ $jenis->berseri ? 1 : 0 }}">{{ $jenis->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="aksi-jumlah">Jumlah</label>
                            <input type="number" id="aksi-jumlah" class="form-control" min="1" required>
                        </div>
                        <div class="form-group d-none" id="isian-serial">
                            <label for="aksi-serial">Nomor seri, satu per baris</label>
                            <textarea id="aksi-serial" class="form-control" rows="4"></textarea>
                        </div>
                        <fieldset class="form-group d-none" id="isian-sisa">
                            <legend class="col-form-label">Bila yang datang kurang dari pesanan, sisanya</legend>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sisa_pesanan" id="sisa-dipesan"
                                       value="{{ \App\Support\Sparepart\StatusUnit::DIPESAN }}" checked>
                                <label class="form-check-label" for="sisa-dipesan">masih ditunggu</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sisa_pesanan" id="sisa-batal"
                                       value="{{ \App\Support\Sparepart\StatusUnit::BATAL }}">
                                <label class="form-check-label" for="sisa-batal">dibatalkan</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="tombol-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}"/>
@stop

@section('js')
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#tabel-perlu-dipesan').DataTable({
                pageLength: 100,
                order: [[0, 'asc']]
            });

            var daftarAksi = {
                pesan: {judul: 'Tandai dipesan', url: @json(route('sparepart.pesan')), metode: 'POST'},
                batal: {judul: 'Batal pesan', url: @json(route('sparepart.pesan.batal')), metode: 'DELETE'},
                terima: {judul: 'Terima barang', url: @json(route('sparepart.terima')), metode: 'POST'}
            };
            var aksi = 'pesan';

            function aturIsian() {
                var berseri = $('#aksi-jenis option:selected').data('berseri') === 1;
                $('#isian-serial').toggleClass('d-none', !(aksi === 'terima' && berseri));
                $('#isian-sisa').toggleClass('d-none', aksi !== 'terima');
            }

            // delegasi: DataTables menggambar ulang barisnya
            $(document).on('click', '.aksi', function () {
                aksi = $(this).data('aksi');
                $('#form-aksi')[0].reset();
                $('#pesan-gagal').addClass('d-none');
                $('#tombol-simpan').prop('disabled', false);
                $('#judul-aksi').text(daftarAksi[aksi].judul);
                $('#aksi-jenis').val($(this).data('jenis') || '');
                $('#aksi-jumlah').val($(this).data('jumlah') || 1);
                aturIsian();
                $('#modal-aksi').modal('show');
            });

            $('#aksi-jenis').on('change', aturIsian);

            $('#form-aksi').on('submit', function (e) {
                e.preventDefault();

                var data = {
                    sparepart_type_id: $('#aksi-jenis').val(),
                    jumlah: $('#aksi-jumlah').val()
                };
                if (aksi === 'terima') {
                    data.sisa_pesanan = $('input[name="sisa_pesanan"]:checked').val();
                    if (!$('#isian-serial').hasClass('d-none')) {
                        data.serial = $.grep($('#aksi-serial').val().split('\n'), function (baris) {
                            return $.trim(baris) !== '';
                        });
                    }
                }

                $('#tombol-simpan').prop('disabled', true);
                $('#pesan-gagal').addClass('d-none');

                $.ajax({
                    url: daftarAksi[aksi].url,
                    method: daftarAksi[aksi].metode,
                    data: data,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
                }).done(function () {
                    window.location.reload();
                }).fail(function (xhr) {
                    var isi = xhr.responseJSON || {};
                    var pesan = isi.errors
                        ? $.map(isi.errors, function (daftar) { return daftar[0]; }).join(' ')
                        : (isi.message || 'Gagal menyimpan. Periksa sambungan lalu coba lagi.');

                    $('#pesan-gagal').text(pesan).removeClass('d-none');
                    $('#tombol-simpan').prop('disabled', false);
                });
            });
        });
    </script>
@stop
