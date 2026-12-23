@extends('adminlte::page')

@section('title', 'List Checkbook')

@section('content_header')
<h1>Checkbook</h1>
@stop

@section('content')
<div class="card">
    <div id="user_body" class="card-body">
        {{-- Top Action Toolbar --}}
        <div class="cb-toolbar">
            <div class="cb-toolbar-actions">
                @if (Auth::check() && Auth::user()->canModifyData())
                <a href="{{ route('checkbook.create') }}" id="editable_table_new" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus mr-1" aria-hidden="true"></i> Add Data
                </a>
                @endif
                <a href="{{ route('checkbook.export') }}" id="cb-export-btn" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-save mr-1" aria-hidden="true"></i> Export
                </a>
            </div>
            <div id="cb-result-count" class="cb-result-count text-muted small" aria-live="polite">
                Loading records...
            </div>
        </div>

        {{-- Single Global Search & Column Filters --}}
        <section class="cb-filter-panel" aria-label="Search and filter checkbook records">
            {{-- Kepala panel tetap tampil saat diciutkan: di sinilah tanda bahwa grid sedang tersaring --}}
            <div class="cb-panel-header">
                <button type="button" id="cb-panel-toggle" class="cb-panel-toggle"
                    aria-expanded="true" aria-controls="cb-panel-body" aria-describedby="cb-panel-summary">
                    <i class="fas fa-chevron-up" aria-hidden="true"></i>
                    <span>Search &amp; Filter</span>
                </button>
                <span id="cb-panel-summary" class="cb-panel-summary"></span>
            </div>

            <div id="cb-panel-body" class="cb-panel-body">
            <div class="cb-search-row">
                <label for="cb-global-search" class="cb-sr-only">Search all checkbook columns</label>
                <div class="cb-search-input-wrap">
                    <i class="fas fa-search cb-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        id="cb-global-search"
                        class="form-control cb-search-input"
                        placeholder="Search CBID, Mitra, Serial Number, PIC, Problem, Status, Date..."
                        autocomplete="off"
                    >
                    <button
                        type="button"
                        id="cb-clear-search"
                        class="cb-clear-btn"
                        aria-label="Clear search"
                        hidden
                    >
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            {{-- Pembangun filter: baris dibuat oleh JavaScript --}}
            <div id="cb-filter-rows" class="cb-filter-rows"></div>
            <button type="button" id="cb-add-filter" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i> Tambah filter
            </button>

            {{-- Active Filter Chips & Clear All --}}
            <div id="cb-active-filters" class="cb-active-filters" hidden>
                <div id="cb-filter-chips" class="cb-filter-chips"></div>
                <button type="button" id="cb-reset-filters" class="btn btn-link btn-sm text-danger p-0 ml-auto">
                    <i class="fas fa-undo mr-1" aria-hidden="true"></i> Reset filters
                </button>
            </div>
            </div>
        </section>

        {{-- Screen-reader live status announcement for sorting & filtering --}}
        <div id="cb-live-status" class="cb-sr-only" role="status" aria-live="polite"></div>

        {{-- Loading Skeleton Overlay --}}
        <div id="cb-loading-skeleton" class="cb-skeleton-wrap" aria-hidden="true">
            @for ($i = 0; $i < 6; $i++)
                <div class="cb-skeleton-row">
                    <span class="cb-skel cb-skel-xs"></span>
                    <span class="cb-skel cb-skel-sm"></span>
                    <span class="cb-skel cb-skel-md"></span>
                    <span class="cb-skel cb-skel-lg"></span>
                    <span class="cb-skel cb-skel-md"></span>
                    <span class="cb-skel cb-skel-sm"></span>
                </div>
            @endfor
        </div>

        {{-- Empty State --}}
        <div id="cb-empty-state" class="cb-empty-state" hidden>
            <div class="cb-empty-icon" aria-hidden="true">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="h5 mb-1">No matching checkbook records</h2>
            <p class="text-muted small mb-3">Try adjusting your search query or clearing active column filters.</p>
            <button type="button" id="cb-empty-reset-btn" class="btn btn-primary btn-sm">
                <i class="fas fa-undo mr-1" aria-hidden="true"></i> Reset filters
            </button>
        </div>

        {{-- Responsive Table Region --}}
        <div id="cb-table-region" class="cb-table-wrapper" tabindex="0" role="region" aria-labelledby="checkbook-table-caption">
            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer cb-table"
                id="editable_table">
                <caption id="checkbook-table-caption" class="cb-sr-only">Checkbook repair records table</caption>
                <thead>
                    <tr>
                        <th scope="col" class="cb-sticky-1" data-type="control" data-priority="1">
                            <span class="cb-sr-only">Details</span>
                        </th>
                        <th scope="col" class="cb-sticky-2" data-type="number" data-priority="1" aria-sort="descending">
                            <button type="button" class="cb-sort-btn" data-col-index="1" aria-description="Sortable">
                                <span>CBID</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="2">
                            <button type="button" class="cb-sort-btn" data-col-index="2" aria-description="Sortable">
                                <span>Check In Date</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="2">
                            <button type="button" class="cb-sort-btn" data-col-index="3" aria-description="Sortable">
                                <span>Mitra</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="2">
                            <button type="button" class="cb-sort-btn" data-col-index="4" aria-description="Sortable">
                                <span>Serial Number</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="5" aria-description="Sortable">
                                <span>Received By</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="enum" data-priority="2">
                            <button type="button" class="cb-sort-btn" data-col-index="6" aria-description="Sortable">
                                <span>Warranty Status</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="7" aria-description="Sortable">
                                <span>Others</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="8" aria-description="Sortable">
                                <span>Sales ACC</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="9" aria-description="Sortable">
                                <span>PIC Name</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="10" aria-description="Sortable">
                                <span>PIC Mobile No</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="11" aria-description="Sortable">
                                <span>Problem Description</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="12" aria-description="Sortable">
                                <span>Action Plan</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="number" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="13" aria-description="Sortable">
                                <span>Arc Count Splicer</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="14" aria-description="Sortable">
                                <span>Repair Category</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="15" aria-description="Sortable">
                                <span>Target Date of Completion</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="16" aria-description="Sortable">
                                <span>Date of Departure to Principal</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="17" aria-description="Sortable">
                                <span>Date of Arrival from Principal</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="string" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="18" aria-description="Sortable">
                                <span>Progress Remark</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="19" aria-description="Sortable">
                                <span>Actual Date of Completion</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="20" aria-description="Sortable">
                                <span>Check Out Date</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="date" data-priority="4">
                            <button type="button" class="cb-sort-btn" data-col-index="21" aria-description="Sortable">
                                <span>WO Approved Date</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="enum" data-priority="1">
                            <button type="button" class="cb-sort-btn" data-col-index="22" aria-description="Sortable">
                                <span>Repair Status</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="enum" data-priority="3">
                            <button type="button" class="cb-sort-btn" data-col-index="23" aria-description="Sortable">
                                <span>Payment Status</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="enum" data-priority="2">
                            <button type="button" class="cb-sort-btn" data-col-index="24" aria-description="Sortable">
                                <span>WO Status</span><span class="cb-sort-icon" aria-hidden="true"></span>
                            </button>
                        </th>
                        <th scope="col" data-type="action" data-priority="1">Action</th>
                        <th scope="col" data-type="action" data-priority="2">Repair Service</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
