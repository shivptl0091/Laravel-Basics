<!DOCTYPE html>
<html>
<head><title>Edit Staff</title></head>
<body>
    <h1>Edit Staff</h1>

    <form action="{{ route('staff.update', $staff) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name', $staff->name) }}"><br>
        @error('name') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email', $staff->email) }}"><br>
        @error('email') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Phone:</label><br>
        <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}"><br>
        @error('phone') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Salary (₹):</label><br>
        <input type="number" name="salary" value="{{ old('salary', $staff->salary) }}" step="0.01"><br>
        @error('salary') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Photo:</label><br>
        @if($staff->photo)
            <img src="{{ asset('storage/' . $staff->photo) }}"
                 width="80" height="80"
                 style="border-radius:50%; object-fit:cover; display:block; margin-bottom:8px;">
            <small>Upload a new photo to replace the current one.</small><br>
        @endif
        <input type="file" name="photo" accept="image/*"><br>
        @error('photo') <span style="color:red">{{ $message }}</span> @enderror

        <br><br>
        <button type="submit">Update Staff</button>
        <a href="{{ route('staff.index') }}">Cancel</a>
    </form>
</body>
</html>