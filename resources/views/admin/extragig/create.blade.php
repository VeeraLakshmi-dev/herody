@extends('admin.master')

@section('title', 'Admin | ExtraGig Create')
@section('body')
<div class="container">
    <h2>Add ExtraGig</h2>
    <form action="{{ route('admin.extragig.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Link:</label>
            <input type="text" name="link" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
