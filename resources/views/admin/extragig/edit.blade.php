@extends('admin.master')

@section('title', 'Admin | ExtraGig Edit')
@section('body')
<div class="container">
    <h2>Edit ExtraGig</h2>
    <form action="{{ route('admin.extragig.update', $record->id) }}" method="POST">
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
</div>
@endsection