<link type="text/css" rel="stylesheet" href="{{ asset('vendors/select2/css/select2.min.css') }}" />
<link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}" />
<link type="text/css" rel="stylesheet" href="{{ asset('css/pages/dataTables.bootstrap.css') }}" />
<link type="text/css" rel="stylesheet" href="{{ asset('css/pages/tables.css') }}" />
<link type="text/css" rel="stylesheet" href="{{ asset('vendors/sweetalert/css/sweetalert2.min.css') }}" />
<style>
    .cb-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip-path: inset(50%);
        white-space: nowrap;
        margin: 0;
    }

    .cb-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .cb-toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .cb-filter-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        padding: 0.875rem;
        margin-bottom: 1rem;
    }

    .cb-panel-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.25rem 0.75rem;
    }

    .cb-panel-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-height: 32px;
        padding: 0 0.25rem;
        background: transparent;
        border: 0;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
    }

    .cb-panel-toggle:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    .cb-panel-summary {
        flex: 1 1 200px;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 0.8rem;
        color: #64748b;
    }

    .cb-panel-summary.is-filtered {
        color: #0369a1;
        font-weight: 600;
    }

    .cb-panel-body {
        margin-top: 0.75rem;
    }

    .cb-search-row {
        margin-bottom: 0.75rem;
    }

    .cb-search-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .cb-search-icon {
        position: absolute;
        left: 0.75rem;
        color: #64748b;
        pointer-events: none;
    }

    .cb-search-input {
        padding-left: 2.25rem;
        padding-right: 2.25rem;
        min-height: 38px;
    }

    .cb-clear-btn {
        position: absolute;
        right: 0.5rem;
        background: transparent;
        border: 0;
        color: #64748b;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .cb-clear-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .cb-filter-rows:not(:empty) {
        margin-bottom: 0.5rem;
    }

    .cb-filter-row {
        display: grid;
        grid-template-columns: minmax(180px, 1.2fr) 150px minmax(180px, 2fr) 36px;
        gap: 0.5rem;
        align-items: center;
        margin-bottom: 0.25rem;
    }

    .cb-connector {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        padding: 0 0 0.25rem 1.5rem;
    }

    /* baris-baris yang digabung OR diberi garis agar batas kelompoknya terlihat */
    .cb-filter-item.is-or > .cb-filter-row {
        border-left: 3px solid #7dd3fc;
        padding-left: 0.5rem;
    }

    @media (max-width: 767px) {
        .cb-filter-row {
            grid-template-columns: 1fr 36px;
        }

        .cb-filter-row > :nth-child(-n+3) {
            grid-column: 1;
        }

        .cb-row-remove {
            grid-column: 2;
            grid-row: 1;
        }
    }

    .cb-active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.75rem;
        padding-top: 0.625rem;
        border-top: 1px dashed #cbd5e1;
    }

    .cb-filter-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.375rem;
    }

    .cb-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        border-radius: 999px;
        padding: 0.15rem 0.6rem;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .cb-chip-remove {
        background: transparent;
        border: 0;
        color: inherit;
        cursor: pointer;
        padding: 0;
        line-height: 1;
        font-size: 0.85rem;
    }

    /* Sortable Headers (Modern Web Guidance) */
    .cb-table-wrapper {
        overflow: auto;
        max-inline-size: 100%;
        max-block-size: min(560px, 72vh);
        container-type: inline-size;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        background: #fff;
    }

    /* Aturan lama `#user_body #editable_table_wrapper { margin-top: -35px }`
       (public/css/pages/tables.css:1110, hanya >=768px) dibuat untuk grid
       lawas yang tidak punya kotak gulir sendiri. Di sini `.cb-table-wrapper`
       memakai `overflow: auto`, jadi tarikan itu membuat baris header mulai
       21px di atas tepi kotak dan terpotong. Dinetralkan dengan kekhususan
       yang sama (dua id) dan urutan sumber lebih akhir, dibatasi pada wrapper
       halaman ini saja supaya grid lawas tidak ikut berubah.
       Terukur: RULING T15-B. */
    @media (min-width: 768px) {
        #cb-table-region #editable_table_wrapper {
            margin-top: 0;
        }

        /* Sama asalnya: `#user_body .dataTables_length { margin-top: -50px }`
           (tables.css:1113) menarik pemilih "Show N entries" sampai ke atas
           -714 — ada di DOM tapi tidak pernah terlihat. */
        #cb-table-region .dataTables_length {
            margin-top: 0;
        }
    }

    .cb-table {
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0 !important;
        width: 100%;
    }

    .cb-table thead th {
        /* Header TIDAK PERNAH lengket vertikal. `.dataTables_wrapper` membawa
           margin-top -35px, sehingga sel header yang melekat vertikal jatuh
           22px dan menimpa baris pertama.

           Jangan kembalikan ke `position: sticky` dengan alasan "toh ditimpa
           DataTables": CSS DataTables hanya memaksa position:relative pada
           .sorting/.sorting_asc/.sorting_desc (plus dua varian _disabled
           berakhiran asc/desc) — kelas .sorting_disabled pada kolom
           non-sortir TIDAK ada di daftar itu, jadi Action dan Repair Service
           tetap memakai aturan ini. Terukur di RULING T12-A (e4e2af5, dua
           kolom kiri) dan RULING T15-A (kolom Repair Service turun 22px). */
        position: relative;
        z-index: 3;
        background: #f8fafc;
        vertical-align: middle;
        border-bottom: 2px solid #cbd5e1;
    }

    .cb-table thead th:has(> .cb-sort-btn) {
        padding: 0;
    }

    .cb-sort-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        width: 100%;
        min-height: 36px;
        padding: 0.55rem 0.75rem;
        background: transparent;
        border: 0;
        font: inherit;
        font-weight: 700;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .cb-sort-btn:hover {
        background: #eef2f6;
    }

    .cb-sort-btn:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    .cb-sort-icon::after {
        content: "⇅";
        opacity: 0.35;
        font-size: 0.8em;
    }

    th[aria-sort="ascending"] .cb-sort-icon::after {
        content: "▲";
        opacity: 1;
        color: #1d4ed8;
    }

    th[aria-sort="descending"] .cb-sort-icon::after {
        content: "▼";
        opacity: 1;
        color: #1d4ed8;
    }

    /* Hide DataTables legacy sort icons since we drive ours via th[aria-sort] */
    table.dataTable thead th.sorting::before,
    table.dataTable thead th.sorting::after,
    table.dataTable thead th.sorting_asc::before,
    table.dataTable thead th.sorting_asc::after,
    table.dataTable thead th.sorting_desc::before,
    table.dataTable thead th.sorting_desc::after {
        display: none !important;
    }

    /* Sticky first two columns on desktop */
    .cb-sticky-1,
    .cb-table tbody td.stickcol1 {
        position: sticky;
        inset-inline-start: 0;
        z-index: 2;
        background: #fff;
    }

    .cb-sticky-2,
    .cb-table tbody td.stickcol2 {
        position: sticky;
        inset-inline-start: 40px;
        z-index: 2;
        background: #fff;
    }

    .cb-table thead th.cb-sticky-1,
    .cb-table thead th.cb-sticky-2 {
        position: sticky;
        /* sticky hanya horizontal; `top: auto` eksplisit sebagai penjaga */
        top: auto;
        z-index: 5;
        background: #f8fafc;
    }

    /* Loading Skeletons */
    .cb-skeleton-wrap {
        display: none;
        border: 1px solid #e2e8f0;
        border-radius: 0.25rem;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        background: #fff;
    }

    .cb-skeleton-wrap.is-loading {
        display: block;
    }

    .cb-skeleton-row {
        display: grid;
        grid-template-columns: 36px 80px 1.2fr 1.5fr 1fr 110px;
        gap: 0.75rem;
        padding: 0.5rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .cb-skeleton-row:last-child {
        border-bottom: 0;
    }

    .cb-skel {
        display: block;
        height: 16px;
        border-radius: 4px;
        background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
        background-size: 200% 100%;
        animation: cb-shimmer 1.2s infinite linear;
    }

    @keyframes cb-shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .cb-skel {
            animation: none;
        }
    }

    /* Empty State */
    .cb-empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        border: 1px dashed #cbd5e1;
        border-radius: 0.375rem;
        background: #f8fafc;
        margin-bottom: 0.75rem;
    }

    .cb-empty-icon {
        font-size: 2.25rem;
        color: #94a3b8;
        margin-bottom: 0.5rem;
    }

    /* Mobile Stacked Cards via Container Query */
    @container (width < 700px) {
        .cb-table,
        .cb-table thead,
        .cb-table tbody,
        .cb-table tr,
        .cb-table th,
        .cb-table td {
            display: block;
            width: 100%;
        }

        .cb-table thead {
            display: none;
        }

        .cb-table tbody tr {
            margin-block-end: 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.375rem;
            overflow: hidden;
            background: #fff;
        }

        .cb-table tbody td {
            position: static !important;
            white-space: normal !important;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
            padding: 0.5rem 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
        }

        .cb-table tbody td.stickcol2 {
            background: #f1f5f9;
            font-weight: 700;
        }

        .cb-table tbody td[data-label]::before {
            content: attr(data-label) ": ";
            font-weight: 600;
            color: #475569;
            flex: 0 0 42%;
            text-align: left;
        }

        .cb-table tbody td.dt-control::before {
            content: "Details: ";
        }
    }

    .select2-container {
        width: 100% !important;
    }
