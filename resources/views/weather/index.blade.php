@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            🌦 Weather Monitoring
        </h2>
        <small class="text-muted">
            Real-time weather conditions from all monitored countries.
        </small>
    </div>

    <a href="/weather/sync" class="btn btn-success shadow">
        <i class="bi bi-arrow-repeat"></i>
        Sync Weather
    </a>

</div>

<div class="card border-0 shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Country</th>
                        <th class="text-center">Temperature</th>
                        <th class="text-center">Wind</th>
                        <th class="text-center">Rainfall</th>
                        <th class="text-center">Storm Risk</th>
                        <th>Recorded</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($weatherLogs as $log)

                    <tr>

                        <td>

                            <strong>

                                {{ $log->country->country_name }}

                            </strong>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-danger">

                                🌡 {{ $log->temperature }} °C

                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-primary">

                                💨 {{ $log->wind_speed }} km/h

                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-info text-dark">

                                🌧 {{ $log->rainfall }} mm

                            </span>

                        </td>

                        <td class="text-center">

                            @if($log->storm_risk)

                                <span class="badge bg-danger">

                                    <i class="bi bi-exclamation-triangle-fill"></i>

                                    HIGH

                                </span>

                            @else

                                <span class="badge bg-success">

                                    <i class="bi bi-check-circle-fill"></i>

                                    SAFE

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($log->recorded_at)->format('d M Y H:i') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-cloud-drizzle fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No Weather Data

                            </h5>

                            <p class="text-muted mb-0">

                                Click <strong>Sync Weather</strong> to retrieve the latest weather information.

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

    {{ $weatherLogs->links() }}

</div>

@endsection