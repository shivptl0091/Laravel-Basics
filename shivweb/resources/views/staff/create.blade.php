<!DOCTYPE html>
<html>
<head><title>Add Staff</title></head>
<body>
    <h1>Add New Staff</h1>

    <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br>
        @error('name') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br>
        @error('email') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Phone:</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}"><br>
        @error('phone') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Salary (₹):</label><br>
        <input type="number" name="salary" value="{{ old('salary') }}" step="0.01"><br>
        @error('salary') <span style="color:red">{{ $message }}</span> @enderror

        <br><label>Photo (optional):</label><br>
        <input type="file" name="photo" accept="image/*"><br>
        @error('photo') <span style="color:red">{{ $message }}</span> @enderror

        <br><br>
        <button type="submit">Save Staff</button>
        <a href="{{ route('staff.index') }}">Cancel</a>
    </form>
</body>
</html>