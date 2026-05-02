<!DOCTYPE html>
<html>
<head><title>Create Post</title></head>
<body>
    <h1>Create Post</h1>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title') }}"><br>
        @error('title') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Body:</label><br>
        <textarea name="body" rows="5">{{ old('body') }}</textarea><br>
        @error('body') <span style="color:red">{{ $message }}</span> @enderror

        <br><button type="submit">Save Post</button>
        <a href="{{ route('posts.index') }}">Cancel</a>
    </form>
</body>
</html>