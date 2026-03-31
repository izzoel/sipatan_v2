@extends('layouts.app')

@section('title', 'Villages')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Villages</h1>
                <div class="section-header-button">
                    <a href="{{ route('villages.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Villages</a></div>
                    <div class="breadcrumb-item">All Villages</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Villages</h2>
                <p class="section-lead">
                    You can manage all Villages, such as editing, deleting, and more.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Villages</h4>
                            </div>
                            <div class="card-body">

                                <div class="float-right">
                                    <form method="GET" action="{{ route('villages.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search" name="name">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    @if($villages->isEmpty())
                                        <div class="text-center">
                                            <h4>Belum ada data</h4>
                                            <img src="{{ asset('img/no-data.png') }}" alt="No Data" style="width: 200px; height: auto;">
                                        </div>
                                    @else
                                        <table class="table-striped table">
                                            <tr>
                                                <th>Name</th>
                                                <th>Subdistrict</th>
                                                <th>Created At</th>
                                                <th>Action</th>
                                            </tr>
                                            @foreach ($villages as $village)
                                                <tr>
                                                    <td>{{ $village->name }}</td>
                                                    <td>{{ $village->subdistrict->name }}</td>
                                                    <td>{{ $village->created_at->format('Y-m-d H:i:s') }}</td>
                                                    <td>
                                                        <div class="d-flex justify-content-center">
                                                            <a href="{{ route('villages.edit', $village->id) }}"
                                                                class="btn btn-sm btn-info btn-icon">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>

                                                            <form action="{{ route('villages.destroy', $village->id) }}" method="POST"
                                                                class="ml-2" onsubmit="return confirmDelete()">
                                                                <input type="hidden" name="_method" value="DELETE" />
                                                                <input type="hidden" name="_token"
                                                                    value="{{ csrf_token() }}" />
                                                                <button class="btn btn-sm btn-danger btn-icon confirm-delete">
                                                                    <i class="fas fa-times"></i> Delete
                                                                </button>
                                                            </form>

                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif
                                </div>
                                <div class="float-right">
                                    {{ $villages->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
    <script>
        function confirmDelete() {
            return confirm('Apakah Anda yakin ingin menghapus desa ini?');
        }
    </script>

@endpush
