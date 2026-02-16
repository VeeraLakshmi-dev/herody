@extends('layouts.app')

@section('title', 'Employer | ExtraGig Show')
@section('content')
	<section class="cnddte_fvrt our-dashbord dashbord">
		<div class="container">
			<div class="row">
                @include('includes.emp-sidebar')
				<div class="col-sm-12 col-lg-8 col-xl-9">
                    <h2>ExtraGig Details</h2>
                    <p><strong>ID:</strong> {{ $record->id }}</p>
                    <p><strong>Name:</strong> {{ $record->name }}</p>
                    <p><strong>Description:</strong> {{ $record->description }}</p>
                    <p><strong>Link:</strong> <a href="{{ $record->link }}" target="_blank">{{ $record->link }}</a></p>
                    <p><strong>Created:</strong> {{ $record->created_at }}</p>
                    <p><strong>Updated:</strong> {{ $record->updated_at }}</p>
                    <a href="{{ route('employer.extragig.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </section>
@endsection
