<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CRUD - Names Manager</title>
</head>
<body>
    <h1>Names Manager - Laravel CRUD Demo</h1>

    @if(session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>Add New Name</h2>
    <form action="{{ route('names.store') }}" method="POST">
        @csrf
        <label for="name">Enter a Name:</label><br>
        <input type="text" id="name" name="name" placeholder="Type a name here..." required value="{{ old('name') }}"><br><br>
        <button type="submit">Add Name</button>
    </form>

    <hr>

    <h2>All Names ({{ isset($names) ? count($names) : 0 }} total)</h2>
    
    @if(isset($names) && count($names) > 0)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Added On</th>
                <th>Actions</th>
            </tr>
            @foreach($names as $name)
                <tr>
                    <td>{{ $name->id }}</td>
                    <td>{{ $name->name }}</td>
                    <td>{{ $name->created_at->format('M d, Y - h:i A') }}</td>
                    <td>
                        <form id="edit-form-{{ $name->id }}" action="{{ route('names.update', $name->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $name->name }}" required>
                            <button type="submit">Save</button>
                            <button type="button" onclick="cancelEdit({{ $name->id }})">Cancel</button>
                        </form>
                        
                        <div id="action-buttons-{{ $name->id }}">
                            <button onclick="editName({{ $name->id }})">Edit</button>
                            
                            <form action="{{ route('names.destroy', $name->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this name?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No names have been added yet. Add your first name using the form above!</p>
    @endif

    <hr>

    <p>Type a name and click "Add Name" to store it in SQLite database</p>
    <p>All names are displayed in the table below</p>
    <p>Click "Edit" to modify a name inline, then "Save" or "Cancel"</p>
    <p>Click "Delete" to remove a name from the database</p>
    <p>This demonstrates complete CRUD operations: Create, Read, Update, Delete</p>

    <script>
        function editName(id) {
            document.getElementById('action-buttons-' + id).style.display = 'none';
            document.getElementById('edit-form-' + id).style.display = 'block';
        }

        function cancelEdit(id) {
            document.getElementById('action-buttons-' + id).style.display = 'block';
            document.getElementById('edit-form-' + id).style.display = 'none';
        }
    </script>
</body>
</html>