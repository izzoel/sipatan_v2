@extends('layouts.app')

@section('title', 'Show Profile')

@push('style')
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-social/assets/css/bootstrap.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Your Profile</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Profile</div>
                </div>
            </div>
            <div class="section-body">
                <h2 class="section-title">Profile Information</h2>

                <div class="row mt-sm-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Profile Details</h4>
                            </div>
                            <div class="card-body">
                                <div class="card profile-widget">
                                    <div class="profile-widget-header">
                                        <img alt="image"
                                            src="{{ auth()->user()->image ? asset('storage/' . auth()->user()->image) : asset('img/avatar/avatar-1.png') }}"
                                            class="rounded-circle profile-widget-picture">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-12">
                                        <label>Name</label>
                                        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Email</label>
                                        <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-12">
                                        <label>Phone</label>
                                        <input type="tel" class="form-control" value="{{ $user->phone }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Address</label>
                                        <input type="text" class="form-control" value="{{ $user->address }}" readonly>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6 col-12">
                                        <label>RT</label>
                                        <input type="text" class="form-control" value="{{ $user->rt }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>RW</label>
                                        <input type="text" class="form-control" value="{{ $user->rw }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Subdistrict ID</label>
                                        <input type="text" class="form-control" value="{{ $user->subdistrict->name }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Village ID</label>
                                        <input type="text" class="form-control" value="{{ $user->village->name }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Status</label>
                                        <input type="text" class="form-control" value="{{ $user->status }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Lat/Long</label>
                                        <input type="text" class="form-control" value="{{ $user->latlong }}" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-12">
                                        <label>Roles</label>
                                        <input type="text" class="form-control" value="{{ $user->roles }}" readonly>
                                    </div>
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
    <script src="{{ asset('library/summernote/dist/summernote-bs4.js') }}"></script>
@endpush
