@extends('admin.master')

@section('title', 'Edit Team')
@section('body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <h2>Edit Team: {{ $team->name }}</h2>
            
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.teams.update', $team->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Team Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $team->name) }}" required>
                            <small class="text-muted">Changing the team name will also update the slug</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $team->email) }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $team->description) }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                                       {{ $team->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active Team</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Current Slug</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-light" value="{{ $team->team_slug }}" readonly>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" onclick="copyToClipboard('{{ $team->team_slug }}')">
                                        <i class="fa fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">
                                Form URL: <a href="https://herody.in/studyIn/{{ $team->team_slug }}" target="_blank">
                                    herody.in/studyIn/{{ $team->team_slug }}
                                </a>
                            </small>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            <strong>Note:</strong> When you change the team name, the slug will automatically update.
                            Example: "Sales Team" → "sales-team"
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Team</button>
                        <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Slug Examples</h5>
                </div>
                <div class="card-body">
                    <p><strong>When you change team name:</strong></p>
                    <ul>
                        <li>"Sales Department" → "sales-department"</li>
                        <li>"IT Support Team" → "it-support-team"</li>
                        <li>"Marketing & Operations" → "marketing-operations"</li>
                    </ul>
                    
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i>
                        <strong>Important:</strong> Changing the slug will update the form URL.
                        Any existing bookmarks or links to the old URL will stop working.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text);
    alert('Slug copied to clipboard: ' + text);
}
</script>
@endsection