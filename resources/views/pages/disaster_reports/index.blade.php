@extends('layouts.app')

@section('title', 'Disaster Reports')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Disaster Reports</h1>
                <div class="section-header-button">
                    <a href="{{ route('disaster-reports.create') }}" class="btn btn-primary">Add New Report</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Disaster Reports</a></div>
                    <div class="breadcrumb-item">All Reports</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Disaster Reports</h2>
                <p class="section-lead">
                    You can manage all disaster reports, such as editing, deleting and more.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Reports</h4>
                            </div>
                            <div class="card-body">

                                <div class="float-right">
                                    <form method="GET" action="{{ route('disaster-reports.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search by title" name="title">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    @if($disasterReports->isEmpty())
                                        <div class="text-center">
                                            <h4>Belum ada data</h4>
                                            <img src="{{ asset('img/no-data.png') }}" alt="No Data" style="width: 200px; height: auto;">
                                        </div>
                                    @else
                                        <table class="table-striped table">
                                            <thead>
                                                <tr>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>Location Name</th>
                                                    <th>Distance</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($disasterReports as $report)
                                                    <tr>
                                                        <!-- Title -->
                                                        <td>{{ $report->title }}</td>

                                                        <!-- Description (cut off if too long) -->
                                                        <td>
                                                            {{ Str::limit($report->description, 50, '...') }}
                                                        </td>

                                                        <!-- Location Name -->
                                                        <td>{{ $report->location_name }}</td>

                                                        <!-- Distance -->
                                                        <td>{{ $report->distance }}</td>

                                                        <!-- Status -->
                                                        <td>
                                                            <span class="badge badge-{{ $report->status == 'sent' ? 'primary' : ($report->status == 'accepted' ? 'success' : 'warning') }}">
                                                                {{ ucfirst($report->status) }}
                                                            </span>
                                                        </td>

                                                        <!-- Action buttons -->
                                                        <td>
                                                            <div class="d-flex justify-content-left">
                                                                <a href='{{ route('disaster-reports.show', $report->id) }}'
                                                                    class="btn btn-sm btn-primary btn-icon">
                                                                    <i class="fas fa-eye"></i> Show
                                                                </a>

                                                                <a href='{{ route('disaster-reports.edit', $report->id) }}'
                                                                    class="btn btn-sm btn-info btn-icon ml-2">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>

                                                                <form action="{{ route('disaster-reports.destroy', $report->id) }}" method="POST"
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
                                            </tbody>
                                        </table>
                                    @endif
                                </div>

                                <div class="float-right">
                                    {{ $disasterReports->withQueryString()->links() }}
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
            return confirm('Apakah Anda yakin ingin menghapus laporan ini?');
        }
    </script>
@endpush
