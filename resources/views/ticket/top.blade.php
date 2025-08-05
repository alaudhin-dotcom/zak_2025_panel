@extends('layouts/layoutMaster')

@section('title', 'Templates')

@section('content')
<!-- Tabs -->
<h5>Templates</h5>

<div class="row">
  <div class="col-xl-12">
    <h2>Application Metrics</h2>

    <h3>HTTP Requests</h3>
    <p>Avg Requests/sec: {{ $requestSummary->averageRequestPerSecond }}</p>
    <p>Avg Memory Usage: {{ $requestSummary->averageMemoryUsage }} MB</p>
    <p>Avg Duration: {{ $requestSummary->averageDuration }} ms</p>

    <h3>Database Queries</h3>
    <p>Avg Queries/sec: {{ $databaseSummary->averageQueryPerSecond }}</p>
    <p>Avg Query Duration: {{ $databaseSummary->averageQueryDuration }} ms</p>

    <h3>Cache Operations</h3>
    <p>Avg Hits/sec: {{ $cacheSummary->averageHitPerSecond }}</p>
    <p>Avg Misses/sec: {{ $cacheSummary->averageMissPerSecond }}</p>
    <p>Avg Writes/sec: {{ $cacheSummary->averageWritePerSecond }}</p>

    <h3>Top 10 Busiest Routes</h3>
    <ul>
      @foreach ($topRoutes as $route)
      <li>{{ $route->method }} {{ $route->uri }} - {{ $route->averageRequestPerSecond }} requests/sec</li>
      @endforeach
    </ul>

  </div>
</div>
<!-- Pills -->
@endsection