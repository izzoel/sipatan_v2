@extends('layouts.app')

@section('title', 'Create Early Warning')

@push('style')
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Create Early Warning</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Early Warning</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Create Early Warning</h2>

                <div class="card">
                    <form action="{{ route('early-warning.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-header">
                            <h4>Warning Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Disaster Category</label>
                                <select class="form-control @error('disaster_category_id') is-invalid @enderror" name="disaster_category_id">
                                    <option value="">Select Disaster Category</option>
                                    @foreach($disasterCategories as $category)
                                        <option value="{{ $category->id }}" {{ old('disaster_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('disaster_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Subdistricts</label>
                                <select class="form-control select2 @error('subdistrict_id') is-invalid @enderror" name="subdistrict_id[]" multiple>
                                    @foreach($subdistricts as $subdistrict)
                                        <option value="{{ $subdistrict->id }}" {{ in_array($subdistrict->id, old('subdistrict_id', [])) ? 'selected' : '' }}>{{ $subdistrict->name }}</option>
                                    @endforeach
                                </select>
                                @error('subdistrict_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label>Affected Locations</label>
                                <input type="text" class="form-control @error('affected_locations') is-invalid @enderror" name="affected_locations" value="{{ implode(', ', old('subdistrict_id', [])) }}" readonly>
                                @error('affected_locations')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div> --}}
                            <input type="hidden" name="affected_locations" value="{{ old('affected_locations') }}">

                            <div class="form-group">
                                <label>Disaster Forecast Date</label>
                                <input type="text" class="form-control datepicker @error('disaster_forecast_date') is-invalid @enderror" name="disaster_forecast_date" value="{{ old('disaster_forecast_date') }}">
                                @error('disaster_forecast_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="6">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('library/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('library/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2().on('change', function() {
                const selectedIds = $(this).val();
                const affectedLocations = selectedIds.map(id => {
                    return $('option[value="' + id + '"]').text();
                });
                $('input[name="affected_locations"]').val(affectedLocations.join(', '));
            });

            $('.datepicker').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                locale: { format: 'YYYY-MM-DD' }
            });
        });
    </script>
@endpush
