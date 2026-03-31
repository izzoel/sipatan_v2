@extends('layouts.app')

@section('title', 'Edit Saku Book')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Saku Book</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Saku Book</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Edit Saku Book</h2>

                <div class="card">
                    <form action="{{ route('saku-book.update', $sakuBook->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Update Information</h4>
                        </div>
                        <div class="card-body">
                            {{-- <div class="form-group">
                                <label>User</label>
                                <select class="form-control select2 @error('user_id') is-invalid @enderror" name="user_id">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $user->id == old('user_id', $sakuBook->user_id) ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> --}}

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $sakuBook->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>File PDF</label>
                                <input type="file" class="form-control @error('file') is-invalid @enderror" name="file">
                                @if ($sakuBook->file)
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $sakuBook->file) }}" target="_blank">Download Current File</a>
                                    </div>
                                    <small class="form-text text-muted">If you upload a new file, it will replace the current one.</small>
                                @endif
                                @error('file')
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
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endpush
