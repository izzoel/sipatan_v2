@extends('layouts.app')

@section('title', 'Field Assignment Detail')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Field Assignment Detail</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('field-assignments.index') }}">Field Assignments</a></div>
                    <div class="breadcrumb-item">Field Assignment Detail</div>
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
                                <h4>Assignment ID: {{ $fieldAssignment->id }}</h4>
                            </div>
                            <div class="card-body">
                                <h5>Assignment Information</h5>
                                <p><strong>Report Title:</strong> {{ $fieldAssignment->disasterReport->title ?? 'N/A' }}</p>
                                <p><strong>Team  Name:</strong> {{ $fieldAssignment->name ?? 'N/A' }}</p>
                                <p><strong>Team Leader:</strong> {{ $fieldAssignment->teamLeader->name ?? 'N/A' }}</p>
                                <p><strong>Team Members:</strong> {{ $fieldAssignment->team_member_names ?? 'N/A' }}</p>
                                <p><strong>Equipment Description:</strong> {{ $fieldAssignment->equipment_description ?? 'N/A' }}</p>
                                <p><strong>Feedback Report:</strong> {{ $fieldAssignment->feedback_report ?? 'N/A' }}</p>
                                <p><strong>Status:</strong>
                                    <span class="badge badge-{{ $fieldAssignment->status == 'process' ? 'warning' : 'success' }}">
                                        {{ ucfirst($fieldAssignment->status) }}
                                    </span>
                                </p>
                                <p><strong>Created At:</strong> {{ $fieldAssignment->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="card-footer text-right">
                                <a href="{{ route('field-assignments.index') }}" class="btn btn-primary">Back to Assignments</a>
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
