{{-- same form for new and edit --}}
@extends('layouts.app')
@section('title', 'Scenario')
@section('content')
    @php $edit = $scenario->exists; @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4">
                <h3>{{ $edit ? 'Edit' : 'New' }} scenario</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!$edit)
                    <form method="POST" action="{{ route('admin.scenarios.generate') }}" class="d-flex gap-2 mb-4">
                        @csrf
                        <select name="type" class="form-select w-auto">
                            <option value="random" @selected(old('generate_type') === 'random')>Random</option>
                            @foreach (\App\Models\Scenario::TYPES as $k => $v)
                                <option value="{{ $k }}" @selected(old('generate_type') === $k)>{{ $v['label'] }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary">Generate scenario</button>
                    </form>
                @endif

                <form method="POST" action="{{ $edit ? route('admin.scenarios.update', $scenario) : route('admin.scenarios.store') }}">@csrf
                    @if ($edit)
                        @method('PUT')
                    @endif
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                @foreach (\App\Models\Scenario::TYPES as $k => $v)
                                    <option value="{{ $k }}" @selected(old('type', $scenario->type) == $k)>{{ $v['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Title</label>
                            <input name="title" class="form-control" value="{{ old('title', $scenario->title) }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sender (SMS / email / call)</label>
                            <input name="sender" class="form-control" value="{{ old('sender', $scenario->sender) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">URL (website)</label>
                            <input name="url" class="form-control" value="{{ old('url', $scenario->url) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" rows="4" class="form-control" required>{{ old('content', $scenario->content) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correct answer</label>
                        <select name="is_scam" class="form-select">
                            <option value="1" @selected(old('is_scam', $scenario->is_scam) == 1)>Scam</option>
                            <option value="0" @selected(old('is_scam', $scenario->is_scam) == 0)>Safe</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Explanation (shown after answering)</label>
                        <textarea name="explanation" rows="3" class="form-control" required>{{ old('explanation', $scenario->explanation) }}</textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="active" value="1" id="a" class="form-check-input" @checked(old('active', $scenario->active))>
                        <label for="a" class="form-check-label">Active</label>
                    </div>
                    <button class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
