@extends('layouts.app')

@section('title', 'Disaster Report Detail')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Disaster Report Detail</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('disaster-reports.index') }}">Disaster Reports</a></div>
                    <div class="breadcrumb-item">Disaster Report Detail</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Report ID: {{ $disasterReport->id }}</h4>
                            </div>
                            <div class="card-body">
                                <h5>Report Information</h5>
                                <p><strong>Title:</strong> {{ $disasterReport->title }}</p>
                                <p><strong>Description:</strong> {{ $disasterReport->description }}</p>
                                <p><strong>Location Name:</strong> {{ $disasterReport->location_name }}</p>
                                <p><strong>Distance:</strong> {{ $disasterReport->distance }} km</p>
                                <p><strong>Status:</strong>
                                    <span class="badge badge-{{ $disasterReport->status == 'sent' ? 'primary' : ($disasterReport->status == 'accepted' ? 'success' : 'warning') }}">
                                        {{ ucfirst($disasterReport->status) }}
                                    </span>
                                </p>
                                <p><strong>Created At:</strong> {{ $disasterReport->created_at->format('d M Y, H:i') }}</p>

                                <h5>Reporter Information</h5>
                                <p><strong>Name:</strong> {{ $disasterReport->user->name }}</p>
                                <p><strong>Email:</strong> {{ $disasterReport->user->email }}</p>
                                <p><strong>Phone:</strong> {{ $disasterReport->user->phone }}</p>

                                <h5>Admin Handling</h5>
                                <p><strong>Admin Name:</strong> {{ $disasterReport->admin ? $disasterReport->admin->name : '-' }}</p>

                                <h5>Team Handling</h5>
                                <p><strong>Team Leader:</strong> {{ $disasterReport->tim ? $disasterReport->tim->name : '-' }}</p>
                                <p><strong>Team Member:</strong></p>
                                <ul>
                                    @forelse($teamMembers as $member)
                                        <li>{{ $member }}</li>
                                    @empty
                                        <p>-</p>
                                    @endforelse
                                </ul>

                                @if($disasterReport->image)
                                    <h5>Report Images</h5>
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <img src="{{ asset('storage/' . $disasterReport->image) }}" class="img-fluid" alt="Report Image">
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer text-right">
                                <a href="{{ route('disaster-reports.index') }}" class="btn btn-primary">Back to Reports</a>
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
@endpush
