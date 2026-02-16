@extends('admin.master')

@section('title', 'Admin | Wallpaper')

@section('body')
<div class="container mt-4">
    <h2 class="text-center">Wallpaper</h2>
    <p class="text-right"><strong>Total Wallpapers:</strong> {{ $wallpapers->total() }}</p>
   
   <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Wallpaper</th>
                <th>Uploaded At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($wallpapers as $wallpaper)
                <tr>
                    <td>{{ $wallpaper->id }}</td>
                    <td>{{ $wallpaper->category }}</td>
                    <td>
                        <img src="{{ url('assets/wallpaper/'.$wallpaper->filename) }}" 
                             alt="Wallpaper" width="120">
                    </td>
                    <td>{{ $wallpaper->created_at->format('d M Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No wallpapers uploaded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination Links --}}
    <div class="d-flex justify-content-center">
        {!! $wallpapers->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
