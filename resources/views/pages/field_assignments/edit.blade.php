@extends('layouts.app')

@section('title', 'Edit Field Assignment')

@push('style')
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Field Assignment</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('field-assignments.index') }}">Field Assignments</a></div>
                    <div class="breadcrumb-item">Edit Field Assignment</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Edit Field Assignment</h2>

                <div class="card">
                    <form action="{{ route('field-assignments.update', $fieldAssignment->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Field Assignment Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Disaster Report</label>
                                <select class="form-control select2 @error('report_id') is-invalid @enderror" name="report_id">
                                    <option value="">Select Disaster Report</option>
                                    @foreach($disasterReports as $report)
                                        <option value="{{ $report->id }}" {{ $fieldAssignment->report_id == $report->id ? 'selected' : '' }}>
                                            {{ $report->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('report_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Tim Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $fieldAssignment->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Team Leader</label>
                                <select class="form-control select2 @error('team_leader') is-invalid @enderror" name="team_leader">
                                    <option value="">Select Team Leader</option>
                                    @foreach($leaders as $leader)
                                        <option value="{{ $leader->id }}" {{ $fieldAssignment->team_leader == $leader->id ? 'selected' : '' }}>
                                            {{ $leader->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('team_leader')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Team Members</label>
                                <select class="form-control select2 @error('team_member') is-invalid @enderror" name="team_member[]" multiple>
                                    @foreach($members as $member)
                                        {{-- <option value="{{ $member->id }}" {{ in_array($member->id, json_decode($fieldAssignment->team_member, true)) ? 'selected' : '' }}> --}}
                                        <option value="{{ $member->id }}" {{ in_array($member->id, $fieldAssignment->team_member) ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('team_member')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Equipment Description</label>
                                <textarea class="form-control @error('equipment_description') is-invalid @enderror" name="equipment_description">{{ $fieldAssignment->equipment_description }}</textarea>
                                @error('equipment_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Feedback Report</label>
                                <textarea class="form-control @error('feedback_report') is-invalid @enderror" name="feedback_report">{{ $fieldAssignment->feedback_report }}</textarea>
                                @error('feedback_report')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status">
                                    <option value="process" {{ $fieldAssignment->status == 'process' ? 'selected' : '' }}>Process</option>
                                    <option value="finish" {{ $fieldAssignment->status == 'finish' ? 'selected' : '' }}>Finish</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endpush
