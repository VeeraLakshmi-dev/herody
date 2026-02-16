@extends('admin.master')

@section('title', 'Teams')
@section('body')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Teams</h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add Team
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- Static Herody Default Row -->
            <div class="alert alert-info mb-4">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h5 class="mb-0">Herody Default</h5>
                        <small class="text-muted">Main site leads</small>
                    </div>
                    <div class="col-md-4">
                        <code>herody.in/studyIn</code><br>
                        <small>
                            <a href="https://herody.in/studyIn" target="_blank">
                                herody.in/studyIn
                            </a>
                        </small>
                    </div>
                    <div class="col-md-2">
                        <span class="badge badge-success">Active</span>
                    </div>
                    <div class="col-md-3 text-right">
                        <a href="{{ route('admin.teams.leads', 0) }}" class="btn btn-sm btn-info">
                            <i class="fa fa-eye"></i> View Leads
                        </a>
                    </div>
                </div>
            </div>

            @if($teams->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teams as $team)
                        <tr>
                            <td>{{ $team->id }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->email }}</td>
                            <td>
                                <code>{{ $team->team_slug }}</code><br>
                                <small>
                                    <a href="https://herody.in/studyIn/{{ $team->team_slug }}" target="_blank">
                                        herody.in/studyIn/{{ $team->team_slug }}
                                    </a>
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('admin.teams.toggle-status', $team->id) }}" 
                                   class="btn btn-sm {{ $team->is_active ? 'btn-success' : 'btn-secondary' }}">
                                    {{ $team->is_active ? 'Active' : 'Inactive' }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.teams.leads', $team->id) }}" class="btn btn-sm btn-info">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                {{ $teams->links() }}
            @else
                <p class="text-center">No teams found. <a href="{{ route('admin.teams.create') }}">Create one</a></p>
            @endif
        </div>
    </div>
</div>
@endsection