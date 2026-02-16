@extends('admin.master')

@section('title', 'Admin | ExtraGig Show')
@section('body')
<div class="container">
    <h2>ExtraGig Details</h2>
    <p><strong>ID:</strong> {{ $record->id }}</p>
    <p><strong>Name:</strong> {{ $record->name }}</p>
    <p><strong>Description:</strong> {{ $record->description }}</p>
    <p><strong>Link:</strong> <a href="{{ $record->link }}" target="_blank">{{ $record->link }}</a></p>
    <p><strong>Created:</strong> {{ $record->created_at }}</p>
    <p><strong>Updated:</strong> {{ $record->updated_at }}</p>
    <a href="{{ route('admin.extragig.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
