@extends('layouts.app')

@section('title', 'View Detail Data Company Profile')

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
                <h1>Detail</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Company Profiles</div>
                </div>
            </div>


            <div class="container mt-4">
                <h2 class="section-title">Lihat Detail Penguna</h2>
                <p class="section-lead">
                    Halaman ini berfungsi untuk melihat detail pengguna (Company Profiles) secara terperinci
                </p>


                <a href="{{ route('company-profiles.index') }}" class="btn btn-secondary  btn-warning mb-3">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <div class="card">
                    <div class="card-body row">
                        <div class="col-md-4 text-center mb-3">
                            @if ($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-fluid rounded"
                                    style="max-width: 300px;">
                            @else
                                <span class="badge badge-danger">Tidak Ada Foto</span>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $profile->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $profile->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $profile->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Website</th>
                                    <td>{{ $profile->website }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $profile->address }}</td>
                                </tr>
                                <tr>
                                    <th>Latitude</th>
                                    <td>{{ $profile->latitude }}</td>
                                </tr>
                                <tr>
                                    <th>Longitude</th>
                                    <td>{{ $profile->longitude }}</td>
                                </tr>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
