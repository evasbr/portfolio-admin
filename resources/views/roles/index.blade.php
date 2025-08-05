<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
        }

        td, th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
        }

        tr:nth-child(even) {
        background-color: #dddddd;
        }
        </style>
</head>
<body>
    <h1>List of Roles</h1>

    <a href="{{ route("roles.create") }}">Create new role</a>

    <table>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        @foreach ($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>
                    <form action="{{ route("roles.destroy", $role->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method("DELETE")
                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer;">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
