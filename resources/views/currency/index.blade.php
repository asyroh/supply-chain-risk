@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            💱 Currency Monitoring
        </h2>

        <small class="text-muted">
            Monitor exchange rates for all monitored countries.
        </small>
    </div>

    <a href="/currency/sync" class="btn btn-success shadow">
        <i class="bi bi-arrow-repeat"></i>
        Sync Currency
    </a>

</div>

<div class="card border-0 shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Country</th>
                        <th class="text-center">Base</th>
                        <th class="text-center">Target</th>
                        <th class="text-end">Exchange Rate</th>
                        <th>Recorded</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($exchangeRates as $rate)

                    <tr>

                        <td>

                            <strong>

                                {{ $rate->country->country_name }}

                            </strong>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-primary">

                                {{ $rate->base_currency }}

                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-success">

                                {{ $rate->target_currency }}

                            </span>

                        </td>

                        <td class="text-end">

                            <span class="fw-bold text-success">

                                {{ number_format($rate->exchange_rate,2) }}

                            </span>

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($rate->recorded_at)->format('d M Y H:i') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            <i class="bi bi-currency-exchange fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No Exchange Rate Data

                            </h5>

                            <p class="text-muted mb-0">

                                Click <strong>Sync Currency</strong> to retrieve the latest exchange rates.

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

    {{ $exchangeRates->links() }}

</div>

@endsection