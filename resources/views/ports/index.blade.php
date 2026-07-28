@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                Global Ports
            </h2>

            <p class="text-muted mb-0">
                Monitor international seaports and visualize global shipping routes.
            </p>

        </div>

        <a href="{{ route('ports.sync') }}" class="btn btn-primary shadow-sm">

            <i class="bi bi-arrow-repeat me-2"></i>

            Sync Ports

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show shadow-sm">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    <div class="row g-3 mb-4">

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Total Ports
                            </small>

                            <h2 class="fw-bold mt-2">

                                {{ $totalPorts }}

                            </h2>

                        </div>

                        <div class="display-6 text-primary">

                            <i class="bi bi-water"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Active Ports
                            </small>

                            <h2 class="fw-bold mt-2 text-success">

                                {{ $activePorts }}

                            </h2>

                        </div>

                        <div class="display-6 text-success">

                            <i class="bi bi-check-circle-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Inactive Ports
                            </small>

                            <h2 class="fw-bold mt-2 text-danger">

                                {{ $inactivePorts }}

                            </h2>

                        </div>

                        <div class="display-6 text-danger">

                            <i class="bi bi-x-circle-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="input-group mb-3">

                <span class="input-group-text bg-white">

                    <i class="bi bi-search"></i>

                </span>

                <input
                    type="text"
                    id="searchPort"
                    class="form-control"
                    placeholder="Search port name...">

            </div>

            <div id="map"
                 style="height:520px;border-radius:12px;">
            </div>

        </div>

    </div>

    <div class="row g-2 mb-3">

<div class="col-md-5">

<select id="fromPort" class="form-select">

<option value="">From Port</option>

@foreach($mapPorts as $port)

<option>

