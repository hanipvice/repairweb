<?php

namespace App\Http\Controllers;

use App\Models\AllProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Induk untuk katalog inventaris per merk alat (Product1..Product20).
 *
 * Seluruh turunan punya alur yang sama: CRUD sederhana ke satu tabel merk,
 * cermin barisnya di tabel `allproduct`, export Excel, dan satu endpoint
 * DataTables server-side. Yang berbeda hanya konfigurasi di bawah ini.
 *
 * Turunan wajib mengisi: $slug, $brandId, $brandName, $formColumns.
 * Selebihnya opsional, dipakai hanya oleh merk yang memang menyimpang.
 */
abstract class BaseProductController extends Controller
{
    /**
     * Prefix route sekaligus prefix view dan nama berkas export.
     * Contoh 'product2' -> route('product2'), view('product2.index'),
     * dan berkas export 'product2.xlsx'.
     *
     * @var string
     */
    protected $slug;

    /**
     * Nilai kolom `idbrand` di tabel allproduct.
     *
     * @var int
     */
    protected $brandId;

    /**
     * Nilai kolom `Brand` di tabel allproduct.
     *
     * @var string
     */
    protected $brandName;

    /**
     * Kolom tabel merk yang diisi dari form.
     * Kunci  = nama kolom di database.
     * Nilai  = nama field di request, atau '' untuk menulis string kosong.
     *
     * Urutan menentukan urutan kolom data1..dataN pada DataTables.
     *
     * @var array
     */
    protected $formColumns = [];

    /**
     * Kolom yang dipilih dan dicari pada endpoint DataTables.
     * Dibiarkan kosong berarti memakai kunci dari $formColumns.
     * Hanya diisi oleh merk yang menampilkan kolom hasil join.
     *
     * @var array
     */
    protected $listColumns = [];

    /**
     * Kolom id pada query DataTables. Perlu diawali nama tabel
     * untuk merk yang memakai join agar tidak ambigu.
     *
     * @var string
     */
    protected $idColumn = 'id';

    /**
     * Nomor kolom dataN yang tetap ikut di-select dan dicari, tetapi
     * sengaja tidak dikirim ke DataTables karena kolomnya disembunyikan
     * di view. Pencarian pada kolom tersebut tetap berfungsi.
     *
     * @var array
     */
    protected $hiddenRowKeys = [];

    /**
     * Join opsional untuk endpoint DataTables:
     * ['tabel tujuan', 'kolom kiri', 'kolom kanan'].
     *
     * @var array|null
     */
    protected $listJoin = null;

    /**
     * Kolom allproduct dan asal nilainya dari request.
     * Merk yang memakai nama field berbeda cukup menimpa properti ini.
     *
     * @var array
     */
    protected $allProductColumns = [
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];

    /**
     * Model daftar nama item (Sendun/Tumtec). Bila diisi, form create dan
     * edit menerima $listNamaItem, dan kolom 'NAMA ITEM' di allproduct
     * diambil dari relasi, bukan dari request.
     *
     * @var string|null
     */
    protected $namaItemClass = null;

    /**
     * Kolom foreign key ke daftar nama item pada tabel merk.
     *
     * @var string
     */
    protected $namaItemForeignKey = 'nama_item_id';

