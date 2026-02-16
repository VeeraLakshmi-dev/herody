<!DOCTYPE html>
<html>
<head>
    <title>Upload Wallpaper</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
<div class="container" style="margin-top:50px;">

    <h2>Upload Wallpaper</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <p>File saved as: <strong>{{ session('filename') }}</strong></p>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ✅ FORM START -->
    <form action="{{ route('admin.wallpapers.store') }}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}

        <div class="form-group">
            <label for="category">Select Category</label>
            <select name="category" class="form-control" required>
                <option value="">-- Select Category --</option>
                <option value="anime">Anime</option>
                <option value="messi">Messi</option>
                <option value="grass">Grass</option>
                <option value="abstract">Abstract</option>
                <option value="football">Football</option>
                <option value="cricket">Cricket</option>
                <option value="entertainment">Entertainment</option>
                <option value="nature">Nature</option>
                <option value="cars">Cars</option>
                <option value="games">Games</option>
                <option value="movies">Movies</option>
                <option value="technology">Technology</option>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Select Images</label>
            <input type="file" name="image[]" multiple class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
    <!-- ✅ FORM END -->

</div>
</body>
</html>
