@extends('layouts.user')

@section('content')
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-10">

                <div class="card border-0 shadow">

                    <div class="card-body p-5">

                        <h2 class="fw-bold mb-4">

                            Give Rating

                        </h2>

                        <form action="{{ route('user.rating.submit') }}" method="POST">

                            @csrf

                            @foreach ($transaction->details as $detail)
                                <div class="row align-items-center mb-5">

                                    {{-- IMAGE --}}
                                    <div class="col-md-3">

                                        <img src="{{ $detail->book->image }}" class="img-fluid rounded shadow-sm"
                                            style="
                                            height:250px;
                                            width:100%;
                                            object-fit:cover;
                                        ">

                                    </div>

                                    {{-- BOOK INFO --}}
                                    <div class="col-md-6">

                                        <h4 class="fw-bold">

                                            {{ $detail->book->title }}

                                        </h4>

                                        <p class="text-muted">

                                            {{ $detail->book->author }}

                                        </p>

                                        <div class="mb-3">

                                            <span class="badge bg-primary">

                                                Rp {{ number_format($detail->book->price, 0, ',', '.') }}

                                            </span>

                                        </div>

                                    </div>

                                    {{-- RATING --}}
                                    <div class="col-md-3">

                                        <label class="form-label fw-bold">

                                            Rating Buku

                                        </label>

                                        <select name="ratings[{{ $detail->book->id }}]" class="form-select" required>

                                            <option value="">

                                                Pilih Rating

                                            </option>

                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}">

                                                    {{ $i }}/10

                                                </option>
                                            @endfor

                                        </select>

                                    </div>

                                </div>

                                <hr>
                            @endforeach

                            <div class="mt-4 text-end">

                                <button type="submit" class="btn btn-primary px-5">

                                    Submit Rating

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
