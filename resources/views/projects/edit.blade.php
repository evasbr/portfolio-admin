<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h1>Edit Project</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $project->slug) }}" required>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Year</label>
            <input type="number" name="year" class="form-control" value="{{ old('year', $project->year) }}" required>
        </div>

        <div class="mb-3">
            <label>Synopsis</label>
            <textarea name="synopsis" class="form-control" required>{{ old('synopsis', $project->synopsis) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Features (pisahkan dengan `;`)</label>
            <textarea id="features" name="features" rows="4" style="width: 100%">{{ old('features', implode(';', json_decode($project->features))) }}</textarea><br>
        </div>

        <div class="mb-3">
            <label>Cover URL</label>
            <input type="text" name="cover" class="form-control" value="{{ old('cover', $project->cover) }}" required>
        </div>

        <div class="mb-3">
            <label>Images (pisahkan dengan `;`)</label>
            <textarea id="images" name="images" rows="4" style="width: 100%">{{ old('images', implode(';', array: json_decode($project->images))) }}</textarea><br>
        </div>

        <div class="mb-3">
            <label>URL to Code</label>
            <input type="text" name="url_to_code" class="form-control" value="{{ old('url_to_code', $project->url_to_code) }}">
        </div>

        <div class="mb-3">
            <label>URL to Project</label>
            <input type="text" name="url_to_project" class="form-control" value="{{ old('url_to_project', $project->url_to_project) }}">
        </div>

        <div class="mb-3">
            <label>Technologies</label><br>
            @foreach ($technologies as $tech)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="technologies[]" value="{{ $tech->id }}"
                        {{ in_array($tech->id, $project->technologies->pluck('id')->toArray()) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $tech->name }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Roles</label><br>
            @foreach ($roles as $role)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}"
                        {{ in_array($role->id, $project->roles->pluck('id')->toArray()) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $role->name }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Update Project</button>
    </form>
</div>
</body>
</html>
