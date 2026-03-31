@extends('layouts.app')

@section('title', 'Company Profiles')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Company Profiles</h1>
                <div class="section-header-button">
                    <a href="{{ route('company-profiles.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Company Profiles</a></div>
                    <div class="breadcrumb-item">All Companies</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>

                <h2 class="section-title">Company Profiles</h2>
                <p class="section-lead">
                    You can view all company profiles here.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Companies</h4>
                            </div>
                            <div class="card-body">

                                <div class="float-right">
                                    <form method="GET" action="{{ route('company-profiles.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search by name"
                                                name="name">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    @if ($companies->isEmpty())
                                        <div class="text-center">
                                            <h4>No data available</h4>
                                            <img src="{{ asset('img/no-data.png') }}" alt="No Data"
                                                style="width: 200px; height: auto;">
                                        </div>
                                    @else
                                        <table class="table-striped table">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Website</th>
                                                <th>Address</th>
                                                <th>Logo</th>
                                                <th>Action</th>
                                            </tr>
                                            @foreach ($companies as $company)
                                                <tr>
                                                    <td>{{ $company->name }}</td>
                                                    <td>{{ $company->email ?? 'N/A' }}</td>
                                                    <td>{{ $company->phone ?? 'N/A' }}</td>
                                                    <td>{{ $company->website ?? 'N/A' }}</td>
                                                    <td>{{ $company->address }}</td>

                                                    <td>
                                                        @if ($company->logo)
                                                            <img src="{{ asset('storage/' . $company->logo) }}"
                                                                alt="" style="width: 50px; height: 50px;"
                                                                class="img-thumbnail">
                                                        @else
                                                            <span class="badge badge-danger">No Logo</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        <div class="d-flex justify-content-left">
                                                            <a href="{{ route('company-profiles.show', $company->id) }}"
                                                                class="btn btn-sm btn-warning btn-icon mr-2">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                            <a href='{{ route('company-profiles.edit', $company->id) }}'
                                                                class="btn btn-sm btn-info btn-icon mr-2">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>

                                                            <a href='{{ route('company-profiles.destroy', $company->id) }}'
                                                                class="btn btn-sm btn-danger btn-icon mr-2">
                                                                <i class="fas fa-edit"></i> Delet
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif
                                </div>

                                <div class="float-right">
                                    {{ $companies->withQueryString()->links() }}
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
@endpush
