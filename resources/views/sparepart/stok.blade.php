@extends('adminlte::page')

@section('title', 'Stock List')

@section('content_header')
    <h1>Stock List</h1>
@stop

@section('content')
    @php($bolehUbah = auth()->user()->canModifyData())
    @php($bolehAturBatas = auth()->user()->isAdministrator())

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (session('berhasil'))
        <div class="alert alert-success" role="status">{{ session('berhasil') }}</div>
    @endif

    <div class="alert alert-danger d-none" role="alert" id="batas-gagal"></div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('sparepart.perlu-dipesan') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-shopping-cart mr-1" aria-hidden="true"></i> Reorder List
                </a>
                @if ($bolehAturBatas)
                    <button type="button" class="btn btn-outline-primary btn-sm tombol-jenis"
                            data-url="{{ route('sparepart.jenis.simpan') }}" data-metode="POST"
                            data-judul="Add part type" data-berseri="0">
                        <i class="fas fa-plus mr-1" aria-hidden="true"></i> Add Part Type
                    </button>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-stok">
                    <thead>
                        <tr>
                            <th>Part Name</th>
                            <th>Brand</th>
                            <th>Fits Model</th>
                            <th>Serialised</th>
                            <th>In Stock</th>
                            <th>On Order</th>
                            <th>Reorder Level</th>
                            <th>Notes</th>
                            @if ($bolehUbah)
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarJenis as $jenis)
                            <tr class="{{ $jenis->menipis ? 'table-warning' : '' }}">
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->brand ?? '-' }}</td>
                                <td>{{ $jenis->model_cocok ?? '-' }}</td>
                                <td>{{ $jenis->berseri ? 'Yes' : 'No' }}</td>
                                <td>{{ $jenis->sisa }}</td>
                                <td>{{ $jenis->dipesan }}</td>
                                <td data-order="{{ $jenis->batas_minimum ?? -1 }}" data-search="{{ $jenis->batas_minimum }}">
                                    @if ($bolehAturBatas)
                                        <form class="form-batas form-inline flex-nowrap" data-url="{{ route('sparepart.batas', $jenis->id) }}">
                                            {{-- dikosongkan = jenis ini tidak pernah ditandai menipis; 0 = ditandai saat habis --}}
                                            <input type="number" name="batas_minimum" class="form-control form-control-sm mr-1"
                                                   style="width: 5rem" min="0" max="65535" step="1" placeholder="-"
                                                   value="{{ $jenis->batas_minimum }}"
                                                   aria-label="Reorder level for {{ $jenis->nama }}">
                                            <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
                                        </form>
                                    @else
                                        {{ $jenis->batas_minimum ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($jenis->menipis)
                                        <span class="badge badge-warning">Low stock</span>
                                    @endif
                                </td>
                                @if ($bolehUbah)
                                    <td class="align-middle">
                                        <div class="d-flex flex-wrap align-items-start mb-n1">
                                        @if ($bolehAturBatas)
                                            <button type="button" class="btn btn-outline-primary btn-sm text-nowrap mr-1 mb-1 tombol-jenis"
                                                    data-url="{{ route('sparepart.jenis.ubah', $jenis->id) }}" data-metode="PUT"
                                                    data-judul="Edit part type: {{ $jenis->nama }}"
                                                    data-nama="{{ $jenis->nama }}" data-merek="{{ $jenis->brand_id }}"
                                                    data-model="{{ $jenis->model_cocok }}" data-berseri="{{ $jenis->berseri ? 1 : 0 }}"
                                                    data-batas="{{ $jenis->batas_minimum }}">Edit</button>
                                        @endif
                                        @if ($jenis->sisa > 0)
                                            <button type="button" class="btn btn-outline-danger btn-sm text-nowrap mr-1 mb-1 tombol-keluar"
                                                    data-jenis="{{ $jenis->id }}" data-nama="{{ $jenis->nama }}"
                                                    data-berseri="{{ $jenis->berseri ? 1 : 0 }}">Write off</button>
                                        @endif
                                        @if (isset($unitDicatatKeluar[$jenis->id]))
                                            <button type="button" class="btn btn-outline-secondary btn-sm text-nowrap mr-1 mb-1 tombol-kembalikan"
                                                    data-jenis="{{ $jenis->id }}" data-nama="{{ $jenis->nama }}"
                                                    data-templat="pilihan-kembali">Return</button>
                                        @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($bolehAturBatas)
        <div class="modal fade" id="modal-jenis" tabindex="-1" aria-labelledby="judul-jenis" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-jenis">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-jenis"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="jenis-gagal"></div>

                        <div class="form-group">
                            <label for="jenis-nama">Part name</label>
                            <input type="text" id="jenis-nama" class="form-control" maxlength="150" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis-merek">Brand</label>
                            <select id="jenis-merek" class="form-control">
                                <option value="">No brand</option>
                                @foreach ($daftarMerek as $merek)
                                    <option value="{{ $merek->id }}">{{ $merek->brand_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jenis-model">Fits model</label>
                            {{-- diisi pengguna: part hasil impor tidak membawa model cocok dari workbook --}}
                            <input type="text" id="jenis-model" class="form-control" maxlength="50"
                                   placeholder="e.g. Z2C, FST-16S">
                        </div>
                        <div class="form-group">
                            <label for="jenis-berseri">Serialised</label>
                            <select id="jenis-berseri" class="form-control">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jenis-batas">Reorder level</label>
                            {{-- dikosongkan = jenis ini tidak pernah ditandai menipis; 0 = ditandai saat habis --}}
                            <input type="number" id="jenis-batas" class="form-control" min="0" max="65535" step="1"
                                   placeholder="-">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="simpan-jenis">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($bolehUbah)
        <div class="modal fade" id="modal-keluar" tabindex="-1" aria-labelledby="judul-keluar" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-keluar">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-keluar"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="keluar-gagal"></div>
                        <p class="text-muted">For repairs, use the Take Part screen.</p>

                        {{-- jenis tak berseri: unitnya tak bisa dibedakan, pilihan ini disembunyikan --}}
                        <div class="form-group" id="isian-unit">
                            <label for="keluar-unit">Serial number</label>
                            <select id="keluar-unit" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="keluar-sebab">Reason</label>
                            <select id="keluar-sebab" class="form-control" required>
                                <option value="">Choose a reason</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_HILANG }}">{{ \App\Support\Sparepart\StatusUnit::labelSebab(\App\Support\Sparepart\StatusUnit::SEBAB_HILANG) }}</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_RUSAK }}">{{ \App\Support\Sparepart\StatusUnit::labelSebab(\App\Support\Sparepart\StatusUnit::SEBAB_RUSAK) }}</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_DIKEMBALIKAN }}">{{ \App\Support\Sparepart\StatusUnit::labelSebab(\App\Support\Sparepart\StatusUnit::SEBAB_DIKEMBALIKAN) }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="keluar-keterangan">Notes</label>
                            <textarea id="keluar-keterangan" class="form-control" rows="3" maxlength="500" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="simpan-keluar">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modal-kembali" tabindex="-1" aria-labelledby="judul-kembali" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-kembali">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-kembali"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="kembali-gagal"></div>

                        <div class="form-group">
                            <label for="kembali-unit">Returning unit</label>
                            <select id="kembali-unit" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label for="kembali-keterangan">Notes</label>
                            <textarea id="kembali-keterangan" class="form-control" rows="3" maxlength="500" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="simpan-kembali">Return to stock</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- pilihan unit per jenis, disalin ke modal saat tombolnya diketuk --}}
        @foreach ($daftarJenis as $jenis)
            @if (isset($unitDiLemari[$jenis->id]))
                <template id="pilihan-keluar-{{ $jenis->id }}">
                    {{-- tanpa pilihan kosong, nomor seri pertama terpilih sendiri dan bisa salah hapus --}}
                    @if ($jenis->berseri)
                        <option value="">Choose a serial number</option>
                    @endif
                    @foreach ($unitDiLemari[$jenis->id] as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->serial ?: 'No serial number (#' . $unit->id . ')' }}</option>
                    @endforeach
                </template>
            @endif
            @if (isset($unitDicatatKeluar[$jenis->id]))
                <template id="pilihan-kembali-{{ $jenis->id }}">
                    <option value="">Choose a unit</option>
                    @foreach ($unitDicatatKeluar[$jenis->id] as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->serial ?: '#' . $unit->id }} — {{ \App\Support\Sparepart\StatusUnit::labelSebab($unit->sebab_keluar) }}: {{ \Illuminate\Support\Str::limit($unit->keterangan, 60) }}</option>
                    @endforeach
                </template>
            @endif
        @endforeach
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
            $('#tabel-stok').DataTable({
                pageLength: 100,
                order: [[0, 'asc']]
            });

            @if ($bolehUbah)
            function kirim(url, metode, data, $tombol, $gagal) {
                $tombol.prop('disabled', true);
                $gagal.addClass('d-none');

                $.ajax({
                    url: url,
                    method: metode,
                    data: data,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
                }).done(function () {
                    window.location.reload();
                }).fail(function (xhr) {
                    var isi = xhr.responseJSON || {};
                    var pesan = isi.errors
                        ? $.map(isi.errors, function (daftar) { return daftar[0]; }).join(' ')
                        : (isi.message || 'Could not save. Check your connection and try again.');

                    $gagal.text(pesan).removeClass('d-none');
                    // isian batas bisa jauh di bawah kotak pesannya
                    $gagal[0].scrollIntoView({block: 'nearest'});
                    $tombol.prop('disabled', false);
                });
            }

            @if ($bolehAturBatas)
            // delegasi: DataTables menggambar ulang barisnya
            $(document).on('submit', '.form-batas', function (e) {
                e.preventDefault();

                kirim($(this).data('url'), 'PUT', {batas_minimum: $(this).find('input').val()},
                    $(this).find('button'), $('#batas-gagal'));
            });

            // satu modal untuk tambah dan sunting; tombolnya yang membawa tujuannya
            $(document).on('click', '.tombol-jenis', function () {
                var $tombol = $(this);

                $('#form-jenis').data('url', $tombol.data('url')).data('metode', $tombol.data('metode'));
                $('#judul-jenis').text($tombol.data('judul'));
                $('#jenis-nama').val($tombol.data('nama') || '');
                $('#jenis-merek').val($tombol.data('merek') || '');
                $('#jenis-model').val($tombol.data('model') || '');
                $('#jenis-berseri').val($tombol.data('berseri'));
                // batas kosong berarti tidak pernah ditandai menipis, bukan nol
                $('#jenis-batas').val($tombol.data('batas') === undefined ? '' : $tombol.data('batas'));
                $('#jenis-gagal').addClass('d-none');
                $('#simpan-jenis').prop('disabled', false);
                $('#modal-jenis').modal('show');
            });

            $('#form-jenis').on('submit', function (e) {
                e.preventDefault();

                kirim($(this).data('url'), $(this).data('metode'), {
                    nama: $('#jenis-nama').val(),
                    brand_id: $('#jenis-merek').val(),
                    model_cocok: $('#jenis-model').val(),
                    berseri: $('#jenis-berseri').val(),
                    batas_minimum: $('#jenis-batas').val()
                }, $('#simpan-jenis'), $('#jenis-gagal'));
            });
            @endif

            $(document).on('click', '.tombol-keluar', function () {
                var berseri = $(this).data('berseri') === 1;
                $('#keluar-unit').html($('#pilihan-keluar-' + $(this).data('jenis')).html())
                    .prop('required', berseri);
                $('#form-keluar')[0].reset();
                $('#keluar-gagal').addClass('d-none');
                $('#simpan-keluar').prop('disabled', false);
                $('#judul-keluar').text('Write off: ' + $(this).data('nama'));
                $('#isian-unit').toggleClass('d-none', !berseri);
                $('#modal-keluar').modal('show');
            });

            $('#form-keluar').on('submit', function (e) {
                e.preventDefault();

                kirim(@json(route('sparepart.keluar')), 'POST', {
                    sparepart_unit_id: $('#keluar-unit').val(),
                    sebab: $('#keluar-sebab').val(),
                    keterangan: $('#keluar-keterangan').val()
                }, $('#simpan-keluar'), $('#keluar-gagal'));
            });

            $(document).on('click', '.tombol-kembalikan', function () {
                $('#kembali-unit').html($('#' + $(this).data('templat') + '-' + $(this).data('jenis')).html());
                $('#form-kembali')[0].reset();
                $('#kembali-gagal').addClass('d-none');
                $('#simpan-kembali').prop('disabled', false);
                $('#judul-kembali').text('Return to stock: ' + $(this).data('nama'));
                $('#modal-kembali').modal('show');
            });

            $('#form-kembali').on('submit', function (e) {
                e.preventDefault();

                kirim(@json(route('sparepart.kembali')), 'POST', {
                    sparepart_unit_id: $('#kembali-unit').val(),
                    keterangan: $('#kembali-keterangan').val()
                }, $('#simpan-kembali'), $('#kembali-gagal'));
            });
            @endif
        });
    </script>
@stop
