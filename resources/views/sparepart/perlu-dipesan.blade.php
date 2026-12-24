@extends('adminlte::page')

@section('title', 'Reorder List')

@section('content_header')
    <h1>Reorder List</h1>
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
                    <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Stock List
                </a>
                @if ($bolehUbah)
                    {{-- untuk jenis yang belum menipis, atau barang yang datang tanpa pesanan --}}
                    <button type="button" class="btn btn-outline-primary btn-sm aksi" data-aksi="pesan">
                        Order another part type
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm aksi" data-aksi="terima">
                        Receive goods without an order
                    </button>
                @endif
            </div>

            <p class="text-muted">
                Stock has reached the reorder level and nothing is on order yet.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-perlu-dipesan">
                    <thead>
                        <tr>
                            <th>Part Name</th>
                            <th>Brand</th>
                            <th>Fits Model</th>
                            <th>In Stock</th>
                            <th>Reorder Level</th>
                            @if ($bolehUbah)
                                <th>Actions</th>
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
                                                data-jenis="{{ $jenis->id }}">Mark as ordered</button>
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
                <h2 class="card-title">On Order</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Part Name</th>
                                <th>Brand</th>
                                <th>In Stock</th>
                                <th>On Order</th>
                                <th>Actions</th>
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
                                                data-jumlah="{{ $jenis->dipesan }}">Receive</button>
                                        <button type="button" class="btn btn-outline-danger btn-sm aksi tombol-batal-pesan"
                                                data-aksi="batal" data-jenis="{{ $jenis->id }}"
                                                data-jumlah="{{ $jenis->dipesan }}">Cancel order</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">No open orders.</td>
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
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="pesan-gagal"></div>

                        <div class="form-group">
                            <label for="aksi-jenis">Part type</label>
                            <select id="aksi-jenis" class="form-control" required>
                                <option value="">Choose a part type</option>
                                @foreach ($semuaJenis as $jenis)
                                    <option value="{{ $jenis->id }}" data-berseri="{{ $jenis->berseri ? 1 : 0 }}">{{ $jenis->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="aksi-jumlah">Quantity</label>
                            <input type="number" id="aksi-jumlah" class="form-control" min="1" required>
                        </div>
                        <div class="form-group d-none" id="isian-serial">
                            <label for="aksi-serial">Serial numbers, one per line</label>
                            <textarea id="aksi-serial" class="form-control" rows="4"></textarea>
                        </div>
                        <fieldset class="form-group d-none" id="isian-sisa">
                            <legend class="col-form-label">If fewer arrive than were ordered, the rest are</legend>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sisa_pesanan" id="sisa-dipesan"
                                       value="{{ \App\Support\Sparepart\StatusUnit::DIPESAN }}" checked>
                                <label class="form-check-label" for="sisa-dipesan">still expected</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sisa_pesanan" id="sisa-batal"
                                       value="{{ \App\Support\Sparepart\StatusUnit::BATAL }}">
                                <label class="form-check-label" for="sisa-batal">cancelled</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="tombol-simpan">Save</button>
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
                pesan: {judul: 'Mark as ordered', url: @json(route('sparepart.pesan')), metode: 'POST'},
                batal: {judul: 'Cancel order', url: @json(route('sparepart.pesan.batal')), metode: 'DELETE'},
                terima: {judul: 'Receive goods', url: @json(route('sparepart.terima')), metode: 'POST'}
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
                        : (isi.message || 'Could not save. Check your connection and try again.');

                    $('#pesan-gagal').text(pesan).removeClass('d-none');
                    $('#tombol-simpan').prop('disabled', false);
                });
            });
        });
    </script>
@stop
