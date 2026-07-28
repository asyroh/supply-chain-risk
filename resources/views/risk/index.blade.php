@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            ⚠️ Risk Analysis
        </h2>

        <small class="text-muted">
            Overall supply chain risk analysis based on weather, currency and news.
        </small>

    </div>

    <a href="/risk/sync" class="btn btn-danger shadow">

        <i class="bi bi-arrow-repeat"></i>

        Analyze Risk

    </a>

</div>

<div class="card border-0 shadow">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                <tr>
                    <th>Country</th>
                    <th class="text-center">Weather</th>
                    <th class="text-center">Inflation</th>
                    <th class="text-center">Currency</th>
                    <th class="text-center">News</th>
                    <th class="text-center">Total Score</th>
                    <th class="text-center">Risk Level</th>
                </tr>
                </thead>

                <tbody>

                @forelse($risks as $risk)

                    <tr>

                        <td>
                            <strong>{{ $risk->country->country_name }}</strong>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                {{ number_format($risk->weather_score,2) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-warning text-dark">
                                {{ number_format($risk->inflation_score,2) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-primary">
                                {{ number_format($risk->currency_score,2) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-secondary">
                                {{ number_format($risk->news_score,2) }}
                            </span>
                        </td>

                        <td class="text-center">

                            @php
                                $score = $risk->total_score;
                            @endphp

                            <div class="progress mb-1" style="height:8px;">
                                <div class="progress-bar
                                    @if($score>=70)
                                        bg-danger
                                    @elseif($score>=40)
                                        bg-warning
                                    @else
                                        bg-success
                                    @endif"
                                    style="width:{{ min($score,100) }}%">
                                </div>
                            </div>

                            <strong>{{ number_format($score,2) }}</strong>

                        </td>

                        <td class="text-center">

                            @if($risk->risk_level=='High')

                                <span class="badge bg-danger px-3 py-2">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    HIGH
                                </span>

                            @elseif($risk->risk_level=='Medium')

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

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-shield-exclamation fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No Risk Analysis Available

                            </h5>

                            <p class="text-muted mb-0">

                                Click <strong>Analyze Risk</strong> to calculate the latest global supply chain risk.

                            </p>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-2">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6>Total</h6>
                <h2>{{ $summary['total'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6 class="text-danger">High</h6>
                <h2>{{ $summary['high'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6 class="text-warning">Medium</h6>
                <h2>{{ $summary['medium'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6 class="text-success">Low</h6>
                <h2>{{ $summary['low'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <small>Average Risk Score</small>
                <h3>{{ $summary['average'] }}</h3>
            </div>
        </div>
    </div>

</div>

<div class="d-flex justify-content-center mt-4">

    {{ $risks->links() }}

</div>

@endsection