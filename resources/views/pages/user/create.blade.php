@extends('layouts.app')

@section('title', 'Create User Forms')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Create Forms</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Users</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Create User</h2>

                <div class="card">
                    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-header">
                            <h4>Input Text</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    name="username" value="{{ old('username') }}">
                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                    </div>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        name="password">
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    name="password_confirmation">
                                @error('password_confirmation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>NIK</label>
                                <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik"
                                    value="{{ old('nik') }}">
                                @error('nik')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone') }}">
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address" value="{{ old('address') }}">
                            </div>
                            <div class="form-group">
                                <label>RT</label>
                                <input type="text" class="form-control" name="rt" value="{{ old('rt') }}">
                            </div>
                            <div class="form-group">
                                <label>RW</label>
                                <input type="text" class="form-control" name="rw" value="{{ old('rw') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="selectgroup w-100">
                                    <label class="selectgroup-item">
                                        <input type="radio" name="status" value="people" class="selectgroup-input"
                                            {{ old('status') == 'people' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Masyarakat</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="status" value="member" class="selectgroup-input"
                                            {{ old('status') == 'member' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Member</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="status" value="leader" class="selectgroup-input"
                                            {{ old('status') == 'leader' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Leader</span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Roles</label>
                                <div class="selectgroup w-100">
                                    <label class="selectgroup-item">
                                        <input type="radio" name="roles" value="user" class="selectgroup-input"
                                            {{ old('roles') == 'user' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">User</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="roles" value="tim" class="selectgroup-input"
                                            {{ old('roles') == 'tim' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Tim</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="roles" value="admin" class="selectgroup-input"
                                            {{ old('roles') == 'admin' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Admin</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="roles" value="super_admin"
                                            class="selectgroup-input"
                                            {{ old('roles') == 'super_admin' ? 'checked' : '' }}>
                                        <span class="selectgroup-button">Super Admin</span>
                                    </label>

                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Subdistrict</label>
                                <select class="form-control select2" id="subdistrict" name="subdistrict_id">
                                    <option value="">Select Subdistrict</option>
                                    @foreach ($subdistricts as $subdistrict)
                                        <option value="{{ $subdistrict->id }}"
                                            {{ old('subdistrict_id') == $subdistrict->id ? 'selected' : '' }}>
                                            {{ $subdistrict->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Village</label>
                                <select class="form-control select2" id="village" name="village_id">
                                    <option value="">Select Village</option>
                                    <!-- Village options will be populated by JavaScript based on subdistrict selection -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Photo</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                    name="image">
                                <small class="form-text text-muted">Format: jpeg, png, jpg, webp. Maks: 6MB</small>
                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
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
    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $('#subdistrict').on('change', function() {
                var subdistrictId = $(this).val();
                var villageSelect = $('#village');
                villageSelect.empty().append('<option value="">Select Village</option>');
                if (subdistrictId) {
                    $.ajax({
                        url: '{{ route('subdistrict.villages', ['subdistrict' => '__subdistrict_id__']) }}'
                            .replace('__subdistrict_id__', subdistrictId),
                        method: 'GET',
                        success: function(data) {
                            $.each(data.villages, function(index, village) {
                                villageSelect.append('<option value="' + village.id +
                                    '">' + village.name + '</option>');
                            });
                        }
                    });
                }
            });

            $('#subdistrict').trigger('change');
        });
    </script>
@endpush
