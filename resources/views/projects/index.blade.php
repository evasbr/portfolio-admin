<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .button {
            padding: 6px 12px;
            margin: 2px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 4px;
            color: white;
            display: inline-block;
        }

        .btn-edit {
            background-color: #007bff;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-create {
            background-color: #28a745;
        }

        ul {
            padding-left: 18px;
            margin: 0;
        }
    </style>
</head>
<body>

    <h1>My Projects</h1>

    <a href="{{ route('projects.create') }}" class="button btn-create">+ Add New Project</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Slug</th>
                <th>Title</th>
                <th>Year</th>
                <th>Synopsis</th>
                <th>Description</th>
                <th>Features</th>
                <th>Cover</th>
                <th>Images</th>
                <th>Source Code</th>
                <th>Live Project</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>{{ $project->slug }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->year }}</td>
                    <td>{{ $project->synopsis }}</td>
                    <td>{{ $project->description }}</td>

                    {{-- Features: tampilkan sebagai list --}}
                    <td>
                        <ul>
                            @foreach (json_decode($project->features, true) as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </td>

                    {{-- Cover --}}
                    <td>
                        @if ($project->cover)
                            <img src="{{ $project->cover }}" alt="cover" width="100">
                        @else
                            <em>no image</em>
                        @endif
                    </td>

                    {{-- Images: tampilkan sebagai list --}}
                    <td>
                        @foreach (json_decode($project->images, true) as $image)
                            <img src="{{ $image }}" alt="cover" width="100">
                        @endforeach
                    </td>

                    <td>
                        @if ($project->url_to_code)
                            <a href="{{ $project->url_to_code }}" target="_blank">Code</a>
                        @endif
                    </td>

                    <td>
                        @if ($project->url_to_project)
                            <a href="{{ $project->url_to_project }}" target="_blank">Visit</a>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('projects.edit', $project->id) }}" class="button btn-edit">Edit</a>

                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
