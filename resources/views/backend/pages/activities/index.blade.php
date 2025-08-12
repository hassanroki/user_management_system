@extends('backend.layout.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Activity Logs</h1>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Model</th>
                    <th>Old Data</th>
                    <th>New Data</th>
                    <th>IP</th>
                    <th>Date</th>
                </tr>
            </thead>
            </thead>
    <tbody>
        @foreach($activities as $key => $activity)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $activity->causer ? $activity->causer->name : 'System' }}</td>
            <td>{{ $activity->description }}</td>
            <td>{{ class_basename($activity->subject_type) }}</td>
            <td>
                <pre>{{ json_encode($activity->properties['old'] ?? [], JSON_PRETTY_PRINT) }}</pre>
            </td>
            <td>
                <pre>{{ json_encode($activity->properties['attributes'] ?? [], JSON_PRETTY_PRINT) }}</pre>
            </td>
            <td>{{ $activity->properties['ip'] ?? 'N/A' }}</td>
            <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
        </tr>
        @endforeach
    </tbody>
        </table>
    </div>
    {{ $activities->links() }}
</div>
@endsection
