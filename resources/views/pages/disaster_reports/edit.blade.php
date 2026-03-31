@extends('layouts.app')

@section('title', 'Edit Disaster Report')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Disaster Report</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Disaster Reports</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Edit Disaster Report</h2>

                <div class="card">
                    <form action="{{ route('disaster-reports.update', $disasterReport->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Update Disaster Report</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>User</label>
                                <select class="form-control select2 @error('user_id') is-invalid @enderror" name="user_id">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $disasterReport->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Admin</label>
                                <select class="form-control select2 @error('admin_id') is-invalid @enderror" name="admin_id">
                                    <option value="" {{ old('admin_id', $disasterReport->admin_id) == null ? 'selected' : '' }}>None</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ old('admin_id', $disasterReport->admin_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('admin_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Tim</label>
                                <select class="form-control select2 @error('tim_id') is-invalid @enderror" name="tim_id">
                                    <option value="" {{ old('tim_id', $disasterReport->tim_id) == null ? 'selected' : '' }}>None</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ old('tim_id', $disasterReport->tim_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tim_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $disasterReport->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="6">{{ old('description', $disasterReport->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>LatLong</label>
                                <input type="text" class="form-control @error('latlong') is-invalid @enderror" name="latlong" value="{{ old('latlong', $disasterReport->latlong) }}">
                                @error('latlong')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Distance</label>
                                <input type="text" class="form-control @error('distance') is-invalid @enderror" name="distance" value="{{ old('distance', $disasterReport->distance) }}">
                                @error('distance')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Location Name</label>
                                <input type="text" class="form-control @error('location_name') is-invalid @enderror" name="location_name" value="{{ old('location_name', $disasterReport->location_name) }}">
                                @error('location_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status">
                                    <option value="sent" {{ old('status', $disasterReport->status) == 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="accepted" {{ old('status', $disasterReport->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="otw" {{ old('status', $disasterReport->status) == 'otw' ? 'selected' : '' }}>On The Way</option>
                                    <option value="process" {{ old('status', $disasterReport->status) == 'process' ? 'selected' : '' }}>Process</option>
                                    <option value="finish" {{ old('status', $disasterReport->status) == 'finish' ? 'selected' : '' }}>Finish</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">
                                @if ($disasterReport->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $disasterReport->image) }}" alt="" style="width: 100px; height: 100px;" class="img-thumbnail">
                                    </div>
                                @endif
                                @error('image')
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
    <script src="{{ asset('library/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('library/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endpush
