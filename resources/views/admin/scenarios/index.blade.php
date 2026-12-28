@extends('layouts.app')
@section('title', 'Scenarios')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-body-secondary">Scenarios</h2>
        <a href="{{ route('admin.scenarios.create') }}" class="btn btn-primary">New scenario</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Answer</th>
                        <th>Active</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scenarios as $s)
                        <tr>
                            <td class="text-uppercase">{{ $s->type }}</td>
                            <td>{{ $s->title }}</td>
                            <td>
                                <span class="badge text-bg-{{ $s->is_scam ? 'danger' : 'success' }}">{{ $s->is_scam ? 'Scam' : 'Safe' }}</span>
                            </td>
                            <td>{{ $s->active ? 'Yes' : 'No' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.scenarios.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" class="d-inline" action="{{ route('admin.scenarios.destroy', $s) }}" onsubmit="return confirm('Delete this scenario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $scenarios->links() }}</div>
@endsection
