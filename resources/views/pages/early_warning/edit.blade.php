@extends('layouts.app')

@section('title', 'Edit Early Warning')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Early Warning</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Early Warning</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Edit Early Warning</h2>

                <div class="card">
                    <form action="{{ route('early-warning.update', $earlyWarning->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Update Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $earlyWarning->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Disaster Category</label>
                                <select class="form-control @error('disaster_category_id') is-invalid @enderror" name="disaster_category_id">
                                    @foreach($disasterCategories as $category)
                                        <option value="{{ $category->id }}" {{ old('disaster_category_id', $earlyWarning->disaster_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('disaster_category_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Disaster Forecast Date</label>
                                <input type="text" class="form-control datepicker @error('disaster_forecast_date') is-invalid @enderror" name="disaster_forecast_date" value="{{ old('disaster_forecast_date', $earlyWarning->disaster_forecast_date->format('Y-m-d')) }}">
                                @error('disaster_forecast_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Subdistricts</label>
                                <select class="form-control select2 @error('subdistrict_id') is-invalid @enderror" name="subdistrict_id[]" multiple>
                                    @foreach($subdistricts as $subdistrict)
                                        <option value="{{ $subdistrict->id }}" {{ in_array($subdistrict->id, old('subdistrict_id', $earlyWarning->subdistricts->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $subdistrict->name }}</option>
                                    @endforeach
                                </select>
                                @error('subdistrict_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label>Affected Locations</label> --}}
                                <input type="hidden" class="form-control" name="affected_locations" value="{{ implode(', ', $earlyWarning->subdistricts->pluck('name')->toArray()) }}" readonly>
                            {{-- </div> --}}

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="6">{{ old('description', $earlyWarning->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">
                                @if ($earlyWarning->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $earlyWarning->image) }}" alt="" style="width: 100px; height: 100px;" class="img-thumbnail">
                                    </div>
                                @endif
                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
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
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });

            $('.select2').trigger('change');
        });
    </script>
@endpush
