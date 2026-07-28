@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            🌍 Countries
        </h2>

        <small class="text-muted">
            Manage all registered countries and favorite monitoring.
        </small>
    </div>

    <a href="/countries/sync" class="btn btn-success shadow">
        <i class="bi bi-arrow-repeat"></i>
        Import Countries
    </a>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                <tr>

                    <th>Code</th>
                    <th>Country</th>
                    <th>Capital</th>
                    <th>Region</th>
                    <th>Currency</th>
                    <th class="text-end">Population</th>
                    <th width="140" class="text-center">Favorite</th>
                    <th width="120" class="text-center">Action</th>

                </tr>

                </thead>

                <tbody>

                @forelse($countries as $country)

                    <tr>

                        <td>

                            <span class="badge bg-primary">

                                {{ $country->country_code }}

                            </span>

                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $country->country_name }}

                            </div>

                        </td>

                        <td>

                            {{ $country->capital ?: '-' }}

                        </td>

                        <td>

                            <span class="badge bg-info text-dark">

                                {{ $country->region }}

                            </span>

                        </td>

                        <td>

                            <span class="badge bg-secondary">

                                {{ $country->currency_code }}

                            </span>

                        </td>

                        <td class="text-end">

                            {{ number_format($country->population) }}

                        </td>

                        <td>

                            @php
                                $isFavorite = $country->favorites()->exists();
                            @endphp

                            @if($isFavorite)

                                <button
                                    class="btn btn-success btn-sm w-100"
                                    disabled>

                                    <i class="bi bi-check-circle-fill"></i>

                                    Favorited

                                </button>

                            @else

                                <form action="{{ route('favorites.store',$country->id) }}"
                                      method="POST">

                                    @csrf

                                    <button
                                        class="btn btn-warning btn-sm w-100">

                                        <i class="bi bi-star-fill"></i>

                                        Favorite

                                    </button>

                                </form>

                            @endif

                        <td class="text-center">
                            <a href="{{ route('countries.show', $country->id) }}"
                            class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i>
                                Detail
                            </a>
                        </td>

                        </td>

                    </tr>

               @empty

                <tr>

                    <td colspan="8" class="text-center py-5">

                        <i class="bi bi-globe fs-1 text-secondary"></i>

                        <h5 class="mt-3">No Country Data</h5>

                        <p class="text-muted">
                            Click Import Countries to retrieve data.
                        </p>

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="d-flex justify-content-center mt-4">

    {{ $countries->links() }}

</div>

@endsection