{{ $port->port_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-5">

    <select id="toPort" class="form-select">

    <option value="">To Port</option>

    @foreach($mapPorts as $port)

    <option>

    {{ $port->port_name }}

    </option>

    @endforeach

    </select>

    </div>

    <div class="col-md-2">

    <button

    id="showRoute"

    class="btn btn-danger w-100">

    Show Route

    </button>

    </div>

    </div>

    <div class="card mt-3 border-0 shadow-sm">

        <div class="card-body">

            <strong>Map Legend</strong>

            <div class="mt-2">

                <span class="badge bg-success">Active</span>

                <span class="badge bg-warning text-dark">Busy</span>

                <span class="badge bg-info">Maintenance</span>

                <span class="badge bg-danger">Closed</span>

                <span class="badge bg-dark">

                    Shipping Route

                </span>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                <i class="bi bi-table me-2"></i>

                Ports List

            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                <tr>

                    <th width="70">#</th>

                    <th>Port</th>

                    <th>Country</th>

                    <th>City</th>

                    <th>Port Code</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

                </thead>

                <tbody>

                @forelse($ports as $port)

                    <tr>

                        <td>

                            {{ $ports->firstItem() + $loop->index }}

                        </td>

                        <td class="fw-semibold">

                            {{ $port->port_name }}

                        </td>

                        <td>

                            {{ $port->country->country_name }}

                        </td>

                        <td>

                            {{ $port->city ?: '-' }}

                        </td>

                        <td>

                            {{ $port->port_code ?: '-' }}

                        </td>

                        <td>

                            @php

                                $badge='secondary';

                                if($port->status=='Active') $badge='success';
                                elseif($port->status=='Busy') $badge='warning';
                                elseif($port->status=='Maintenance') $badge='info';
                                elseif($port->status=='Closed') $badge='danger';

                            @endphp

                            <td>

                            <span class="badge bg-{{ $badge }}">
                            {{ $port->status }}
                            </span>

                            </td>

                            <td>

                            <button
                            class="btn btn-sm btn-outline-primary locate-port"
                            data-lat="{{ $port->latitude }}"
                            data-lng="{{ $port->longitude }}"
                            data-name="{{ strtolower($port->port_name) }}">

                            <i class="bi bi-crosshair"></i>

                            Locate

                            </button>

                            <a

                            href="https://maps.google.com/?q={{ $port->latitude }},{{ $port->longitude }}"

                            target="_blank"

                            class="btn btn-sm btn-success">

                            <i class="bi bi-geo-alt-fill"></i>

                            </a>

                            </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5 text-muted">

                            <i class="bi bi-database-fill-x fs-1 d-block mb-3"></i>

                            No ports available.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer bg-white">

            {{ $ports->links() }}

        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const map = L.map('map').setView([20, 0], 2);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }
    ).addTo(map);

    const ports = @json($ports->items());

    const markers = {};

    let routeLine = null;

    ports.forEach(function (port) {

        if (!port.latitude || !port.longitude) return;

        let color = "#6c757d";

        switch (port.status) {
            case "Active":
                color = "#198754";
                break;

            case "Busy":
                color = "#ffc107";
                break;

            case "Maintenance":
                color = "#0dcaf0";
                break;

            case "Closed":
                color = "#dc3545";
                break;
        }

        const marker = L.circleMarker(
            [
                parseFloat(port.latitude),
                parseFloat(port.longitude)
            ],
            {
                radius: 8,
                color: color,
                fillColor: color,
                fillOpacity: 0.9,
                weight: 2
            }
        ).addTo(map);

        marker.bindPopup(`
            <div style="min-width:240px">

                <h6 class="fw-bold mb-2">
                    ⚓ ${port.port_name}
                </h6>

                <table class="table table-sm mb-2">

                    <tr>
                        <td><strong>Country</strong></td>
                        <td>${port.country.country_name}</td>
                    </tr>

                    <tr>
                        <td><strong>City</strong></td>
                        <td>${port.city ?? '-'}</td>
                    </tr>

                    <tr>
                        <td><strong>Port Code</strong></td>
                        <td>${port.port_code ?? '-'}</td>
                    </tr>

                    <tr>
                        <td><strong>Status</strong></td>
                        <td>${port.status}</td>
                    </tr>

                    <tr>
                        <td><strong>Latitude</strong></td>
                        <td>${port.latitude}</td>
                    </tr>

                    <tr>
                        <td><strong>Longitude</strong></td>
                        <td>${port.longitude}</td>
                    </tr>

                </table>

                <a
                    href="https://maps.google.com/?q=${port.latitude},${port.longitude}"
                    target="_blank"
                    class="btn btn-primary btn-sm w-100">

                    <i class="bi bi-geo-alt-fill me-1"></i>

                    Open Google Maps

                </a>

            </div>
        `);

        markers[port.port_name.toLowerCase()] = {
            marker: marker,
            data: port
        };

    });

    document.getElementById('searchPort').addEventListener('keyup', function () {

        const keyword = this.value.toLowerCase();

        if (keyword === "") return;

        Object.values(markers).forEach(function (item) {

            if (item.data.port_name.toLowerCase().includes(keyword)) {

                map.flyTo(
                    [
                        item.data.latitude,
                        item.data.longitude
                    ],
                    7,
                    {
                        duration: 1.2
                    }
                );

                item.marker.openPopup();

            }

        });

    });

    function drawRoute(fromName, toName) {

        if (routeLine) {
            map.removeLayer(routeLine);
        }

        const from = markers[fromName.toLowerCase()];
        const to = markers[toName.toLowerCase()];

        if (!from || !to) return;

        routeLine = L.polyline(
            [
                [from.data.latitude, from.data.longitude],
                [to.data.latitude, to.data.longitude]
            ],
            {
                color: "#dc3545",
                weight: 4,
                opacity: 0.85
            }
        ).addTo(map);

    }

    document.querySelectorAll('.locate-port').forEach(function(btn){

        btn.addEventListener('click',function(){

            const lat=this.dataset.lat;
            const lng=this.dataset.lng;
            const name=this.dataset.name;

            map.flyTo([lat,lng],8,{
                duration:1.3
            });

            if(markers[name]){

                markers[name].marker.openPopup();

            }

        });

    });

    markers["port of singapore"]?.marker.on("click", function () {
        drawRoute("Port of Singapore", "Tanjung Priok");
    });

    markers["port of shanghai"]?.marker.on("click", function () {
        drawRoute("Port of Shanghai", "Port of Busan");
    });

    markers["port klang"]?.marker.on("click", function () {
        drawRoute("Port Klang", "Port of Singapore");
    });

    document.getElementById('showRoute').onclick=function(){

        const from=document.getElementById('fromPort').value;

        const to=document.getElementById('toPort').value;

        if(from && to){

            drawRoute(from,to);

        }

    };

});
</script>
@endpush

@endsection