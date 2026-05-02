<!DOCTYPE html>
<html>
<head><title>Staff List</title></head>
<body>
    <h1>Staff Members</h1>
    <a href="{{ route('staff.create') }}">+ Add New Staff</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Salary (₹)</th>
            <th>Actions</th>
        </tr>
        @forelse($staffs as $staff)
        <tr>
            <td>
                @if($staff->photo)
                    <img src="{{ asset('storage/' . $staff->photo) }}"
                         width="60" height="60"
                         style="border-radius:50%; object-fit:cover;">
                @else
                    <span>No Photo</span>
                @endif
            </td>
            <td>{{ $staff->name }}</td>
            <td>{{ $staff->email }}</td>
            <td>{{ $staff->phone }}</td>
            <td>{{ number_format($staff->salary, 2) }}</td>
            <td>
                <a href="{{ route('staff.edit', $staff) }}">Edit</a>
                &nbsp;
                <form action="{{ route('staff.destroy', $staff) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete this staff member?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
            <tr><td colspan="6">No staff members found.</td></tr>
        @endforelse
    </table>
</body>
</html>