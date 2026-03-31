@extends('layouts.app')

@section('title', 'Edit Village')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Village</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Villages</a></div>
                    <div class="breadcrumb-item">Edit Village</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Edit Village</h2>

                <div class="card">
                    <form action="{{ route('villages.update', $village->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Village Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Village Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $village->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="subdistrict_id">Subdistrict</label>
                                <select class="form-control select2 @error('subdistrict_id') is-invalid @enderror" id="subdistrict_id" name="subdistrict_id" required>
                                    <option value="">Select Subdistrict</option>
                                    @foreach($subdistricts as $subdistrict)
                                        <option value="{{ $subdistrict->id }}" {{ $village->subdistrict_id == $subdistrict->id ? 'selected' : '' }}>
                                            {{ $subdistrict->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subdistrict_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <button class="btn btn-primary">Update Village</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endpush