</style>
@stop

@section('js')
<script type="text/javascript" src="{{ asset('vendors/select2/js/select2.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.buttons.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.colVis.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.print.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.html5.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('vendors/sweetalert/js/sweetalert2.min.js') }}"></script>
<script type="text/javascript">
    function conformdelete(formid) {
        var idform = 'formdelete' + formid;
        swal({
            title: "Apakah anda yakin?",
            text: "Data akan dirubah!",
            type: "warning",
            confirmButtonText: "Perbaharui",
            cancelButtonText: "Batal",
            showCancelButton: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                document.getElementById(idform).submit();
            } else {
                swal("Data anda aman!", "error");
            }
        }).catch(swal.noop);
    }

    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var columnLabels = [
            'Details', 'CBID', 'Check In Date', 'Mitra', 'Serial Number',
            'Received By', 'Warranty Status', 'Others', 'Sales ACC', 'PIC Name',
            'PIC Mobile No', 'Problem Description', 'Action Plan', 'Arc Count Splicer',
            'Repair Category', 'Target Date of Completion', 'Date of Departure to Principal',
            'Date of Arrival from Principal', 'Progress Remark', 'Actual Date of Completion',
            'Check Out Date', 'WO Approved Date', 'Repair Status', 'Payment Status',
            'WO Status', 'Action', 'Repair Service'
        ];

        var col = [
            { className: 'dt-control stickcol1', orderable: false, data: null, defaultContent: '' },
            { className: 'stickcol2', data: 'id' },
            { data: 'check_in_date' },
            { data: 'mitra' },
            { data: 'serialnumber' },
            { data: 'pstaff_name' },
            { data: 'wsstatus', name: 'WSStatus', searchable: true, orderable: true, render: function (d, t, full) { return full['WSStatus']; } },
            { data: 'others' },
            { data: 'cbstaff_name' },
            { data: 'pic_name' },
            { data: 'pic_no' },
            { data: 'problem_desc' },
            { data: 'action_plan' },
            { data: 'arccountsplicer' },
            { data: 'category' },
            { data: 'target_date_completion' },
            { data: 'date_departure' },
            { data: 'date_arrival' },
            { data: 'proggress_remark' },
            { data: 'actual_date_completion' },
            { data: 'check_out_date' },
            { data: 'work_order_approved_date' },
            { data: 'crstatus', name: 'Repairstatus', searchable: true, orderable: true, render: function (d, t, full) { return full['Repairstatus']; } },
            { data: 'payment_status' },
            { data: 'wstatus', name: 'WOStatus', searchable: true, orderable: true, render: function (d, t, full) { return full['WOStatus']; } },
            { className: 'rowaction', data: 'Action', name: 'Action', searchable: false, orderable: false, render: function (d, t, full) { return full['Action']; } },
            { data: 'Export', name: 'Export', searchable: false, orderable: false, render: function (d, t, full) { return full['Export']; } }
        ];

        var $searchInput = $('#cb-global-search');
        var $clearSearchBtn = $('#cb-clear-search');
        var $skeleton = $('#cb-loading-skeleton');
        var $emptyState = $('#cb-empty-state');
        var $tableRegion = $('#cb-table-region');
        var $resultCount = $('#cb-result-count');
        var $liveStatus = $('#cb-live-status');
        var $activeFilters = $('#cb-active-filters');
        var $filterChips = $('#cb-filter-chips');
        var $filterRows = $('#cb-filter-rows');
        var $addFilterBtn = $('#cb-add-filter');
        var $exportBtn = $('#cb-export-btn');
        var $panelToggle = $('#cb-panel-toggle');
        var $panelBody = $('#cb-panel-body');
        var $panelSummary = $('#cb-panel-summary');
        var PANEL_STORAGE_KEY = 'cb-filter-panel-collapsed';

        // Metadata dari ColumnRegistry; operator dan pilihan tidak ditulis ulang di sini
        var filterColumns = @json($filterColumns);
        var columnByKey = {};
        filterColumns.forEach(function (column) {
            columnByKey[column.key] = column;
        });

        var MAX_FILTER_ROWS = 20;
        var NO_VALUE_OPERATORS = ['kosong', 'tidak kosong'];
        var OR_OPERATORS = ['=', 'contain'];
        var exportUrl = "{{ route('checkbook.export') }}";

        // Filter yang sedang berlaku di grid; baris yang baru diketik masuk sesudah debounce
        var appliedFilters = [];
        var appliedSignature = '';
        var rowSequence = 0;
        var lastFilteredCount = null;

        // Disusun dari parameter yang dikirim ke grid, supaya isi berkas sama dengan layar.
        // columns + order wajib ikut: tanpanya Export selalu berurut CBID.
        function updateExportLink(d) {
            var order = d.order[0];
            var columns = {};
            columns[order.column] = { data: d.columns[order.column].data };

            $exportBtn.attr('href', exportUrl + '?' + $.param({
                filters: d.filters,
                search: { value: d.search.value },
                columns: columns,
                order: [{ column: order.column, dir: order.dir }]
            }));
        }

        var t = $('#editable_table').DataTable({
            dom: "<'row mb-2'<'col-sm-6'l><'col-sm-6'>><'cb-table-inner't><'row mt-3 align-items-center'<'col-md-5 col-12'i><'col-md-7 col-12'p>>",
            lengthMenu: [15, 25, 50, 100],
            pageLength: 25,
            processing: false,
            serverSide: true,
            ordering: true,
            order: [[1, 'desc']],
            ajax: {
                url: "{{ route('checkbooklist') }}",
                type: "POST",
                dataType: "json",
                data: function (d) {
                    d.search = d.search || {};
                    d.search.value = $searchInput.val() || '';
                    d.filters = appliedFilters;
                    updateExportLink(d);
                }
            },
            columns: col,
            createdRow: function (row) {
                $('td', row).each(function (idx) {
                    if (columnLabels[idx]) {
                        $(this).attr('data-label', columnLabels[idx]);
                    }
                });
            },
            initComplete: function () {
                $('#editable_table_wrapper .dataTables_length select').select2({
                    minimumResultsForSearch: -1
                });
                $('.dataTables_paginate .pagination').addClass('float-right');
            }
        });

        // Show loading skeleton during AJAX fetch
        $('#editable_table').on('preXhr.dt', function () {
            $skeleton.addClass('is-loading');
            $emptyState.prop('hidden', true);
        });

        $('#editable_table').on('xhr.dt', function (e, settings, json) {
            $skeleton.removeClass('is-loading');
            if (!json) return;

            var total = Number(json.iTotalRecords || 0);
            var filtered = Number(json.iTotalDisplayRecords || 0);
            var shown = Array.isArray(json.aaData) ? json.aaData.length : 0;

            if (filtered === total) {
                $resultCount.text('Showing ' + shown + ' of ' + total + ' records');
            } else {
                $resultCount.text('Showing ' + shown + ' of ' + filtered + ' matching records (filtered from ' + total + ')');
            }

            if (lastFilteredCount !== null && filtered !== lastFilteredCount) {
                $liveStatus.text(filtered + ' matching records');
            }
            lastFilteredCount = filtered;

            if (filtered === 0) {
                $emptyState.prop('hidden', false);
                $tableRegion.prop('hidden', true);
            } else {
                $emptyState.prop('hidden', true);
                $tableRegion.prop('hidden', false);
            }
        });

        // Disable DataTables' default TH click handler so only our <button class="cb-sort-btn"> handles sorting
        $('#editable_table thead th').off('click.DT');

        $('#editable_table thead').on('click', '.cb-sort-btn', function () {
            var btn = this;
            var th = btn.closest('th');
            var colIndex = Number($(btn).data('col-index'));
            var currentSort = th.getAttribute('aria-sort');
            var nextDir = currentSort === 'ascending' ? 'desc' : 'asc';
            var nextAria = nextDir === 'asc' ? 'ascending' : 'descending';

            $('#editable_table thead th').removeAttr('aria-sort');
            th.setAttribute('aria-sort', nextAria);

            t.order([[colIndex, nextDir]]).page(0).draw('page');
            $liveStatus.text('Sorted by ' + $(btn).text().trim() + ', ' + nextAria);
            btn.focus();
        });

        function needsValue(operator) {
            return NO_VALUE_OPERATORS.indexOf(operator) === -1;
        }

        function readRow($row) {
            return {
                column: $row.find('.cb-row-column').val() || '',
                operator: $row.find('.cb-row-operator').val() || '',
                value: $.trim($row.find('.cb-row-value').val() || '')
            };
        }

        // Aturannya mengikuti CheckbookFilter::sanitize(): yang akan dibuang server tidak dikirim
        function isComplete(filter) {
            var column = columnByKey[filter.column];
            if (!column || column.operators.indexOf(filter.operator) === -1) return false;
            if (!needsValue(filter.operator)) return true;
            if (column.type === 'date') return /^\d{4}-\d{2}-\d{2}$/.test(filter.value);
            return filter.value !== '';
        }

        function collectFilters() {
            return $filterRows.children().map(function () {
                return readRow($(this));
            }).get().filter(isComplete).map(function (filter) {
                if (!needsValue(filter.operator)) filter.value = '';
                return filter;
            });
        }

        // Menyamakan appliedFilters dengan isi baris; false bila hasilnya tidak akan berubah
        function commitFilters() {
            var filters = collectFilters();
            var signature = filters.map(function (f) { return JSON.stringify(f); }).sort().join();
            var changed = signature !== appliedSignature;

            appliedFilters = filters;
            appliedSignature = signature;

            return changed;
        }

        function buildValueControl($row) {
            var $cell = $row.find('.cb-row-value-cell');
            var column = columnByKey[$row.find('.cb-row-column').val()];
            var operator = $row.find('.cb-row-operator').val();

            $cell.find('select.cb-row-value').select2('destroy');
            $cell.empty();

            if (!column || !needsValue(operator)) return;

            var id = 'cb-value-' + $row.data('row-id');
            var label = 'Nilai untuk ' + column.label;

            if (column.type !== 'list') {
                var type = column.type === 'text' ? 'text' : column.type;
                var $input = $('<input class="form-control form-control-sm cb-row-value">')
                    .attr({ type: type, id: id, 'aria-label': label, autocomplete: 'off' });
                if (type === 'number') $input.attr('step', 'any');
                $cell.append($input);
                return;
            }

            var $select = $('<select class="form-control form-control-sm cb-row-value"></select>').attr('id', id);
            $select.append($('<option value=""></option>'));
            column.choices.forEach(function (choice) {
                $select.append($('<option></option>').val(choice).text(choice));
            });
            $cell.append($('<label class="cb-sr-only"></label>').attr({ id: id + '-label', 'for': id }).text(label), $select);
            $select.select2({ placeholder: 'Pilih nilai', width: '100%' });

            var $selection = $select.next().find('.select2-selection');
            $selection.attr('aria-labelledby', id + '-label ' + $selection.attr('aria-labelledby'));
        }

        function resetOperators($row) {
            var column = columnByKey[$row.find('.cb-row-column').val()];
            var $operator = $row.find('.cb-row-operator').empty();

            (column ? column.operators : []).forEach(function (operator) {
                $operator.append($('<option></option>').val(operator).text(operator));
            });

            $operator.prop('disabled', !column)
                .attr('aria-label', column ? 'Operator untuk ' + column.label : 'Operator');
            $row.find('.cb-row-remove')
                .attr('aria-label', column ? 'Hapus filter ' + column.label : 'Hapus filter');
        }

        // Baris sekolom dikumpulkan, yang digabung OR diletakkan berurutan di akhir kelompoknya,
        // lalu penghubung "dan" / "atau" ditulis sesuai cara server menggabungkannya
        function arrangeRows() {
            var groups = [];
            var groupByKey = {};
            var blanks = [];

            $filterRows.children().each(function () {
                var filter = readRow($(this));
                if (!filter.column) {
                    blanks.push(this);
                    return;
                }
                if (!groupByKey[filter.column]) {
                    groupByKey[filter.column] = { and: [], or: [] };
                    groups.push(groupByKey[filter.column]);
                }
                groupByKey[filter.column][OR_OPERATORS.indexOf(filter.operator) === -1 ? 'and' : 'or'].push(this);
            });

            var ordered = [];
            var connectors = [];
            var orRows = [];

            groups.forEach(function (group) {
                group.and.concat(group.or).forEach(function (row) {
                    var orIndex = group.or.indexOf(row);
                    connectors.push(ordered.length === 0 ? '' : (orIndex > 0 ? 'atau' : 'dan'));
                    ordered.push(row);
                    if (orIndex !== -1 && group.or.length > 1) orRows.push(row);
                });
            });
            blanks.forEach(function (row) {
                connectors.push('');
                ordered.push(row);
            });

            var moved = $filterRows.children().get().some(function (row, i) {
                return row !== ordered[i];
            });
            if (moved) {
                var focused = document.activeElement;
                $filterRows.append(ordered);
                if (focused && $.contains($filterRows[0], focused)) focused.focus();
            }

            ordered.forEach(function (row, i) {
                $(row).toggleClass('is-or', orRows.indexOf(row) !== -1)
                    .children('.cb-connector').text(connectors[i]).prop('hidden', connectors[i] === '');
            });

            $addFilterBtn.prop('disabled', ordered.length >= MAX_FILTER_ROWS);
        }

        function addFilterRow() {
            if ($filterRows.children().length >= MAX_FILTER_ROWS) return;

            var $row = $(
                '<div class="cb-filter-item">' +
                    '<div class="cb-connector" hidden></div>' +
                    '<div class="cb-filter-row">' +
                        '<select class="form-control form-control-sm cb-row-column" aria-label="Kolom filter"></select>' +
                        '<select class="form-control form-control-sm cb-row-operator"></select>' +
                        '<div class="cb-row-value-cell"></div>' +
                        '<button type="button" class="btn btn-outline-danger btn-sm cb-row-remove">&times;</button>' +
                    '</div>' +
                '</div>'
            ).data('row-id', ++rowSequence);

            var $column = $row.find('.cb-row-column').append($('<option value="">Pilih kolom</option>'));
            filterColumns.forEach(function (column) {
                $column.append($('<option></option>').val(column.key).text(column.label));
            });

            $filterRows.append($row);
            resetOperators($row);
            arrangeRows();
            $column.trigger('focus');
        }

        function removeRows($rows) {
            $rows.find('select.cb-row-value').select2('destroy');
            $rows.remove();
            arrangeRows();
        }

        function describeCondition(filter) {
            switch (filter.operator) {
                case '=': return filter.value;
                case 'contain': return 'berisi "' + filter.value + '"';
                case '<>': return 'bukan ' + filter.value;
                case '>=': return '≥ ' + filter.value;
                case '<=': return '≤ ' + filter.value;
                default: return filter.operator;
            }
        }

        function renderActiveFilterChips() {
            var chips = [];
            var q = ($searchInput.val() || '').trim();
            if (q !== '') {
                chips.push({ key: 'search', label: 'Search: "' + q + '"' });
            }

            var conditions = {};
            appliedFilters.forEach(function (filter) {
                conditions[filter.column] = conditions[filter.column] || [];
                conditions[filter.column].push(describeCondition(filter));
            });
            Object.keys(conditions).forEach(function (key) {
                chips.push({ key: key, label: columnByKey[key].label + ': ' + conditions[key].join(', ') });
            });

            $filterChips.empty();
            chips.forEach(function (chip) {
                var $el = $('<span class="cb-chip"></span>').text(chip.label + ' ');
                var $btn = $('<button type="button" class="cb-chip-remove">&times;</button>')
                    .attr({ 'data-filter-key': chip.key, 'aria-label': 'Remove filter ' + chip.label });
                $el.append($btn);
                $filterChips.append($el);
            });

            $activeFilters.prop('hidden', chips.length === 0);
            renderPanelSummary(chips);
        }

        // Jumlah ditulis paling depan supaya tidak ikut terpotong oleh ellipsis
        function renderPanelSummary(chips) {
            var parts = [];
            if (appliedFilters.length) parts.push(appliedFilters.length + ' filter');
            if (chips.length && chips[0].key === 'search') parts.push('pencarian');

            var text = 'Tidak ada filter aktif';
            if (parts.length) {
                text = 'Tabel tersaring (' + parts.join(' + ') + '): ' +
                    chips.map(function (chip) { return chip.label; }).join(' · ');
            }

            $panelSummary.text(text).attr('title', text).toggleClass('is-filtered', parts.length > 0);
        }

        function setPanelCollapsed(collapsed) {
            $panelBody.prop('hidden', collapsed);
            $panelToggle.attr('aria-expanded', String(!collapsed))
                .find('i').toggleClass('fa-chevron-up', !collapsed).toggleClass('fa-chevron-down', collapsed);
        }

        // localStorage bisa melempar (penyimpanan diblokir); panel tetap harus berfungsi
        var panelCollapsed = false;
        try {
            panelCollapsed = window.localStorage.getItem(PANEL_STORAGE_KEY) === '1';
        } catch (e) {}
        setPanelCollapsed(panelCollapsed);
        renderActiveFilterChips();

        $panelToggle.on('click', function () {
            var collapsed = !$panelBody.prop('hidden');
            setPanelCollapsed(collapsed);
            try {
                window.localStorage.setItem(PANEL_STORAGE_KEY, collapsed ? '1' : '0');
            } catch (e) {}
        });

        function applyFiltersResetPage() {
            $clearSearchBtn.prop('hidden', ($searchInput.val() || '').length === 0);
            commitFilters();
            renderActiveFilterChips();
            t.page(0).draw('page');
        }

        // 300ms debounce; baris yang belum lengkap tidak mengubah apa pun, jadi tidak ada permintaan
        var filterTimer = null;
        function scheduleFilters() {
            clearTimeout(filterTimer);
            filterTimer = setTimeout(function () {
                if (commitFilters()) {
                    renderActiveFilterChips();
                    t.page(0).draw('page');
                }
            }, 300);
        }

        $addFilterBtn.on('click', addFilterRow);

        $filterRows.on('change', '.cb-row-column', function () {
            var $row = $(this).closest('.cb-filter-item');
            resetOperators($row);
            buildValueControl($row);
            arrangeRows();
            scheduleFilters();
        });

        $filterRows.on('change', '.cb-row-operator', function () {
            var $row = $(this).closest('.cb-filter-item');
            var hasControl = $row.find('.cb-row-value').length > 0;
            if (hasControl !== needsValue($(this).val())) buildValueControl($row);
            arrangeRows();
            scheduleFilters();
        });

        $filterRows.on('input change', '.cb-row-value', scheduleFilters);

        $filterRows.on('click', '.cb-row-remove', function () {
            removeRows($(this).closest('.cb-filter-item'));
            $addFilterBtn.trigger('focus');
            scheduleFilters();
        });

        // 300ms Debounced Global Search
        var searchTimer = null;
        $searchInput.on('input', function () {
            $clearSearchBtn.prop('hidden', ($searchInput.val() || '').length === 0);
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                applyFiltersResetPage();
            }, 300);
        });

        $clearSearchBtn.on('click', function () {
            clearTimeout(searchTimer);
            $searchInput.val('').trigger('focus');
            applyFiltersResetPage();
        });

        // Remove individual chip
        $filterChips.on('click', '.cb-chip-remove', function () {
            var key = $(this).data('filter-key');
            if (key === 'search') {
                clearTimeout(searchTimer);
                $searchInput.val('');
            } else {
                removeRows($filterRows.children().filter(function () {
                    return readRow($(this)).column === key;
                }));
            }
            applyFiltersResetPage();
        });

        function resetAllFilters() {
            clearTimeout(searchTimer);
            clearTimeout(filterTimer);
            $searchInput.val('');
            removeRows($filterRows.children());
            applyFiltersResetPage();
        }

        $('#cb-reset-filters, #cb-empty-reset-btn').on('click', resetAllFilters);

        // Expand/collapse product detail row
        $('#editable_table tbody').on('click', 'td.dt-control', function () {
            var tr = $(this).closest('tr');
            var row = t.row(tr);
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('dt-hasChild shown');
            } else {
                var data = row.data();
                if (data && data.allproduct_id > 0) {
                    $.ajax({
                        type: "POST",
                        url: "getproductinformationdetail",
                        data: { id: data.allproduct_id, type_id: data.type_id },
                        dataType: "json",
                        success: function (response) {
                            row.child(response).show();
                        }
                    });
                    tr.addClass('dt-hasChild shown');
                }
            }
        });

        // Inline Status Dropdown Handlers
        jQuery(document).delegate('a.repairstatusclicked', 'click', function (e) {
            e.preventDefault();
            var textchanged = jQuery(this).text();
            var idstatus = jQuery(this).attr('data-idstatus');
            var idcheckbook = jQuery(this).attr('data-idcheckbook');
            var backcolor = jQuery(this).attr('data-backcolor');
            var color = jQuery(this).attr('data-color');

            swal({
                title: "Apakah anda yakin?",
                text: "Data akan dirubah!",
                type: "warning",
                confirmButtonText: "Perbaharui",
                cancelButtonText: "Batal",
                showCancelButton: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var idstatusold = $('a.valuerepairstatusdropdown' + idcheckbook).attr('data-idstatus');
                    if (idstatusold != idstatus) {
                        $.ajax({
                            type: "POST",
                            url: "updatecheckbookrepairstatus",
                            data: { idstatus: idstatus, idcheckbook: idcheckbook },
                            dataType: "json",
                            success: function () {
                                $('a.valuerepairstatusdropdown' + idcheckbook).text(textchanged).attr('data-idstatus', idstatus).attr('style', 'border: 1px solid #ccc; padding: 0.575rem 0.75rem; line-height: 1.5; background-color:' + backcolor + '; color: ' + color + ';');
                                $('a.valuewostatusdropdown' + idcheckbook).attr('style', 'border: 1px solid #ccc; padding: 0.575rem 0.75rem; line-height: 1.5; background-color:' + backcolor + '; color: ' + color + ';');
                            }
                        });
                    }
                } else {
                    swal("Data anda aman!", "error");
                }
            }).catch(swal.noop);
        });

        jQuery(document).delegate('a.wostatusclicked', 'click', function (e) {
            e.preventDefault();
            var textchanged = jQuery(this).text();
            var idstatus = jQuery(this).attr('data-idstatus');
            var idcheckbook = jQuery(this).attr('data-idcheckbook');

            swal({
                title: "Apakah anda yakin?",
                text: "Data akan dirubah!",
                type: "warning",
                confirmButtonText: "Perbaharui",
                cancelButtonText: "Batal",
                showCancelButton: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var idstatusold = $('a.valuewostatusdropdown' + idcheckbook).attr('data-idstatus');
                    if (idstatusold != idstatus) {
                        $.ajax({
                            type: "POST",
                            url: "updatecheckbookwostatus",
                            data: { idstatus: idstatus, idcheckbook: idcheckbook },
                            dataType: "json",
                            success: function () {
                                $('a.valuewostatusdropdown' + idcheckbook).text(textchanged).attr('data-idstatus', idstatus);
                            }
                        });
                    }
                } else {
                    swal("Data anda aman!", "error");
                }
            }).catch(swal.noop);
        });

        jQuery(document).delegate('a.wsstatusclicked', 'click', function (e) {
            e.preventDefault();
            var textchanged = jQuery(this).text();
            var idstatus = jQuery(this).attr('data-idstatus');
            var idcheckbook = jQuery(this).attr('data-idcheckbook');

            swal({
                title: "Apakah anda yakin?",
                text: "Data akan dirubah!",
                type: "warning",
                confirmButtonText: "Perbaharui",
                cancelButtonText: "Batal",
                showCancelButton: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var idstatusold = $('a.valuewsstatusdropdown' + idcheckbook).attr('data-idstatus');
                    if (idstatusold != idstatus) {
                        $.ajax({
                            type: "POST",
                            url: "updatecheckbookwsstatus",
                            data: { idstatus: idstatus, idcheckbook: idcheckbook },
                            dataType: "json",
                            success: function () {
                                $('a.valuewsstatusdropdown' + idcheckbook).text(textchanged).attr('data-idstatus', idstatus);
                            }
                        });
                    }
                } else {
                    swal("Data anda aman!", "error");
                }
            }).catch(swal.noop);
        });
    });
</script>
@stop
