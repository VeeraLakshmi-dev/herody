@extends('admin.master')

@section('title', 'Create Team')
@section('body')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <h2>Create New Team</h2>
            
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.teams.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label>Team Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required 
                                   oninput="updateSlugPreview()" id="teamName">
                            <small class="text-muted">Slug will be auto-generated from this name</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                                <label class="form-check-label" for="is_active">Active Team</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Slug Preview</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-light" id="slugPreview" readonly>
                                <div class="input-group-append">
                                    <span class="input-group-text">.herody.in/studyIn/</span>
                                </div>
                            </div>
                            <small class="text-muted">This is how the URL will look</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Save Team</button>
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
                    <p><strong>Based on your team name:</strong></p>
                    <ul>
                        <li>"Sales Team" → "sales-team"</li>
                        <li>"Marketing Department" → "marketing-department"</li>
                        <li>"IT Support" → "it-support"</li>
                        <li>"Operations & Logistics" → "operations-logistics"</li>
                    </ul>
                    <p><strong>Full URL will be:</strong></p>
                    <p><code id="fullUrlPreview">https://herody.in/studyIn/your-slug-here</code></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateSlugPreview() {
    let teamName = document.getElementById('teamName').value;
    
    if (teamName) {
        // Convert to lowercase and replace spaces with hyphens
        let slug = teamName.toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        
        // Update preview
        document.getElementById('slugPreview').value = slug;
        document.getElementById('fullUrlPreview').textContent = 'https://herody.in/studyIn/' + slug;
    } else {
        document.getElementById('slugPreview').value = '';
        document.getElementById('fullUrlPreview').textContent = 'https://herody.in/studyIn/your-slug-here';
    }
}

// Initialize preview on page load
document.addEventListener('DOMContentLoaded', function() {
    updateSlugPreview();
});
</script>
@endsection