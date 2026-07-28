@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            📰 News Monitoring
        </h2>

        <small class="text-muted">
            Latest global supply chain news from monitored sources.
        </small>

    </div>

    <a href="/news/sync" class="btn btn-success shadow">

        <i class="bi bi-arrow-repeat"></i>

        Sync Latest News

    </a>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6>Total Articles</h6>
                <h2>{{ $summary['total'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6>Today's News</h6>
                <h2>{{ $summary['today'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h6>News Sources</h6>
                <h2>{{ $summary['sources'] }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>

                        <th width="60%">Article</th>
                        <th width="15%">Source</th>
                        <th width="15%">Published</th>
                        <th width="15%" class="text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($news as $item)

                    <tr>

                       <td>

                            <div class="d-flex align-items-start">

                                @if($item->image)
                                    <img src="{{ $item->image }}"
                                        width="120"
                                        height="75"
                                        class="rounded me-3 flex-shrink-0"
                                        style="object-fit:cover;">
                                @endif

                                <div>

                                    <div class="fw-bold mb-2">
                                        {{ \Illuminate\Support\Str::limit($item->title,90) }}
                                    </div>

                                    @if($item->description)
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($item->description,130) }}
                                        </small>
                                    @endif

                                    @if($item->country)
                                        <div class="mt-2">
                                            <span class="badge bg-light text-dark">
                                                🌍 {{ $item->country->country_name }}
                                            </span>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        </td>

                        <td>

                            <span class="badge bg-info text-dark px-3 py-2">

                                {{ $item->source }}

                            </span>

                        </td>

                        <td>

                            <small>

                                {{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}

                                <br>

                                <span class="text-muted">

                                    {{ \Carbon\Carbon::parse($item->published_at)->format('H:i') }}

                                </span>

                            </small>

                        </td>

                        <td class="text-center">

                            @if($item->url)

                                <a href="{{ $item->url }}"
                                    target="_blank"
                                    class="btn btn-primary btn-sm">

                                    <i class="bi bi-box-arrow-up-right"></i>
                                    Read
                                </a>

                            @else

                                <span class="badge bg-secondary">

                                    No Link

                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center py-5">

                            <i class="bi bi-newspaper fs-1 text-secondary"></i>

                            <h5 class="mt-3">

                                No News Available

                            </h5>

                            <a href="/news/sync"
                                class="btn btn-success mt-3">

                                Sync News

                            </a>

                            <p class="text-muted mb-0">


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

    {{ $news->links() }}

</div>

@endsection
