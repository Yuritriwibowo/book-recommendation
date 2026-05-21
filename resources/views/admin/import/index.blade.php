@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4 fw-bold">
        Import Dataset CSV
    </h2>

    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <strong>Berhasil!</strong>

            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    {{-- ERROR MESSAGE --}}

    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <strong>
                Import gagal pada beberapa data:
            </strong>

            <hr>

            <div style="max-height: 250px; overflow-y:auto;">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="row">

        <!-- IMPORT BOOKS -->

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="mb-3 fw-bold text-primary">
                        Import Books.csv
                    </h5>

                    <form action="{{ route('admin.import.books') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                            name="file"
                            class="form-control mb-3"
                            required>

                        <button class="btn btn-primary w-100">

                            Import Books

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- IMPORT RATINGS -->

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="mb-3 fw-bold text-success">
                        Import Ratings.csv
                    </h5>

                    <form action="{{ route('admin.import.ratings') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                            name="file"
                            class="form-control mb-3"
                            required>

                        <button class="btn btn-success w-100">

                            Import Ratings

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- IMPORT USERS -->

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h5 class="mb-3 fw-bold text-dark">
                        Import Users.csv
                    </h5>

                    <form action="{{ route('admin.import.users') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                            name="file"
                            class="form-control mb-3"
                            required>

                        <button class="btn btn-dark w-100">

                            Import Users

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection