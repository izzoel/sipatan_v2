@extends('layouts.app')

@section('title', 'Saku Books')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Saku Books</h1>
                <div class="section-header-button">
                    <a href="{{ route('saku-book.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Saku Books</a></div>
                    <div class="breadcrumb-item">All Books</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Saku Books</h2>
                <p class="section-lead">
                    You can manage all saku books, such as editing, deleting, and more.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Books</h4>
                            </div>
                            <div class="card-body">

                                <div class="float-right">
                                    <form method="GET" action="{{ route('saku-book.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search by user name" name="user_name">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    @if($sakuBooks->isEmpty())
                                        <div class="text-center">
                                            <h4>Belum ada data</h4>
                                            <img src="{{ asset('img/no-data.png') }}" alt="No Data" style="width: 200px; height: auto;">
                                        </div>
                                    @else
                                        <table class="table-striped table">
                                            <tr>
                                                <th>Name</th>
                                                <th>File</th>
                                                <th>Action</th>
                                            </tr>
                                            @foreach ($sakuBooks as $book)
                                                <tr>
                                                    <td>{{ $book->name }}</td>

                                                    <td>
                                                        @if ($book->file)
                                                            <a href="{{ asset('storage/'.$book->file) }}" target="_blank" class="btn btn-sm btn-primary">View File</a>
                                                        @else
                                                            <span class="badge badge-danger">No File</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        <div class="d-flex justify-content-left">
                                                            <a href='{{ route('saku-book.edit', $book->id) }}'
                                                                class="btn btn-sm btn-info btn-icon">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>

                                                            <form action="{{ route('saku-book.destroy', $book->id) }}" method="POST"
                                                                class="ml-2" onsubmit="return confirmDelete()">
                                                                <input type="hidden" name="_method" value="DELETE" />
                                                                <input type="hidden" name="_token"
                                                                    value="{{ csrf_token() }}" />
                                                                <button class="btn btn-sm btn-danger btn-icon confirm-delete">
                                                                    <i class="fas fa-times"></i> Delete
                                                                </button>
                                                            </form>

                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif
                                </div>

                                <div class="float-right">
                                    {{ $sakuBooks->withQueryString()->links() }}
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
    <!-- JS Libraries -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/features-posts.js') }}"></script>
    <script>
        function confirmDelete() {
            return confirm('Apakah Anda yakin ingin menghapus file ini?');
        }
    </script>
@endpush
