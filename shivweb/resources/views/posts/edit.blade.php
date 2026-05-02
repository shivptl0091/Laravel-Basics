<!DOCTYPE html>
<html>
<head><title>Edit Post</title></head>
<body>
    <h1>Edit Post</h1>
    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title', $post->title) }}"><br>
        @error('title') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Body:</label><br>
        <textarea name="body" rows="5">{{ old('body', $post->body) }}</textarea><br>
        @error('body') <span style="color:red">{{ $message }}</span> @enderror

        <br><button type="submit">Update Post</button>
        <a href="{{ route('posts.index') }}">Cancel</a>
    </form>
</body>
</html>