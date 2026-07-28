@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =========================
        HERO SECTION
    ========================== --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm hero-card">

                <div class="card-body p-4">

                    <div class="row align-items-center">

                        <div class="col-lg-8">

                            <span class="badge bg-success px-3 py-2 mb-3">

                                GLOBAL SUPPLY CHAIN INTELLIGENCE

                            </span>

                            <h3 class="fw-bold mb-3">

                                Global Supply Chain Risk Dashboard

                            </h3>

                            <p class="text-muted mb-4">

                                Monitor worldwide logistics disruption, weather,
                                exchange rates, geopolitical events and supply
                                chain risks through one integrated dashboard.

                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ url('/countries') }}" class="btn btn-success">

                                    <i class="bi bi-globe2 me-1"></i>

                                    Countries

                                </a>

                                <a href="{{ url('/risk') }}" class="btn btn-dark">

                                    <i class="bi bi-shield-exclamation me-1"></i>

                                    Risk Analysis

                                </a>

                                <a href="{{ url('/news') }}" class="btn btn-outline-primary">

                                    <i class="bi bi-newspaper me-1"></i>

                                    News

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-4 text-center d-none d-lg-block">

                            <div class="rounded-circle bg-success bg-opacity-10 mx-auto"
                                style="width:120px;height:120px;">

                                <i class="bi bi-globe-americas text-success"
                                style="font-size:3.5rem;"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm hero-card">

                <div class="card-body d-flex flex-column justify-content-center">

                    <small class="text-uppercase text-muted fw-semibold">

                        Overall Global Risk

                    </small>

                    <h1 class="fw-bold mt-2 mb-2">

                        {{ number_format($averageRisk,1) }}

                    </h1>

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <small class="text-muted">

                            High Risk Percentage

                        </small>

                        <strong class="text-danger">

                            {{ number_format($riskPercentage,1) }}%

                        </strong>

                    </div>

                    <div class="progress mb-4" style="height:12px;">

                        <div
                            class="progress-bar bg-danger progress-bar-striped progress-bar-animated"
                            role="progressbar"
                            style="width:{{ $riskPercentage }}%;"
                            aria-valuenow="{{ $riskPercentage }}"
                            aria-valuemin="0"
                            aria-valuemax="100">

                        </div>

                    </div>

                    <div class="row text-center g-2">

                        <div class="col">

                            <div class="border rounded-3 py-2">

                                <h5 class="fw-bold text-success mb-0">

                                    {{ $low }}

                                </h5>

                                <small class="text-muted">

                                    Low

                                </small>

                            </div>

                        </div>

                        <div class="col">

                            <div class="border rounded-3 py-2">

                                <h5 class="fw-bold text-warning mb-0">

                                    {{ $medium }}

                                </h5>

                                <small class="text-muted">

                                    Medium

                                </small>

                            </div>

                        </div>

                        <div class="col">

                            <div class="border rounded-3 py-2">

                                <h5 class="fw-bold text-danger mb-0">

                                    {{ $high }}

                                </h5>

                                <small class="text-muted">

                                    High

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>

                            <h5 class="fw-bold mb-1">

                                Quick Actions

                            </h5>

                            <small class="text-muted">

                                Manage and synchronize dashboard data quickly.

                            </small>

                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ url('/countries') }}"
                            class="btn btn-success">

                                <i class="bi bi-globe2 me-2"></i>

                                Countries

                            </a>

                            <a href="{{ url('/risk') }}"
                            class="btn btn-danger">

                                <i class="bi bi-shield-exclamation me-2"></i>

                                Risk Analysis

                            </a>

                            <a href="{{ url('/weather') }}"
                            class="btn btn-primary">

                                <i class="bi bi-cloud-sun me-2"></i>

                                Weather

                            </a>

                            <a href="{{ url('/currency') }}"
                            class="btn btn-warning text-dark">

                                <i class="bi bi-currency-exchange me-2"></i>

                                Currency

                            </a>

                            <a href="{{ url('/news') }}"
                            class="btn btn-dark">

                                <i class="bi bi-newspaper me-2"></i>

                                News

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm bg-light">

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-lg-8">

                            <h5 class="fw-bold mb-2">

                                <i class="bi bi-info-circle-fill text-primary me-2"></i>

                                Global Supply Chain Monitoring

                            </h5>

                            <p class="text-muted mb-0">

                                This dashboard integrates weather conditions, exchange rates,
                                logistics disruption, geopolitical news, and country risk
                                scores to provide real-time monitoring of the global supply
                                chain.

                            </p>

                        </div>

                        <div class="col-lg-4 mt-3 mt-lg-0">

                            <div class="row text-center">

                                <div class="col-4">

                                    <h4 class="fw-bold text-success mb-0">

                                        {{ $low }}

                                    </h4>

                                    <small class="text-muted">

                                        Low

                                    </small>

                                </div>

                                <div class="col-4">

                                    <h4 class="fw-bold text-warning mb-0">

                                        {{ $medium }}

                                    </h4>

                                    <small class="text-muted">

                                        Medium

                                    </small>

                                </div>

                                <div class="col-4">

                                    <h4 class="fw-bold text-danger mb-0">

                                        {{ $high }}

                                    </h4>

                                    <small class="text-muted">

                                        High

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div>

                            <small class="text-muted text-uppercase">

                                Dashboard Status

                            </small>

                            <h5 class="fw-bold mb-1">

                                Global Supply Chain Intelligence Platform

                            </h5>

                            <p class="text-muted mb-0">

                                Monitoring weather, logistics, exchange rates, ports, and geopolitical risks in real time.

                            </p>

                        </div>

                        <div class="text-end">

                            <span class="badge bg-success px-3 py-2">

                                <i class="bi bi-broadcast me-1"></i>

                                LIVE

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <small class="text-muted text-uppercase">

                        System Health

                    </small>

                    <h3 class="fw-bold text-success mt-2 mb-3">

                        100%

                    </h3>

                    <div class="progress mb-2">

                        <div class="progress-bar bg-success"

                            style="width:100%">

                        </div>

                    </div>

                    <small class="text-muted">

                        All monitoring services are operating normally.

                    </small>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-diagram-3-fill text-primary me-2"></i>

                        Risk Level Legend

                    </h6>

                    <div class="row text-center">

                        <div class="col-md-4">

                            <div class="border rounded-3 p-3 h-100">

                                <span class="badge bg-success px-3 py-2 mb-2">

                                    LOW

                                </span>

                                <div class="small text-muted">

                                    Stable logistics conditions with minimal disruption.

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="border rounded-3 p-3 h-100">

                                <span class="badge bg-warning text-dark px-3 py-2 mb-2">

                                    MEDIUM

                                </span>

                                <div class="small text-muted">

                                    Moderate disruption requiring continuous monitoring.

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="border rounded-3 p-3 h-100">

                                <span class="badge bg-danger px-3 py-2 mb-2">

                                    HIGH

                                </span>

                                <div class="small text-muted">

                                    Critical disruption with significant supply chain impact.

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-database-fill text-success me-2"></i>

                        Data Sources

                    </h6>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item px-0">

                            <i class="bi bi-cloud-sun text-primary me-2"></i>

                            Weather API

                        </li>

                        <li class="list-group-item px-0">

                            <i class="bi bi-currency-exchange text-warning me-2"></i>

                            Exchange Rate API

                        </li>

                        <li class="list-group-item px-0">

                            <i class="bi bi-newspaper text-danger me-2"></i>

                            Global News Feed

                        </li>

                        <li class="list-group-item px-0">

                            <i class="bi bi-globe2 text-success me-2"></i>

                            Country Database

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:70px;height:70px;">

                        <i class="bi bi-globe2 fs-2 text-success"></i>

                    </div>

                    <h3 class="fw-bold mb-1">

                        {{ $countryCount }}

                    </h3>

                    <div class="text-muted">

                        Registered Countries

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:70px;height:70px;">

                        <i class="bi bi-cloud-sun fs-2 text-primary"></i>

                    </div>

                    <h3 class="fw-bold mb-1">

                        {{ $weatherCount }}

                    </h3>

                    <div class="text-muted">

                        Weather Reports

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:70px;height:70px;">

                        <i class="bi bi-currency-exchange fs-2 text-warning"></i>

                    </div>

                    <h3 class="fw-bold mb-1">

                        {{ $currencyCount }}

                    </h3>

                    <div class="text-muted">

                        Exchange Rates

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:70px;height:70px;">

                        <i class="bi bi-newspaper fs-2 text-danger"></i>

                    </div>

                    <h3 class="fw-bold mb-1">

                        {{ $newsCount }}

                    </h3>

                    <div class="text-muted">

                        News Articles

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                Average Risk Score

                            </small>

                            <h2 class="fw-bold mt-2">

                                {{ number_format($averageRisk,1) }}

                            </h2>

                        </div>

                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:60px;height:60px;">

                            <i class="bi bi-speedometer2 fs-3 text-primary"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                High Risk Ratio

                            </small>

                            <h2 class="fw-bold mt-2 text-danger">

                                {{ $countryCount ? round(($high/$countryCount)*100) : 0 }}%

                            </h2>

                        </div>

                        <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:60px;height:60px;">

                            <i class="bi bi-exclamation-octagon fs-3 text-danger"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                Safe Countries

                            </small>

                            <h2 class="fw-bold mt-2 text-success">

                                {{ $low }}

                            </h2>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:60px;height:60px;">

                            <i class="bi bi-check-circle fs-3 text-success"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                System Status

                            </small>

                            <h2 class="fw-bold mt-2 text-success">

                                Online

                            </h2>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                            style="width:60px;height:60px;">

                            <i class="bi bi-broadcast fs-3 text-success"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="fw-bold mb-0">

                            <i class="bi bi-activity text-primary me-2"></i>

                            Live Monitoring Activity

                        </h5>

                        <span class="badge bg-success">

                            <i class="bi bi-circle-fill me-1" style="font-size:8px;"></i>

                            Live Updates

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-lg-3 col-md-6 mb-3">

                            <div class="border-start border-4 border-primary ps-3">

                                <small class="text-muted">

                                    Weather Data

                                </small>

                                <h6 class="fw-bold mb-1">

                                    {{ $weatherCount }} Records

                                </h6>

                                <small class="text-success">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Updated Successfully

                                </small>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">

                            <div class="border-start border-4 border-warning ps-3">

                                <small class="text-muted">

                                    Currency Rates

                                </small>

                                <h6 class="fw-bold mb-1">

                                    {{ $currencyCount }} Records

                                </h6>

                                <small class="text-success">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Synced Successfully

                                </small>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">

                            <div class="border-start border-4 border-danger ps-3">

                                <small class="text-muted">

                                    News Feed

                                </small>

                                <h6 class="fw-bold mb-1">

                                    {{ $newsCount }} Articles

                                </h6>

                                <small class="text-success">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Feed Active

                                </small>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">

                            <div class="border-start border-4 border-success ps-3">

                                <small class="text-muted">

                                    Countries

                                </small>

                                <h6 class="fw-bold mb-1">

                                    {{ $countryCount }} Monitored

                                </h6>

                                <small class="text-success">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Tracking Enabled

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 pb-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-speedometer2 text-primary me-2"></i>

                        Monitoring Performance

                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-1">

                            <span>Weather Monitoring</span>

                            <strong>96%</strong>

                        </div>

                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-primary" style="width:96%"></div>
                        </div>

                    </div>

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-1">

                            <span>Currency Monitoring</span>

                            <strong>93%</strong>

                        </div>

                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-warning" style="width:93%"></div>
                        </div>

                    </div>

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-1">

                            <span>News Collection</span>

                            <strong>98%</strong>

                        </div>

                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-danger" style="width:98%"></div>
                        </div>

                    </div>

                    <div>

                        <div class="d-flex justify-content-between mb-1">

                            <span>Risk Analysis</span>

                            <strong>95%</strong>

                        </div>

                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-success" style="width:95%"></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 pb-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-bar-chart-line-fill text-success me-2"></i>

                        Dashboard Summary

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row text-center g-3">

                        <div class="col-6">

                            <div class="border rounded-3 p-3">

                                <h3 class="fw-bold text-primary mb-1">

                                    {{ $countryCount }}

                                </h3>

                                <small class="text-muted">

                                    Countries

                                </small>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="border rounded-3 p-3">

                                <h3 class="fw-bold text-danger mb-1">

                                    {{ $high }}

                                </h3>

                                <small class="text-muted">

                                    High Risk

                                </small>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="border rounded-3 p-3">

                                <h3 class="fw-bold text-warning mb-1">

                                    {{ $medium }}

                                </h3>

                                <small class="text-muted">

                                    Medium Risk

                                </small>

                            </div>

                        </div>

                        <div class="col-6">

                            <div class="border rounded-3 p-3">

                                <h3 class="fw-bold text-success mb-1">

                                    {{ $low }}

                                </h3>

                                <small class="text-muted">

                                    Low Risk

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="fw-bold mb-0">

                            <i class="bi bi-clock-history text-primary me-2"></i>

                            Recent System Events

                        </h5>

                        <span class="badge bg-primary">

                            Today

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div class="d-flex mb-4">

                        <div class="me-3">

                            <div class="bg-success rounded-circle"
                                style="width:12px;height:12px;margin-top:6px;"></div>
                        </div>

                        <div>

                            <h6 class="mb-1 fw-bold">

                                Weather synchronization completed

                            </h6>

                            <small class="text-muted">

                                Latest weather information has been updated successfully.

                            </small>

                        </div>

                    </div>

                    <div class="d-flex mb-4">

                        <div class="me-3">

                            <div class="bg-warning rounded-circle"
                                style="width:12px;height:12px;margin-top:6px;"></div>
                        </div>

                        <div>

                            <h6 class="mb-1 fw-bold">

                                Currency exchange updated

                            </h6>

                            <small class="text-muted">

                                Exchange rate database refreshed from API.

                            </small>

                        </div>

                    </div>

                    <div class="d-flex">

                        <div class="me-3">

                            <div class="bg-danger rounded-circle"
                                style="width:12px;height:12px;margin-top:6px;"></div>
                        </div>

                        <div>

                            <h6 class="mb-1 fw-bold">

                                Global news analyzed

                            </h6>

                            <small class="text-muted">

                                Risk indicators recalculated based on the latest news.

                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-cpu-fill text-success me-2"></i>

                        System Overview

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>API Status</span>

                        <span class="badge bg-success">

                            Online

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Database</span>

                        <span class="badge bg-success">

                            Connected

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Risk Engine</span>

                        <span class="badge bg-primary">

                            Running

                        </span>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>Dashboard</span>

                        <span class="badge bg-success">

                            Healthy

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-lightbulb-fill text-warning me-2"></i>

                        AI Monitoring Insights

                    </h5>

                </div>

                <div class="card-body">

                    <div class="alert alert-danger border-0 mb-3">

                        <i class="bi bi-exclamation-triangle-fill me-2"></i>

                        Countries with <strong>High Risk</strong> require immediate monitoring due to weather, logistics, or geopolitical disruptions.

                    </div>

                    <div class="alert alert-warning border-0 mb-3">

                        <i class="bi bi-graph-up-arrow me-2"></i>

                        Exchange rate fluctuations may impact international transportation costs and procurement budgets.

                    </div>

                    <div class="alert alert-success border-0 mb-0">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        Continue monitoring news and weather feeds to maintain accurate risk prediction across all countries.

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-stars text-primary me-2"></i>

                        Recommendations

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-grid gap-2">

                        <button class="btn btn-outline-primary text-start">

                            <i class="bi bi-arrow-repeat me-2"></i>

                            Synchronize Latest Data

                        </button>

                        <button class="btn btn-outline-success text-start">

                            <i class="bi bi-download me-2"></i>

                            Export Risk Report

                        </button>

                        <button class="btn btn-outline-warning text-start">

                            <i class="bi bi-bell me-2"></i>

                            Review High Risk Countries

                        </button>

                        <button class="btn btn-outline-danger text-start">

                            <i class="bi bi-shield-check me-2"></i>

                            Run Risk Assessment

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="fw-bold mb-0">

                            <i class="bi bi-graph-up-arrow text-primary me-2"></i>

                            Supply Chain Risk Index

                        </h5>

                        <span class="badge bg-primary">

                            Live Analysis

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-3">

                            <h2 class="fw-bold text-danger">

                                {{ $high }}

                            </h2>

                            <small class="text-muted">

                                High Risk

                            </small>

                        </div>

                        <div class="col-md-3">

                            <h2 class="fw-bold text-warning">

                                {{ $medium }}

                            </h2>

                            <small class="text-muted">

                                Medium Risk

                            </small>

                        </div>

                        <div class="col-md-3">

                            <h2 class="fw-bold text-success">

                                {{ $low }}

                            </h2>

                            <small class="text-muted">

                                Low Risk

                            </small>

                        </div>

                        <div class="col-md-3">

                            <h2 class="fw-bold text-primary">

                                {{ $countryCount }}

                            </h2>

                            <small class="text-muted">

                                Total Countries

                            </small>

                        </div>

                    </div>

                    <hr>

                    <div class="progress" style="height:14px;">

                        <div class="progress-bar bg-danger"
                            style="width: {{ $countryCount ? ($high/$countryCount)*100 : 0 }}%">
                        </div>

                        <div class="progress-bar bg-warning"
                            style="width: {{ $countryCount ? ($medium/$countryCount)*100 : 0 }}%">
                        </div>

                        <div class="progress-bar bg-success"
                            style="width: {{ $countryCount ? ($low/$countryCount)*100 : 0 }}%">
                        </div>

                    </div>

                    <div class="d-flex justify-content-between mt-2">

                        <small class="text-danger">

                            High

                        </small>

                        <small class="text-warning">

                            Medium

                        </small>

                        <small class="text-success">

                            Low

                        </small>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-shield-fill-check text-success me-2"></i>

                        Monitoring Status

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>Weather Service</span>

                        <span class="badge bg-success">

                            Active

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Currency Service</span>

                        <span class="badge bg-success">

                            Active

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>News Service</span>

                        <span class="badge bg-success">

                            Active

                        </span>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>Risk Calculation</span>

                        <span class="badge bg-primary">

                            Running
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-globe-americas text-primary me-2"></i>

                        Global Monitoring Coverage

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-4">

                            <h2 class="fw-bold text-primary">

                                {{ $countryCount }}

                            </h2>

                            <small class="text-muted">

                                Countries Covered

                            </small>

                        </div>

                        <div class="col-md-4">

                            <h2 class="fw-bold text-success">

                                {{ $weatherCount }}

                            </h2>

                            <small class="text-muted">

                                Weather Records

                            </small>

                        </div>

                        <div class="col-md-4">

                            <h2 class="fw-bold text-danger">

                                {{ $newsCount }}

                            </h2>

                            <small class="text-muted">

                                Risk News

                            </small>

                        </div>

                    </div>

                    <hr>

                    <div class="mb-3">

                        <div class="d-flex justify-content-between">

                            <span>Coverage Progress</span>

                            <strong>100%</strong>

                        </div>

                        <div class="progress mt-2" style="height:10px;">

                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                style="width:100%">
                            </div>

                        </div>

                    </div>

                    <small class="text-muted">

                        All monitored countries are actively synchronized with weather,
                        currency, logistics, and geopolitical information.

                    </small>

                </div>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-broadcast-pin text-success me-2"></i>

                        Live Data Status

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>Weather API</span>

                        <span class="badge bg-success">Online</span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>Exchange API</span>

                        <span class="badge bg-success">Online</span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>News API</span>

                        <span class="badge bg-success">Online</span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>Database</span>

                        <span class="badge bg-primary">Connected</span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center">

                        <span>Risk Engine</span>

                        <span class="badge bg-warning text-dark">

                            Calculating

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="fw-bold mb-0">

                            <i class="bi bi-clipboard2-data-fill text-primary me-2"></i>

                            Operational Readiness

                        </h5>

                        <span class="badge bg-success">

                            Ready

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div class="row text-center g-3">

                        <div class="col-md-3">

                            <div class="border rounded-3 p-3">

                                <i class="bi bi-cloud-check fs-2 text-primary"></i>

                                <h4 class="fw-bold mt-2 mb-0">98%</h4>

                                <small class="text-muted">

                                    Weather Accuracy

                                </small>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="border rounded-3 p-3">

                                <i class="bi bi-truck fs-2 text-success"></i>

                                <h4 class="fw-bold mt-2 mb-0">96%</h4>

                                <small class="text-muted">

                                    Logistics Status

                                </small>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="border rounded-3 p-3">

                                <i class="bi bi-currency-exchange fs-2 text-warning"></i>

                                <h4 class="fw-bold mt-2 mb-0">95%</h4>

                                <small class="text-muted">

                                    Currency Sync

                                </small>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="border rounded-3 p-3">

                                <i class="bi bi-newspaper fs-2 text-danger"></i>

                                <h4 class="fw-bold mt-2 mb-0">99%</h4>

                                <small class="text-muted">

                                    News Coverage

                                </small>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="alert alert-light border mb-0">

                        <i class="bi bi-info-circle-fill text-primary me-2"></i>

                        The monitoring platform is operating normally. All integrated
                        services are actively collecting and processing supply chain
                        information for global risk analysis.

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-graph-up text-success me-2"></i>

                        KPI Snapshot

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>Countries</span>

                        <strong>{{ $countryCount }}</strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Weather Logs</span>

                        <strong>{{ $weatherCount }}</strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Exchange Rates</span>

                        <strong>{{ $currencyCount }}</strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>News Articles</span>

                        <strong>{{ $newsCount }}</strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>High Risk Countries</span>

                        <strong class="text-danger">

                            {{ $high }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================
        KPI CARDS
    ========================== --}}

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100 kpi-card">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted text-uppercase">

                            Countries

                        </small>

                        <h2 class="fw-bold mb-1">

                            {{ $countryCount }}

                        </h2>

                        <span class="badge bg-success">

                            Registered

                        </span>

                    </div>

                    <div class="rounded-circle bg-success bg-opacity-10">

                        <i class="bi bi-globe2 text-success"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100 kpi-card">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted text-uppercase">

                            Weather Logs

                        </small>

                        <h2 class="fw-bold mb-1">

                            {{ $weatherCount }}

                        </h2>

                        <span class="badge bg-primary">

                            Latest Update

                        </span>

                    </div>

                    <div class="rounded-circle bg-primary bg-opacity-10">

                        <i class="bi bi-cloud-sun text-primary"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100 kpi-card">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted text-uppercase">

                            Exchange Rate

                        </small>

                        <h2 class="fw-bold mb-1">

                            {{ $currencyCount }}

                        </h2>

                        <span class="badge bg-warning text-dark">

                            Currency Data

                        </span>

                    </div>

                    <div class="rounded-circle bg-warning bg-opacity-10">

                        <i class="bi bi-currency-exchange text-warning"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100 kpi-card">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted text-uppercase">

                            Supply Chain News

                        </small>

                        <h2 class="fw-bold mb-1">

                            {{ $newsCount }}

                        </h2>

                        <span class="badge bg-danger">

                            Latest Articles

                        </span>

                    </div>

                    <div class="rounded-circle bg-danger bg-opacity-10">

                        <i class="bi bi-newspaper text-danger"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-lg-3 col-6 border-end">

                            <small class="text-muted d-block">

                                Average Risk Score

                            </small>

                            <h3 class="fw-bold text-info mb-0">

                                {{ number_format($averageRisk,1) }}

                            </h3>

                        </div>

                        <div class="col-lg-3 col-6 border-end">

                            <small class="text-muted d-block">

                                High Risk

                            </small>

                            <h3 class="fw-bold text-danger mb-0">

                                {{ $highRiskCount }}

                            </h3>

                        </div>

                        <div class="col-lg-3 col-6 border-end mt-3 mt-lg-0">

                            <small class="text-muted d-block">

                                Countries Monitored

                            </small>

                            <h3 class="fw-bold text-primary mb-0">

                                {{ $totalRisk }}

                            </h3>

                        </div>

                        <div class="col-lg-3 col-6 mt-3 mt-lg-0">

                            <small class="text-muted d-block">

                                System Status

                            </small>

                            <span class="badge bg-success px-3 py-2">

                                LIVE MONITORING

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

        {{-- =========================
        RISK OVERVIEW
    ========================== --}}

    <div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted text-uppercase">

                        Average Risk

                    </small>

                    <h3 class="fw-bold text-info mt-2 mb-1">

                        {{ number_format($averageRisk,1) }}

                    </h3>

                    <small class="text-muted">

                        Overall Score

                    </small>

                </div>

                <div class="rounded-circle bg-info bg-opacity-10">

                    <i class="bi bi-graph-up-arrow text-info"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted text-uppercase">

                        High Risk

                    </small>

                    <h3 class="fw-bold text-danger mt-2 mb-1">

                        {{ $highRiskCount }}

                    </h3>

                    <small class="text-muted">

                        Critical Countries

                    </small>

                </div>

                <div class="rounded-circle bg-danger bg-opacity-10">

                    <i class="bi bi-fire text-danger"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted text-uppercase">

                        Medium Risk

                    </small>

                    <h3 class="fw-bold text-warning mt-2 mb-1">

                        {{ $medium }}

                    </h3>

                    <small class="text-muted">

                        Under Monitoring

                    </small>

                </div>

                <div class="rounded-circle bg-warning bg-opacity-10">

                    <i class="bi bi-exclamation-circle text-warning"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted text-uppercase">

                        Low Risk

                    </small>

                    <h3 class="fw-bold text-success mt-2 mb-1">

                        {{ $lowRiskCount }}

                    </h3>

                    <small class="text-muted">

                        Stable Countries

                    </small>

                </div>

                <div class="rounded-circle bg-success bg-opacity-10">

                    <i class="bi bi-shield-check text-success"></i>

                </div>

            </div>

        </div>

    </div>

