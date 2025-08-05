@error('slug')
    <div style="color:red">{{ $message }}</div>
@enderror

<label for="slug">Slug</label><br>
<input id="slug" type="text" name="slug" value="{{ old('slug', $project->slug ?? '') }}"><br>

<label for="title">Title</label><br>
<input id="title" type="text" name="title" value="{{ old('title', $project->title ?? '') }}"><br>

<label for="year">Year</label><br>
<input id="year" type="number" name="year" value="{{ old('year', $project->year ?? '') }}"><br>

<label for="synopsis">Synopsis</label><br>
<textarea id="synopsis" name="synopsis">{{ old('synopsis', $project->synopsis ?? '') }}</textarea><br>

<label for="description">Description</label><br>
<textarea id="description" name="description">{{ old('description', $project->description ?? '') }}</textarea><br>

<label for="features">Features (pisahkan dengan tanda `;`)</label><br>
<textarea id="features" name="features" rows="4" style="width: 100%">{{ old('features', isset($project) ? implode('; ', $project->features ?? []) : '') }}</textarea><br>

<label for="cover">Cover Image URL</label><br>
<input id="cover" type="text" name="cover" value="{{ old('cover', $project->cover ?? '') }}"><br>

<label for="images">Images URL (pisahkan dengan tanda `;`)</label><br>
<textarea id="images" name="images" rows="4" style="width: 100%">{{ old('images', isset($project) ? implode('; ', $project->images ?? []) : '') }}</textarea><br>

<label for="url_to_code">URL to Code</label><br>
<input id="url_to_code" type="text" name="url_to_code" value="{{ old('url_to_code', $project->url_to_code ?? '') }}"><br>

<label for="url_to_project">URL to Project</label><br>
<input id="url_to_project" type="text" name="url_to_project" value="{{ old('url_to_project', $project->url_to_project ?? '') }}"><br>

{{-- Roles (checkbox) --}}
<p>Roles:</p>
@foreach($roles as $role)
    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
        {{ in_array($role->id, old('roles', $project?->roles->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}>
    <label>{{ $role->name }}</label><br>
@endforeach

{{-- Technologies (checkbox) --}}
<p>Technologies:</p>
@foreach($technologies as $tech)
    <input type="checkbox" name="technologies[]" value="{{ $tech->id }}"
        {{ in_array($tech->id, old('technologies', $project?->technologies->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}>
    <label>{{ $tech->name }}</label><br>
@endforeach
