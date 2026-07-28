@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            ⭐ Favorite Monitoring
        </h2>

        <small class="text-muted">
            Monitor countries that have been added to your favorites list.
        </small>

    </div>

</div>

<div class="card border-0 shadow">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>

                        <th width="70">No</th>
                        <th>Country</th>
                        <th class="text-center">Risk Level</th>
                        <th class="text-center">Temperature</th>
                        <th class="text-center">Currency</th>
                        <th class="text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($favorites as $favorite)

                    @php
                        $risk = optional($favorite->country->riskScore)->risk_level;
                        $weather = optional($favorite->country->weatherLogs->first());
                        $currency = optional($favorite->country->exchangeRates->first());
                    @endphp

                    <tr>

                        <td>

                            <span class="badge bg-secondary">

                                {{ $loop->iteration }}

                            </span>

                        </td>

                        <td>

                            <strong>

                                {{ $favorite->country->country_name }}

                            </strong>

                        </td>

                        <td class="text-center">

                            @if($risk == 'High')

                                <span class="badge bg-danger px-3 py-2">

                                    <i class="bi bi-exclamation-triangle-fill"></i>

                                    HIGH

                                </span>

                            @elseif($risk == 'Medium')

                                <span class="badge bg-warning text-dark px-3 py-2">

                                    <i class="bi bi-exclamation-circle-fill"></i>

                                    MEDIUM

                                </span>

                            @else

                                <span class="badge bg-success px-3 py-2">

                                    <i class="bi bi-check-circle-fill"></i>

                                    LOW

                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            @if($weather->temperature)

                                <span class="badge bg-info text-dark">

                                    🌡 {{ $weather->temperature }} °C

                                </span>

                            @else

                                <span class="badge bg-light text-dark">

                                    -

                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            @if($currency->target_currency)

                                <span class="badge bg-primary">

                                    {{ $currency->target_currency }}

                                </span>

                            @else

                                <span class="badge bg-light text-dark">

                                    -

                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <form action="{{ route('favorites.destroy',$favorite->country_id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-outline-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                    Remove

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-star fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No Favorite Countries

                            </h5>

                            <p class="text-muted mb-0">

                                Add countries from the <strong>Countries</strong> page to monitor them here.

                            </p>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection