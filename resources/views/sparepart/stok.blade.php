@extends('adminlte::page')

@section('title', 'Stok Sparepart')

@section('content_header')
    <h1>Stok Sparepart</h1>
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
                    <i class="fas fa-shopping-cart mr-1" aria-hidden="true"></i> Perlu Dipesan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-stok">
                    <thead>
                        <tr>
                            <th>Nama Part</th>
                            <th>Merek</th>
                            <th>Model Cocok</th>
                            <th>Berseri</th>
                            <th>Sisa</th>
                            <th>Dipesan</th>
                            <th>Batas Minimum</th>
                            <th>Keterangan</th>
                            @if ($bolehUbah)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarJenis as $jenis)
                            <tr class="{{ $jenis->menipis ? 'table-warning' : '' }}">
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->brand ?? '-' }}</td>
                                <td>{{ $jenis->model_cocok ?? '-' }}</td>
                                <td>{{ $jenis->berseri ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $jenis->sisa }}</td>
                                <td>{{ $jenis->dipesan }}</td>
                                <td data-order="{{ $jenis->batas_minimum ?? -1 }}" data-search="{{ $jenis->batas_minimum }}">
                                    @if ($bolehAturBatas)
                                        <form class="form-batas form-inline flex-nowrap" data-url="{{ route('sparepart.batas', $jenis->id) }}">
                                            {{-- dikosongkan = jenis ini tidak pernah ditandai menipis; 0 = ditandai saat habis --}}
                                            <input type="number" name="batas_minimum" class="form-control form-control-sm mr-1"
                                                   style="width: 5rem" min="0" max="65535" step="1" placeholder="-"
                                                   value="{{ $jenis->batas_minimum }}"
                                                   aria-label="Batas minimum {{ $jenis->nama }}">
                                            <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                                        </form>
                                    @else
                                        {{ $jenis->batas_minimum ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($jenis->menipis)
                                        <span class="badge badge-warning">Menipis</span>
                                    @endif
                                </td>
                                @if ($bolehUbah)
                                    <td>
                                        @if ($jenis->sisa > 0)
                                            <button type="button" class="btn btn-outline-danger btn-sm text-nowrap tombol-keluar"
                                                    data-jenis="{{ $jenis->id }}" data-nama="{{ $jenis->nama }}"
                                                    data-berseri="{{ $jenis->berseri ? 1 : 0 }}">Catat keluar</button>
                                        @endif
                                        @if (isset($unitDicatatKeluar[$jenis->id]))
                                            <button type="button" class="btn btn-outline-secondary btn-sm text-nowrap tombol-kembalikan"
                                                    data-jenis="{{ $jenis->id }}" data-nama="{{ $jenis->nama }}"
                                                    data-templat="pilihan-kembali">Kembalikan</button>
                                        @endif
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
        <div class="modal fade" id="modal-keluar" tabindex="-1" aria-labelledby="judul-keluar" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-keluar">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-keluar"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="keluar-gagal"></div>
                        <p class="text-muted">Untuk perbaikan, pakai layar Ambil Part.</p>

                        {{-- jenis tak berseri: unitnya tak bisa dibedakan, pilihan ini disembunyikan --}}
                        <div class="form-group" id="isian-unit">
                            <label for="keluar-unit">Nomor seri</label>
                            <select id="keluar-unit" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="keluar-sebab">Sebab</label>
                            <select id="keluar-sebab" class="form-control" required>
                                <option value="">Pilih sebab</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_HILANG }}">Hilang</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_RUSAK }}">Rusak</option>
                                <option value="{{ \App\Support\Sparepart\StatusUnit::SEBAB_DIKEMBALIKAN }}">Dikembalikan ke principal</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="keluar-keterangan">Keterangan</label>
                            <textarea id="keluar-keterangan" class="form-control" rows="3" maxlength="500" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="simpan-keluar">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modal-kembali" tabindex="-1" aria-labelledby="judul-kembali" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" id="form-kembali">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-kembali"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" role="alert" id="kembali-gagal"></div>

                        <div class="form-group">
                            <label for="kembali-unit">Unit yang kembali</label>
                            <select id="kembali-unit" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label for="kembali-keterangan">Keterangan</label>
                            <textarea id="kembali-keterangan" class="form-control" rows="3" maxlength="500" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="simpan-kembali">Kembalikan ke lemari</button>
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
                        <option value="">Pilih nomor seri</option>
                    @endif
                    @foreach ($unitDiLemari[$jenis->id] as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->serial ?: 'Tanpa nomor seri (#' . $unit->id . ')' }}</option>
                    @endforeach
                </template>
            @endif
            @if (isset($unitDicatatKeluar[$jenis->id]))
                <template id="pilihan-kembali-{{ $jenis->id }}">
                    <option value="">Pilih unit</option>
                    @foreach ($unitDicatatKeluar[$jenis->id] as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->serial ?: '#' . $unit->id }} — {{ $unit->sebab_keluar }}: {{ \Illuminate\Support\Str::limit($unit->keterangan, 60) }}</option>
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
                        : (isi.message || 'Gagal menyimpan. Periksa sambungan lalu coba lagi.');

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
            @endif

            $(document).on('click', '.tombol-keluar', function () {
                var berseri = $(this).data('berseri') === 1;
                $('#keluar-unit').html($('#pilihan-keluar-' + $(this).data('jenis')).html())
                    .prop('required', berseri);
                $('#form-keluar')[0].reset();
                $('#keluar-gagal').addClass('d-none');
                $('#simpan-keluar').prop('disabled', false);
                $('#judul-keluar').text('Catat keluar: ' + $(this).data('nama'));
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
                $('#judul-kembali').text('Kembalikan ke lemari: ' + $(this).data('nama'));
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
