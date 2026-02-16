@extends('layouts.app')

@section('title', 'Employer | ExtraGig Edit')
@section('content')
	<section class="cnddte_fvrt our-dashbord dashbord">
		<div class="container">
			<div class="row">
                @include('includes.emp-sidebar')
				<div class="col-sm-12 col-lg-8 col-xl-9">
                    <h2>Edit ExtraGig</h2>
                    <form action="{{ route('employer.extragig.update', $record->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" name="name" value="{{ $record->name }}" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Description:</label>
                            <textarea name="description" class="form-control" required>{{ $record->description }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Link:</label>
                            <input type="text" name="link" value="{{ $record->link }}" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">Update</button>
                    </form>
                    <a href="{{ route('employer.extragig.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </section>
@endsection
