@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                🌍 {{ $country->country_name }}
            </h2>

            <small class="text-muted">
                {{ $country->official_name }}
            </small>
        </div>

        <a href="{{ route('countries.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>

    <div class="row">

        <!-- LEFT SIDE -->

        <div class="col-lg-3">

            <div class="card shadow border-0 mb-4">

                <div class="card-body text-center">
                    
                    <img src="{{ $country->flag }}"
                        class="img-fluid rounded mb-3 border"
                        style="height:90px">

                    <h4 class="fw-bold">
                        {{ $country->country_name }}
                    </h4>

                    <hr>

                    <table class="table table-borderless mb-0">

                        <tr>
                            <th>Capital</th>
                            <td>{{ $country->capital ?: '-' }}</td>
                        </tr>

                        <tr>
                            <th>Region</th>
                            <td>{{ $country->region }}</td>
                        </tr>

                        <tr>
                            <th>Sub Region</th>
                            <td>{{ $country->subregion }}</td>
                        </tr>

                        <tr>
                            <th>Population</th>
                            <td>{{ number_format($country->population) }}</td>
                        </tr>

                        <tr>
                            <th>Currency</th>
                            <td>{{ $country->currency_name }}</td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="card shadow border-0">

                <div class="card-header fw-bold">

                    📍 Country Location

                </div>

                <div class="card-body p-0">

                    <iframe
                        width="100%"
                        height="260"
                        frameborder="0"
                        loading="lazy"
                        src="https://maps.google.com/maps?q={{ $country->latitude }},{{ $country->longitude }}&z=4&output=embed">
                    </iframe>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="col-lg-9">

            <div class="row g-3">

                <div class="col-md-3">

                    <div class="card border-success shadow h-100">

                        <div class="card-body text-center">

                            <small class="text-muted">
                                GDP
                            </small>

                            <h4 class="fw-bold mt-2">

                                {{ $country->gdp ? number_format($country->gdp,0,'.',',') : '-' }}

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card border-warning shadow h-100">

                        <div class="card-body text-center">

                            <small class="text-muted">
                                Inflation
                            </small>

                            <h4 class="fw-bold mt-2">

                                {{ $country->inflation ?? '-' }}

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card border-primary shadow h-100">

                        <div class="card-body text-center">

                            <small class="text-muted">
                                Export
                            </small>

                            <h4 class="fw-bold mt-2">

                                {{ $country->exports ? number_format($country->exports,0,'.',',') : '-' }}

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card border-danger shadow h-100">

                        <div class="card-body text-center">

                            <small class="text-muted">
                                Import
                            </small>

                            <h4 class="fw-bold mt-2">

                                {{ $country->imports ? number_format($country->imports,0,'.',',') : '-' }}

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="row mt-4">

                    <!-- WEATHER -->

                    <div class="col-lg-6">

                        <div class="card shadow border-0 h-100">

                            <div class="card-header bg-primary text-white fw-bold">

                                🌦 Current Weather

                            </div>

                            <div class="card-body">

                                @if($latestWeather)

                                    <table class="table table-borderless">

                                        <tr>
                                            <th>Temperature</th>
                                            <td>{{ $latestWeather->temperature }} °C</td>
                                        </tr>

                                        <tr>
                                            <th>Rainfall</th>
                                            <td>{{ $latestWeather->rainfall }} mm</td>
                                        </tr>

                                        <tr>
                                            <th>Wind Speed</th>
                                            <td>{{ $latestWeather->wind_speed }} km/h</td>
                                        </tr>

                                        <tr>
                                            <th>Storm Risk</th>
                                            <td>

                                                @if($latestWeather->storm_risk)

                                                    <span class="badge bg-danger">
                                                        High
                                                    </span>

                                                @else

                                                    <span class="badge bg-success">
                                                        Low
                                                    </span>

                                                @endif

                                            </td>
                                        </tr>

                                    </table>

                                @else

                                    <div class="alert alert-secondary mb-0">

                                        No Weather Data

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                    <!-- RISK -->

                    <div class="col-lg-6">

                        <div class="card shadow border-0 h-100">

                            <div class="card-header bg-danger text-white fw-bold">

                                ⚠ Risk Analysis

                            </div>

                            <div class="card-body">

                                @if($risk)

                                    <table class="table table-borderless">

                                        <tr>
                                            <th>Weather</th>
                                            <td>{{ $risk->weather_score }}</td>
                                        </tr>

                                        <tr>
                                            <th>Inflation</th>
                                            <td>{{ $risk->inflation_score }}</td>
                                        </tr>

                                        <tr>
                                            <th>Currency</th>
                                            <td>{{ $risk->currency_score }}</td>
                                        </tr>

                                        <tr>
                                            <th>News</th>
                                            <td>{{ $risk->news_score }}</td>
                                        </tr>

                                        <tr class="table-warning">

                                            <th>Total</th>

                                            <td>

                                                <strong>

                                                    {{ $risk->total_score }}

                                                </strong>

                                            </td>

                                        </tr>

                                        <tr>

                                            <th>Risk Level</th>

                                            <td>

                                                @if($risk->risk_level=='High')

                                                    <span class="badge bg-danger">
                                                        High
                                                    </span>

                                                @elseif($risk->risk_level=='Medium')

                                                    <span class="badge bg-warning text-dark">
                                                        Medium
                                                    </span>

                                                @else

                                                    <span class="badge bg-success">
                                                        Low
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    </table>

                                    <div class="mt-3">

                                        <label class="fw-bold">

                                            Overall Risk

                                        </label>

                                        @php
                                            $progressClass = $risk->total_score >= 70 ? 'bg-danger' : ($risk->total_score >= 40 ? 'bg-warning' : 'bg-success');
                                            $progressWidth = $risk->total_score . '%';
                                        @endphp

                                        <div class="progress mt-2" style="height:12px;">
                                            <div class="progress-bar {{ $progressClass }}" @php echo 'style="width: '.$progressWidth.';"'; @endphp></div>
                                        </div>

                                    </div>

                                @else

                                    <div class="alert alert-secondary mb-0">

                                        No Risk Data

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

                <!-- AI RECOMMENDATION -->

                <div class="card shadow border-0 mt-4">

                    <div class="card-header bg-warning fw-bold">

                        🤖 AI Recommendation

                    </div>

                    <div class="card-body">

                        @if($risk)

                            @if($risk->risk_level=='High')

                                <div class="alert alert-danger mb-0">

                                    Delay shipment because supply chain risk is HIGH.

                                </div>

                            @elseif($risk->risk_level=='Medium')

                                <div class="alert alert-warning mb-0">

                                    Monitor weather, currency, and news before export/import.

                                </div>

                            @else

                                <div class="alert alert-success mb-0">

                                    Supply chain is stable. Shipping is recommended.

                                </div>

                            @endif

                        @endif

                    </div>

                </div>

                <!-- CHART -->

                <div class="card shadow border-0 mt-4">

                    <div class="card-header bg-primary text-white fw-bold">

                        📊 Risk Score Chart

                    </div>

                    <div class="card-body">

                        <canvas id="riskChart" height="110"></canvas>

                    </div>

                </div>

                     <!-- CURRENCY -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-success text-white fw-bold">

                    💱 Latest Currency

                </div>

                <div class="card-body">

                    @if($latestCurrency)

                        <table class="table table-hover">

                            <tr>
                                <th width="200">Base Currency</th>
                                <td>{{ $latestCurrency->base_currency }}</td>
                            </tr>

                            <tr>
                                <th>Target Currency</th>
                                <td>{{ $latestCurrency->target_currency }}</td>
                            </tr>

                            <tr>
                                <th>Exchange Rate</th>
                                <td>{{ $latestCurrency->exchange_rate }}</td>
                            </tr>

                        </table>

                    @else

                        <div class="alert alert-secondary mb-0">

                            No Currency Data

                        </div>

                    @endif

                </div>

            </div>

            <!-- NEWS -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-dark text-white fw-bold">

                    📰 Latest News

                </div>

                <div class="card-body">

                    @forelse($latestNews as $news)

                        <div class="border-bottom pb-3 mb-3">

                            <h6 class="fw-bold">

                                {{ $news->title }}

                            </h6>

                            <small class="text-muted">

                                {{ $news->source }}

                            </small>

                            @if(!empty($news->description))

                                <p class="mt-2 mb-0">

                                    {{ $news->description }}

                                </p>

                            @endif

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <i class="bi bi-newspaper fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No News Available

                            </h5>

                            <p class="text-muted">

                                Synchronize news to display the latest articles.

                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

            <!-- PORT -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-info text-white fw-bold">

                    ⚓ Port Information

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>Port</th>

                                    <th>City</th>

                                    <th>Status</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($ports as $port)

                                    <tr>

                                        <td>{{ $port->port_name }}</td>

                                        <td>{{ $port->city }}</td>

                                        <td>

                                            <span class="badge bg-success">

                                                {{ $port->status }}

                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center py-5">

                                            <i class="bi bi-water fs-1 text-info"></i>

                                            <h5 class="mt-3">

                                                No Port Information

                                            </h5>

                                            <p class="text-muted">

                                                No registered ports for this country.

                                            </p>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if($risk)

<script>

const canvas = document.getElementById('riskChart');

if(canvas){
    const riskData = JSON.parse('@php echo json_encode([
        $risk->weather_score,
        $risk->inflation_score,
        $risk->currency_score,
        $risk->news_score
    ], JSON_HEX_APOS | JSON_HEX_QUOT); @endphp');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: ['Weather', 'Inflation', 'Currency', 'News'],
            datasets: [{
                label: 'Risk Score',
                data: riskData
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
}

</script>

            responsive:true,

            maintainAspectRatio:false,

            plugins:{

                legend:{
                    display:false
                }

            },

            scales:{

                y:{
                    beginAtZero:true,
                    max:100
                }

            }

        }

    });

}

</script>

@endif

@endsection