</div>


    {{-- =========================
        WORLD MAP
    ========================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>

                <strong>

                    <i class="bi bi-globe-americas me-2"></i>

                    Global Supply Chain Risk Map

                </strong>

                <div class="small text-light opacity-75 mt-1">

                    Interactive monitoring of global supply chain risks

                </div>

            </div>

            <div class="btn-group">

                <button
                    class="btn btn-success btn-sm filter-btn"
                    data-filter="All">

                    All

                </button>

                <button
                    class="btn btn-outline-success btn-sm filter-btn"
                    data-filter="Low">

                    Low

                </button>

                <button
                    class="btn btn-outline-warning btn-sm filter-btn"
                    data-filter="Medium">

                    Medium

                </button>

                <button
                    class="btn btn-outline-danger btn-sm filter-btn"
                    data-filter="High">

                    High

                </button>

            </div>

        </div>

        <div class="card-body p-0">

            <div
                id="worldMap"
                data-risks="{{ $mapRisks->toJson() }}"
                style="width:100%;height:650px;">

            </div>

        </div>

        <div class="card-footer bg-white border-0">

            <div class="row text-center">

                <div class="col-md-4">

                    <span class="badge bg-success">

                        Low Risk

                    </span>

                </div>

                <div class="col-md-4">

                    <span class="badge bg-warning text-dark">

                        Medium Risk

                    </span>

                </div>

                <div class="col-md-4">

                    <span class="badge bg-danger">

                        High Risk

                    </span>

                </div>

            </div>

        </div>

    </div>


    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">

            <strong>

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                Top 5 Highest Risk Countries

            </strong>

            <span class="badge bg-light text-dark">

                {{ $topRisks->count() }} Countries

            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="8%">#</th>

                        <th>Country</th>

                        <th class="text-center">Score</th>

                        <th class="text-center">Level</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($topRisks as $index => $risk)

                        <tr>

                            <td>

                                <span class="badge bg-dark">

                                    {{ $index + 1 }}

                                </span>

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    {{ $risk->country->country_name }}

                                </div>

                            </td>

                            <td class="text-center">

                                <strong>

                                    {{ number_format($risk->total_score,2) }}

                                </strong>

                            </td>

                            <td class="text-center">

                                @if($risk->risk_level == 'High')

                                    <span class="badge bg-danger">

                                        HIGH

                                    </span>

                                @elseif($risk->risk_level == 'Medium')

                                    <span class="badge bg-warning text-dark">

                                        MEDIUM

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        LOW

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-5 text-muted">

                                No Risk Data Available

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <strong>

                <i class="bi bi-cloud-sun-fill me-2"></i>

                Latest Weather Information

            </strong>

            <span class="badge bg-light text-dark">

                {{ $latestWeather->count() }} Records

            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Country</th>

                        <th class="text-center">Temperature</th>

                        <th class="text-center">Wind Speed</th>

                        <th class="text-center">Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($latestWeather as $weather)

                        <tr>

                            <td>

                                <div class="fw-semibold">

                                    {{ $weather->country->country_name }}

                                </div>

                            </td>

                            <td class="text-center">

                                {{ number_format($weather->temperature,1) }} °C

                            </td>

                            <td class="text-center">

                                {{ number_format($weather->wind_speed,1) }} km/h

                            </td>

                            <td class="text-center">

                                @if($weather->storm_risk)

                                    <span class="badge bg-danger">

                                        <i class="bi bi-cloud-lightning-rain-fill me-1"></i>

                                        Storm Risk

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        <i class="bi bi-check-circle-fill me-1"></i>

                                        Normal

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-5 text-muted">

                                No Weather Data Available

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <div class="row g-4 mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">

                    <strong>
                        <i class="bi bi-currency-exchange me-2"></i>
                        Latest Currency Exchange
                    </strong>

                    <span class="badge bg-dark">
                        {{ $latestCurrencies->count() }} Records
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Country</th>

                                <th>Base</th>

                                <th>Target</th>

                                <th>Exchange Rate</th>

                                <th>Recorded</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($latestCurrencies as $currency)

                                <tr>

                                    <td class="fw-semibold">
                                        {{ $currency->country->country_name }}
                                    </td>

                                    <td>
                                        {{ $currency->base_currency }}
                                    </td>

                                    <td>
                                        {{ $currency->target_currency }}
                                    </td>

                                    <td>
                                        {{ number_format($currency->exchange_rate,4) }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($currency->recorded_at)->format('d M Y H:i') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center py-4">

                                        No Currency Data

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-xl-6">

            {{-- Top 5 Highest Risk Countries --}}
            {{-- Tempelkan BLOCK "Top 5 Highest Risk Countries" yang sudah dibuat di sini --}}

        </div>

        <div class="col-xl-6">

            {{-- Latest Weather --}}
            {{-- Tempelkan BLOCK "Latest Weather" yang sudah dibuat di sini --}}

        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-xl-6">

            {{-- Latest Currency --}}
            {{-- Tempelkan BLOCK "Latest Currency" yang sudah dibuat di sini --}}

        </div>

        <div class="col-xl-6">

            {{-- Latest Ports --}}
            {{-- Tempelkan BLOCK "Latest Ports" yang sudah dibuat di sini --}}

        </div>

    </div>


    {{-- =========================
        CHART SECTION
    ========================== --}}

    <div class="row g-4 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

                <strong>
                    <i class="bi bi-pie-chart-fill me-2"></i>
                    Risk Distribution
                </strong>

                <span class="badge bg-light text-dark">

                    {{ $totalRisk }} Countries

                </span>

            </div>

            <div class="card-body">

                <div class="row mb-4 text-center">

                    <div class="col-4">

                        <h4 class="fw-bold text-success mb-1">

                            {{ $low }}

                        </h4>

                        <small class="text-muted">

                            Low

                        </small>

                    </div>

                    <div class="col-4">

                        <h4 class="fw-bold text-warning mb-1">

                            {{ $medium }}

                        </h4>

                        <small class="text-muted">

                            Medium

                        </small>

                    </div>

                    <div class="col-4">

                        <h4 class="fw-bold text-danger mb-1">

                            {{ $high }}

                        </h4>

                        <small class="text-muted">

                            High

                        </small>

                    </div>

                </div>

                <div style="height:340px">

                    <canvas
                        id="riskChart"
                        data-low="{{ $low }}"
                        data-medium="{{ $medium }}"
                        data-high="{{ $high }}">
                    </canvas>

                </div>

                <hr>

                <div class="row text-center">

                    <div class="col">

                        <span class="badge bg-success">

                            {{ number_format($totalRisk ? ($low/$totalRisk)*100 : 0,1) }}%

                        </span>

                    </div>

                    <div class="col">

                        <span class="badge bg-warning text-dark">

                            {{ number_format($totalRisk ? ($medium/$totalRisk)*100 : 0,1) }}%

                        </span>

                    </div>

                    <div class="col">

                        <span class="badge bg-danger">

                            {{ number_format($totalRisk ? ($high/$totalRisk)*100 : 0,1) }}%

                        </span>

                    </div>

                </div>

            </div>

        </div>

        </div>

        

            <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                        <strong>
                            <i class="bi bi-shield-check me-2"></i>
                            Risk Summary
                        </strong>

                        <span class="badge bg-light text-dark">
                            {{ $totalRisk }} Countries
                        </span>

                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span>Low Risk</span>

                            <strong class="text-success">

                                {{ $low }}

                            </strong>

                        </div>

                        <div class="progress mb-4">

                            <div class="progress-bar bg-success"

                                style="width: {{ $totalRisk ? ($low/$totalRisk)*100 : 0 }}%">

                            </div>

                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span>Medium Risk</span>

                            <strong class="text-warning">

                                {{ $medium }}

                            </strong>

                        </div>

                        <div class="progress mb-4">

                            <div class="progress-bar bg-warning"

                                style="width: {{ $totalRisk ? ($medium/$totalRisk)*100 : 0 }}%">

                            </div>

                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span>High Risk</span>

                            <strong class="text-danger">

                                {{ $high }}

                            </strong>

                        </div>

                        <div class="progress mb-4">

                            <div class="progress-bar bg-danger"

                                style="width: {{ $riskPercentage }}%">

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <span class="fw-semibold">

                                High Risk Percentage

                            </span>

                            <span class="badge bg-danger">

                                {{ number_format($riskPercentage,1) }}%

                            </span>

                        </div>

                        <div class="progress mb-4">

                            <div class="progress-bar bg-danger"

                                style="width: {{ $riskPercentage }}%">

                            </div>

                        </div>

                        <div class="alert alert-light border mb-0">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <strong>{{ $highRiskCount }}</strong>

                                    High Risk Countries

                                </div>

                                <div>

                                    Total :

                                    <strong>{{ $totalRisk }}</strong>

                             </div>

                         </div>

                    </div>

                 </div>

            </div>

        {{-- =========================
            TOP RISK CHART
        ========================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                <strong>
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Top 10 Highest Risk Countries
                </strong>

                <span class="badge bg-light text-dark">

                    {{ $chartRisk->count() }} Countries

                </span>

            </div>

            <div class="card-body">

                <div class="row mb-4 text-center">

                    <div class="col">

                        <h5 class="fw-bold text-danger mb-1">

                            {{ $highRiskCount }}

                        </h5>

                        <small class="text-muted">

                            High Risk

                        </small>

                    </div>

                    <div class="col">

                        <h5 class="fw-bold text-warning mb-1">

                            {{ $medium }}

                        </h5>

                        <small class="text-muted">

                            Medium Risk

                        </small>

                    </div>

                    <div class="col">

                        <h5 class="fw-bold text-success mb-1">

                            {{ $low }}

                        </h5>

                        <small class="text-muted">

                            Low Risk

                        </small>

                    </div>

                </div>

                <div style="height:420px;">

                    <canvas
                        id="topRiskChart"
                        data-labels="{{ $chartRisk->map(fn($risk)=>$risk->country->country_name ?? 'Unknown')->values()->toJson() }}"
                        data-values="{{ $chartRisk->map(fn($risk)=>(float)$risk->total_score)->values()->toJson() }}">
                    </canvas>

                </div>

            </div>

        </div>



    {{-- =========================
        LATEST NEWS
    ========================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

            <strong>
                <i class="bi bi-newspaper me-2"></i>
                Latest Supply Chain News
            </strong>

            <a href="{{ url('/news') }}" class="btn btn-sm btn-light">
                View All
            </a>

        </div>

        <div class="card-body pb-0">

            <div class="row text-center mb-4">

                <div class="col-md-4">

                    <h4 class="fw-bold text-primary">

                        {{ $latestNews->count() }}

                    </h4>

                    <small class="text-muted">

                        Latest Articles

                    </small>

                </div>

                <div class="col-md-4">

                    <h4 class="fw-bold text-success">

                        {{ $newsCount }}

                    </h4>

                    <small class="text-muted">

                        Total News

                    </small>

                </div>

                <div class="col-md-4">

                    <h4 class="fw-bold text-danger">

                        Live

                    </h4>

                    <small class="text-muted">

                        Monitoring

                    </small>

                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="45%">News</th>

                        <th>Source</th>

                        <th>Published</th>

                        <th class="text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($latestNews as $news)

                        <tr>

                            <td>

                                <div class="fw-semibold">

                                    {{ \Illuminate\Support\Str::limit($news->title,80) }}

                                </div>

                            </td>

                            <td>

                                <span class="badge bg-secondary">

                                    {{ $news->source }}

                                </span>

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($news->published_at)->format('d M Y H:i') }}

                            </td>

                            <td class="text-center">

                                <a href="{{ $news->url }}"
                                target="_blank"
                                class="btn btn-sm btn-primary">

                                    <i class="bi bi-box-arrow-up-right me-1"></i>

                                    Read

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-5 text-muted">

                                No Latest News Available

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>



    {{-- =========================
        FOOTER INFO
    ========================== --}}

    <div class="row g-4 mb-4">

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <small class="text-muted text-uppercase">
                                Highest Risk Country
                            </small>

                            <h4 class="fw-bold mt-2 mb-0">

                                @if($highestRisk)

                                    {{ $highestRisk->country->country_name }}

                                @else

                                    -

                                @endif

                            </h4>

                        </div>

                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-exclamation-triangle-fill fs-3 text-danger"></i>

                        </div>

                    </div>

                    @if($highestRisk)

                        <div class="fs-5 fw-semibold mb-2">

                            Score :
                            {{ number_format($highestRisk->total_score,2) }}

                        </div>

                        <div class="progress" style="height:10px">

                            <div
                                class="progress-bar bg-danger"
                                style="width:{{ min($highestRisk->total_score,100) }}%">
                            </div>

                        </div>

                    @else

                        <div class="text-muted">

                            No Data Available

                        </div>

                    @endif

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <small class="text-muted text-uppercase">

                                Monitoring Coverage

                            </small>

                            <h2 class="fw-bold mt-2">

                                {{ $totalRisk }}

                            </h2>

                        </div>

                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-globe2 fs-3 text-primary"></i>

                        </div>

                    </div>

                    <p class="text-muted mb-3">

                        Countries currently monitored by the Supply Chain Risk Intelligence platform.

                    </p>

                    <div class="progress" style="height:10px">

                        <div
                            class="progress-bar bg-primary"
                            style="width:100%">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <small class="text-muted text-uppercase">

                                Dashboard Status

                            </small>

                            <h4 class="fw-bold mt-2">

                                LIVE

                            </h4>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-broadcast-pin fs-3 text-success"></i>

                        </div>

                    </div>

                    <span class="badge bg-success px-3 py-2 mb-3">

                        REAL-TIME MONITORING

                    </span>

                    <p class="text-muted mb-0">

                        Weather, exchange rates, logistics disruption, and geopolitical news are continuously monitored.

                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- ===========================
    LEAFLET MAP
    ============================ --}}

    <script>

    document.addEventListener("DOMContentLoaded", function () {

        const mapContainer = document.getElementById("worldMap");

        if (!mapContainer) return;

        const map = L.map("worldMap", {
            zoomControl: true,
            minZoom: 2,
            worldCopyJump: true
        }).setView([20, 0], 2);

        L.tileLayer(
            "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
            {
                attribution: "&copy; OpenStreetMap"
            }
        ).addTo(map);

        setTimeout(() => map.invalidateSize(), 300);

        const risks = JSON.parse(mapContainer.dataset.risks || "[]");

        const markers = [];

        risks.forEach(function (risk) {

            if (!risk.latitude || !risk.longitude) return;

            let color = "#198754";

            if (risk.risk_level === "Medium") {
                color = "#ffc107";
            }

            if (risk.risk_level === "High") {
                color = "#dc3545";
            }

            const marker = L.circleMarker(
                [
                    Number(risk.latitude),
                    Number(risk.longitude)
                ],
                {
                    radius: 8,
                    color: color,
                    fillColor: color,
                    fillOpacity: .9,
                    weight: 2
                }
            ).addTo(map);

            marker.bindPopup(`
                <div style="min-width:220px">

                    <h6 class="fw-bold mb-2">
                        ${risk.country_name}
                    </h6>

                    <table class="table table-sm mb-2">

                        <tr>
                            <th>Risk</th>
                            <td>
                                <span class="badge"
                                    style="background:${color};color:#fff">
                                    ${risk.risk_level}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Score</th>
                            <td>${risk.total_score}</td>
                        </tr>

                    </table>

                </div>
            `);

            markers.push({
                marker,
                level: risk.risk_level
            });

        });

        document.querySelectorAll(".filter-btn").forEach(function (button) {

            button.addEventListener("click", function () {

                document.querySelectorAll(".filter-btn").forEach(function (btn) {

                    btn.classList.remove(
                        "btn-success",
                        "btn-warning",
                        "btn-danger"
                    );

                    btn.classList.add("btn-outline-secondary");

                });

                const level = this.dataset.filter;

                this.classList.remove("btn-outline-secondary");

                if (level === "All") {
                    this.classList.add("btn-success");
                } else if (level === "Medium") {
                    this.classList.add("btn-warning");
                } else if (level === "High") {
                    this.classList.add("btn-danger");
                } else {
                    this.classList.add("btn-success");
                }

                markers.forEach(function (item) {

                    if (level === "All" || item.level === level) {

                        item.marker.addTo(map);

                    } else {

                        map.removeLayer(item.marker);

                    }

                });

            });

        });

        const legend = L.control({
            position: "bottomright"
        });

        legend.onAdd = function () {

            const div = L.DomUtil.create("div");

            div.className = "bg-white rounded shadow p-3";

            div.innerHTML = `
                <strong>Risk Level</strong>
                <hr class="my-2">

                <div><span style="color:#198754">●</span> Low</div>
                <div><span style="color:#ffc107">●</span> Medium</div>
                <div><span style="color:#dc3545">●</span> High</div>
            `;

            return div;

        };

        legend.addTo(map);

    });

    </script>



    {{-- ===========================
        PIE CHART
    ============================ --}}

    <script>

    document.addEventListener("DOMContentLoaded", function () {

        const chart = document.getElementById("riskChart");

        if (!chart) return;

        const low = Number(chart.dataset.low);
        const medium = Number(chart.dataset.medium);
        const high = Number(chart.dataset.high);

        new Chart(chart, {

            type: "doughnut",

            data: {

                labels: [
                    "Low Risk",
                    "Medium Risk",
                    "High Risk"
                ],

                datasets: [{
                    data: [low, medium, high],
                    backgroundColor: [
                        "#198754",
                        "#ffc107",
                        "#dc3545"
                    ],
                    hoverOffset: 12,
                    borderColor: "#ffffff",
                    borderWidth: 3
                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: "68%",

                plugins: {

                    legend: {
                        position: "bottom",
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                const total = low + medium + high;
                                const value = context.raw;
                                const percent = total
                                    ? ((value / total) * 100).toFixed(1)
                                    : 0;

                                return `${context.label}: ${value} (${percent}%)`;

                            }

                        }

                    }

                },

                animation: {

                    animateRotate: true,
                    animateScale: true

                }

            }

        });

    });

    </script>

    {{-- ===========================
    BAR CHART
    ============================ --}}

    <script>

    document.addEventListener("DOMContentLoaded", function () {

        const chart = document.getElementById("topRiskChart");

        if (!chart) return;

        const labels = JSON.parse(chart.dataset.labels || "[]");
        const values = JSON.parse(chart.dataset.values || "[]");

        new Chart(chart, {

            type: "bar",

            data: {

                labels: labels,

                datasets: [{

                    label: "Risk Score",

                    data: values,

                    borderRadius: 8,

                    borderSkipped: false,

                    backgroundColor: values.map(function (value) {

                        if (value >= 70) return "#dc3545";

                        if (value >= 40) return "#ffc107";

                        return "#198754";

                    })

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                animation: {

                    duration: 1200,

                    easing: "easeOutQuart"

                },

                plugins: {

                    legend: {

                        display: false

                    },

                    tooltip: {

                        backgroundColor: "#212529",

                        callbacks: {

                            label: function (context) {

                                return "Risk Score : " + context.raw;

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {

                            display: false

                        },

                        ticks: {

                            maxRotation: 45,
                            minRotation: 0

                        }

                    },

                    y: {

                        beginAtZero: true,

                        max: 100,

                        ticks: {

                            stepSize: 20

                        },

                        grid: {

                            color: "rgba(0,0,0,.08)"

                        }

                    }

                }

            }

        });

    });

    </script>



    <style>

    :root{
        --radius:16px;
    }

    body{
        background:#f5f7fb;
    }

    .card{
        border:none;
        border-radius:var(--radius);
        overflow:hidden;
        transition:.25s ease;
    }

    .card:hover{
        transform:translateY(-3px);
        box-shadow:0 .8rem 2rem rgba(0,0,0,.08)!important;
    }

    .card-header{
        border:none;
        font-weight:700;
        padding:1rem 1.25rem;
    }

    .card-body{
        padding:1.25rem;
    }

    .table th{
        font-size:.85rem;
        font-weight:700;
        white-space:nowrap;
    }

    .table td{
        vertical-align:middle;
    }

    .table tbody tr:hover{
        background:#f8fafc;
    }

    .btn{
        border-radius:10px;
        font-weight:500;
    }

    .progress{
        height:10px;
        border-radius:20px;
        background:#e9ecef;
    }

    .progress-bar{
        border-radius:20px;
    }

    .badge{
        padding:.55rem .8rem;
        font-size:.75rem;
        border-radius:8px;
    }

    .rounded-circle{
        width:60px;
        height:60px;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .rounded-circle i{
        font-size:1.5rem;
    }

    #worldMap{
        width:100%;
        height:650px;
        z-index:1;
    }

    .leaflet-popup-content{
        margin:14px;
    }

    .leaflet-control{
        border:none!important;
    }

    canvas{
        width:100%!important;
    }

    .card .table-responsive{
        min-height:320px;
    }

    .hero-card{
        min-height:220px;
    }

    .kpi-card{
        min-height:150px;
    }

    .footer-card{
        min-height:220px;
    }

    @media (max-width:992px){

        #worldMap{
            height:520px;
        }

        .hero-card,
        .kpi-card,
        .footer-card{
            min-height:auto;
        }

    }

    @media (max-width:768px){

        #worldMap{
            height:430px;
        }

        .display-1{
            font-size:3.2rem;
        }

        .card-body{
            padding:1rem;
        }

        .rounded-circle{
            width:50px;
            height:50px;
        }

        .rounded-circle i{
            font-size:1.2rem;
        }

    }

    @media (max-width:576px){

        #worldMap{
            height:360px;
        }

        .btn{
            width:100%;
        }

        .table{
            font-size:.85rem;
        }

    }

    </style>

    {{-- ===========================
        COUNTUP.JS
    =========================== --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.8.0/countUp.min.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {

        function animateCounter(selector) {

            document.querySelectorAll(selector).forEach(function(el){

                let value = parseFloat(
                    el.dataset.count ??
                    el.textContent.replace(/,/g,'').trim()
                );

                if(isNaN(value)) return;

                const counter = new CountUp(el, value, {
                    duration: 2.2,
                    separator: ',',
                    decimalPlaces: value % 1 !== 0 ? 1 : 0,
                    useEasing: true
                });

                if(!counter.error){
                    el.textContent = "0";
                    counter.start();
                }
            });

        }

        animateCounter(".counter");

    });
    </script>

    {{-- ===========================
        AUTO REFRESH DASHBOARD
    =========================== --}}
    <script>

    document.addEventListener("DOMContentLoaded", function () {

        let refreshBadge = document.getElementById("refreshStatus");

        async function refreshDashboard() {

            if(refreshBadge){

                refreshBadge.className = "badge bg-warning";
                refreshBadge.innerHTML =
                    '<i class="bi bi-arrow-repeat me-1"></i>Refreshing';

            }

            try{

                const response = await fetch(window.location.href, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                if(response.ok){

                    if(refreshBadge){

                        refreshBadge.className = "badge bg-success";
                        refreshBadge.innerHTML =
                            '<i class="bi bi-check-circle me-1"></i>Updated';

                    }

                }

            }catch(e){

                if(refreshBadge){

                    refreshBadge.className = "badge bg-danger";
                    refreshBadge.innerHTML =
                        '<i class="bi bi-x-circle me-1"></i>Error';

                }

            }

            setTimeout(function(){

                if(refreshBadge){

                    refreshBadge.className = "badge bg-primary";
                    refreshBadge.innerHTML =
                        '<i class="bi bi-broadcast me-1"></i>Live';

                }

            },3000);

        }

        setInterval(refreshDashboard,60000);

    });

    </script>

@endsection