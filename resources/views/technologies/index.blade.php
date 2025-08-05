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
    <h1>Ini index teknologi</h1>

    <a href="{{ route("technologies.create") }}">Create new technology</a>


    <table>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Type</th>
            <th>Icon</th>
            <th>Action</th>
        </tr>
        @foreach ($technologies as $technology)
            <tr>
                <td>{{ $technology->id }}</td>
                <td>{{ $technology->name }}</td>
                <td>{{ $technology->type }}</td>
                <td>{{ $technology->icon }}</td>
                <td>
                    <form action="{{ route("technologies.destroy", $technology->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method("DELETE")
                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer;">
                            Hapus
                        </button>
                    </form>

                    <a href="{{ route("technologies.edit", $technology->id) }}" style="color: purple; background: none; border: none; cursor: pointer;">
                        Edit
                    </a>

                    <!-- <form action="{{ route("technologies.edit", $technology->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method("GET")
                        <button type="submit" style="color: purple; background: none; border: none; cursor: pointer;">
                            Edit
                        </button>
                    </form> -->
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>