    /**
     * Menampilkan tabel katalog.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view($this->slug . '.index');
    }

    /**
     * Menampilkan form menambah data.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->slug . '.create', $this->namaItemViewData());
    }

    /**
     * Menangkap data form dan memasukkannya ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $model = $this->modelClass();
        $product = $model::create($this->formValues($request));

        AllProduct::create(array_merge(
            [
                'idbrand' => (string) $this->brandId,
                'Brand' => $this->brandName,
                'idproduct' => $product->id,
            ],
            $this->allProductValues($request, $product)
        ));

        return redirect()->route($this->slug);
    }

    /**
     * Menampilkan satu data yang lebih detail.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Menampilkan form edit untuk satu data.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = $this->modelClass();

        return view($this->slug . '.edit', array_merge(
            ['dataproduct' => $model::find($id)],
            $this->namaItemViewData()
        ));
    }

    /**
     * Menerima data dari form edit dan memperbarui baris sesuai id.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $model = $this->modelClass();

        $product = $model::find($id);
        foreach ($this->formValues($request) as $column => $value) {
            $product->{$column} = $value;
        }
        $product->save();

        $allproduct = AllProduct::where('idbrand', '=', $this->brandId)
            ->where('idproduct', '=', $id)
            ->first();

        foreach ($this->allProductValues($request, $product) as $column => $value) {
            $allproduct->{$column} = $value;
        }
        $allproduct->save();

        return redirect()->route($this->slug);
    }

    /**
     * Menghapus data sesuai id yang diberikan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = $this->modelClass();

        $model::where('id', '=', $id)->delete();
        AllProduct::where('idbrand', '=', $this->brandId)
            ->where('idproduct', '=', $id)
            ->delete();

        return redirect()->route($this->slug);
    }

    /**
     * Mengunduh katalog sebagai berkas Excel.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function productexport()
    {
        $export = $this->exportClass();

        return Excel::download(new $export, $this->slug . '.xlsx');
    }

    /**
     * Endpoint DataTables server-side.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function productlist(Request $request)
    {
        if (! $request->ajax()) {
            return null;
        }

        $draw = $request->get('draw');
        $start = $request->get('start');
        $rowperpage = $request->get('length');

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column'];
        $columnName = $columnName_arr[$columnIndex]['data'];
        $columnSortOrder = $order_arr[0]['dir'];
        $searchValue = $search_arr['value'];

        $model = $this->modelClass();
        $columns = $this->listColumnNames();

        $totalRecords = $model::select('count(*) as allcount')->count();

        $totalRecordswithFilter = $this->applySearch(
            $model::select('count(*) as allcount'),
            $searchValue,
            $columns
        )->count();

        $records = $this->applySearch(
            $model::orderBy($columnName, $columnSortOrder),
            $searchValue,
            $columns
        )
            ->select($this->selectExpressions($columns))
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $readOnly = Auth::check() && ! Auth::user()->canModifyData();
        $actionDisabledClass = $readOnly ? 'disabled' : '';
        $actionDisabledStyle = $readOnly ? 'pointer-events: none; opacity: 0.6;' : '';

        $data_arr = [];

        foreach ($records as $record) {
            $id = $record->id;

            $row = ['id' => $id];
            for ($i = 1; $i <= count($columns); $i++) {
                if (in_array($i, $this->hiddenRowKeys, true)) {
                    continue;
                }
                $row['data' . $i] = $record->{'data' . $i};
            }

            $row['Action'] = '<td class="row">' .
                '<a class="deleteclicked btn btn-danger ' . $actionDisabledClass . '" style="' . $actionDisabledStyle . '" href="#" ' . ($readOnly ? '' : 'onclick="conformdelete(' . $id . ')"') . '><i class="fas fa-trash-alt"></i></a>' .
                '<form id="formdelete' . $id . '" action="' . route($this->slug . '.destroy', $id) . '" method="POST"
                                    class="mr-2">
                                    <input type="hidden" name="_token" value="' . csrf_token() .
                '"><input type="hidden" name="_method" value="DELETE">' .
                '</form>                    
                                <a class="btn btn-warning mr-1 ' . $actionDisabledClass . '" style="display: initial !important; ' . $actionDisabledStyle . '" href="' . route($this->slug . '.edit', $id) . '">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>';

            $data_arr[] = $row;
        }

        $response = [
            'start' => intval($start),
            'draw' => intval($draw),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordswithFilter,
            'aaData' => $data_arr,
        ];

        return json_encode($response);
    }

    /**
     * Kelas model untuk merk ini, diturunkan dari $slug.
     *
     * @return string
     */
    protected function modelClass()
    {
        return 'App\\Models\\' . ucfirst($this->slug);
    }

    /**
     * Kelas export untuk merk ini, diturunkan dari $slug.
     *
     * @return string
     */
    protected function exportClass()
    {
        return 'App\\Exports\\' . ucfirst($this->slug) . 'Export';
    }

    /**
     * Nilai kolom tabel merk yang diambil dari request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function formValues(Request $request)
    {
        $values = [];

        foreach ($this->formColumns as $column => $field) {
            $values[$column] = $field === '' ? '' : $request->{$field};
        }

        return $values;
    }

    /**
     * Nilai kolom tabel allproduct.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Database\Eloquent\Model  $product
     * @return array
     */
    protected function allProductValues(Request $request, $product)
    {
        $values = [];

        foreach ($this->allProductColumns as $column => $field) {
            $values[$column] = $field === '' ? '' : $request->{$field};
        }

        if ($this->namaItemClass !== null) {
            $namaItemClass = $this->namaItemClass;
            $namaItem = $namaItemClass::find($product->{$this->namaItemForeignKey});
            $values['NAMA ITEM'] = $namaItem->nama_item;
        }

        return $values;
    }

    /**
     * Daftar kolom yang dipilih dan dicari pada endpoint DataTables.
     *
     * @return array
     */
    protected function listColumnNames()
    {
        return empty($this->listColumns)
            ? array_keys($this->formColumns)
            : $this->listColumns;
    }

    /**
     * Membentuk klausa select 'kolom as dataN' beserta kolom id.
     *
     * @param  array  $columns
     * @return array
     */
    protected function selectExpressions(array $columns)
    {
        $select = [$this->idColumn];

        foreach (array_values($columns) as $index => $column) {
            $select[] = $column . ' as data' . ($index + 1);
        }

        return $select;
    }

    /**
     * Menerapkan join opsional dan pencarian bebas DataTables.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $searchValue
     * @param  array  $columns
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function applySearch($query, $searchValue, array $columns)
    {
        if ($this->listJoin !== null) {
            $query->leftjoin($this->listJoin[0], $this->listJoin[1], '=', $this->listJoin[2]);
        }

        $query->where($this->idColumn, 'like', '%' . $searchValue . '%');

        foreach ($columns as $column) {
            $query->orwhere($column, 'like', '%' . $searchValue . '%');
        }

        return $query;
    }

    /**
     * Data tambahan untuk form create/edit pada merk yang memakai
     * daftar nama item.
     *
     * @return array
     */
    protected function namaItemViewData()
    {
        if ($this->namaItemClass === null) {
            return [];
        }

        $namaItemClass = $this->namaItemClass;

        return ['listNamaItem' => $namaItemClass::get()];
    }
}
