@extends('layouts.app')

@section('title', 'Early Warnings')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Early Warnings</h1>
                <div class="section-header-button">
                    <a href="{{ route('early-warning.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Early Warnings</a></div>
                    <div class="breadcrumb-item">All Warnings</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Early Warnings</h2>
                <p class="section-lead">
                    Manage all early warnings, such as editing, deleting, and more.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Warnings</h4>
                            </div>
                            <div class="card-body">

                                <div class="float-right">
                                    <form method="GET" action="{{ route('early-warning.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search by title" name="title" value="{{ request('title') }}">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    @if($earlyWarnings->isEmpty())
                                        <div class="text-center">
                                            <h4>Belum ada data</h4>
                                            <img src="{{ asset('img/no-data.png') }}" alt="No Data" style="width: 200px; height: auto;">
                                        </div>
                                    @else
                                        <table class="table-striped table">
                                            <tr>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Affected Locations</th>
                                                <th>Disaster Forecast Date</th>
                                                <th>Image</th>
                                                <th>Action</th>
                                            </tr>
                                            @foreach ($earlyWarnings as $warning)
                                                <tr>
                                                    <td>{{ $warning->title }}</td>
                                                    <td>{{ $warning->disasterCategory->name }}</td>
                                                    <td>
                                                        @if ($warning->subdistricts->isNotEmpty())
                                                            @foreach ($warning->subdistricts as $subdistrict)
                                                                {{ $subdistrict->name }}{{ !$loop->last ? ', ' : '' }}
                                                            @endforeach
                                                        @else
                                                            <span class="badge badge-warning">No Affected Locations</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $warning->disaster_forecast_date->format('d M Y') }}</td>
                                                    <td>
                                                        @if ($warning->image)
                                                            <img src="{{ asset('storage/'.$warning->image) }}" alt="" style="width: 80px; height: 80px;" class="img-thumbnail">
                                                        @else
                                                            <span class="badge badge-danger">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-left">
                                                            <a href="{{ route('early-warning.edit', $warning->id) }}" class="btn btn-sm btn-info btn-icon">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>

                                                            <form action="{{ route('early-warning.destroy', $warning->id) }}" method="POST"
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
                                    {{ $earlyWarnings->withQueryString()->links() }}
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

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/features-posts.js') }}"></script>
    <script>
        function confirmDelete() {
            return confirm('Apakah Anda yakin ingin menghapus peringatan dini ini?');
        }
    </script>
@endpush
