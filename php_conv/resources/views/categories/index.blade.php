<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f7f6;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h2 {
            border-bottom: 2px solid #eee;
            padding-bottom: 8px;
            margin-top: 0;
        }

        form.category-form {
            margin-bottom: 30px;
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .action-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            color: white;
            font-size: 14px;
            margin-right: 5px;
            border: none;
            cursor: pointer;
        }

        .edit-btn {
            background-color: #f0ad4e;
        }

        .delete-btn {
            background-color: #d9534f;
        }

        .cancel-btn {
            background-color: #6c757d;
            margin-left: 5px;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            background: #e7f5e8;
        }

        .error {
            color: #b42318;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>{{ $editingCategory ? 'Update Category' : 'Add New Category' }}</h2>

        @if (session('success'))
            <p class="message">{{ session('success') }}</p>
        @endif

        <form class="category-form"
            action="{{ $editingCategory ? route('categories.update', $editingCategory) : route('categories.store') }}"
            method="POST">
            @csrf
            @if ($editingCategory)
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="category_name">Category Name:</label>
                <input type="text" id="category_name" name="name" maxlength="100"
                    value="{{ old('name', $editingCategory?->name) }}" required>
                @error('name')
                <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="category_description">Description:</label>
                <textarea id="category_description" name="description"
                    rows="3">{{ old('description', $editingCategory?->description) }}</textarea>
                @error('description')
                <div class="error">{{ $message }}</div> @enderror
            </div>
            <button type="submit">{{ $editingCategory ? 'Save Changes' : 'Add Category' }}</button>
            @if ($editingCategory)
                <a href="{{ route('categories.index') }}" class="action-btn cancel-btn">Cancel</a>
            @endif
        </form>

        <hr>

        <h2>Categories List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Products Count</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>-</td>
                        <td>
                            <a class="action-btn edit-btn" href="{{ route('categories.edit', $category) }}">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button class="action-btn delete-btn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>

</html>