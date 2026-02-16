@extends('layouts.app')

@section('title', 'Employer | ExtraGig')

@section('content')
	<section class="cnddte_fvrt our-dashbord dashbord">
		<div class="container">
			<div class="row">
                @include('includes.emp-sidebar')
				<div class="col-sm-12 col-lg-8 col-xl-9">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="mb-0">All ExtraGigs</h2>
                        <a href="{{ route('employer.extragig.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add New
                        </a>
                    </div>
                
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Link</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($records as $record)
                                    <tr>
                                        <td>{{ $record->id }}</td>
                                        <td>{{ $record->name }}</td>
                                        <td>{{ Str::limit($record->description, 50) }}</td>
                                        <td><a href="{{ $record->link }}" target="_blank">{{ $record->link }}</a></td>
                                        <td class="text-center">
                                            <a href="{{ route('employer.extragig.show', $record->id) }}" class="btn btn-info btn-sm">
                                                <i class="fa fa-eye"></i> Show
                                            </a>
                                            <a href="{{ route('employer.extragig.edit', $record->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('employer.extragig.destroy', $record->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>   
</section>
{{-- ✅ Bootstrap JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
