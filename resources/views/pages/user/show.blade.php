@extends('layouts.app')

@section('title', 'View Detail Data Penguna ')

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
                <h1>Detail Penguna / User</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Users</div>
                </div>
            </div>


            <div class="container mt-4">
                <h2 class="section-title">Lihat Detail Penguna</h2>
                <p class="section-lead">
                    Halaman ini berfungsi untuk melihat detail pengguna (user) secara terperinci
                </p>


                <a href="{{ route('user.index') }}" class="btn btn-secondary  btn-warning mb-3">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <div class="card">
                    <div class="card-body row">
                        <div class="col-md-4 text-center mb-3">
                            @if ($user->image)
                                <img src="{{ asset('storage/' . $user->image) }}" alt="Foto User" class="img-fluid rounded"
                                    style="max-width: 300px;">
                            @else
                                <span class="badge badge-danger">Tidak Ada Foto</span>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $user->name }}</td>
                                </tr>

                                <tr>
                                    <th>User Name</th>
                                    <td>{{ $user->username }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td>{{ $user->nik }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>{{ $user->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $user->address }}</td>
                                </tr>
                                <tr>
                                    <th>RT / RW</th>
                                    <td>{{ $user->rt }} / {{ $user->rw }}</td>
                                </tr>

                                <tr>
                                    <th>Kecamatan</th>
                                    <td>{{ $user->subdistrict->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Desa</th>
                                    <td>{{ $user->village->name ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>User Roles</th>
                                    <td>{{ $user->roles }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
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

            const villageSelect = $('#village');
            const selectedVillageId = villageSelect.data('selected-village');

            $('#subdistrict').on('change', function() {
                const subdistrictId = $(this).val();
                villageSelect.empty().append('<option value="">Select Village</option>');

                if (subdistrictId) {
                    $.ajax({
                        url: '{{ route('subdistrict.villages', ['subdistrict' => '__subdistrict_id__']) }}'
                            .replace('__subdistrict_id__', subdistrictId),
                        method: 'GET',
                        success: function(data) {
                            $.each(data.villages, function(index, village) {
                                const isSelected = village.id == selectedVillageId ?
                                    'selected' : '';
                                villageSelect.append('<option value="' + village.id +
                                    '" ' + isSelected + '>' + village.name +
                                    '</option>');
                            });
                        }
                    });
                }
            });

            // Trigger untuk memuat village di form edit
            $('#subdistrict').trigger('change');
        });
    </script>
@endpush
