<h1>Create Technology</h1>

<form action="{{ route('technologies.update', $technology->id) }}" method="POST">
    @csrf
    @method("PUT")

    <label for="name">Nama</label><br>
    <input id="name" type="text" name="name" value="{{ old("name", $technology->name) }}" placeholder="Technology name"><br>
    <label for="icon">Icon</label><br>
    <input id="icon" type="text" name="icon" value="{{ old('icon', $technology->icon) }}" placeholder="Icon"><br>
    
    <p>Jenis</p>
    <input type="radio" id="proglang" 
    {{ old("type", $technology->type === "proglang" ? "checked" : "") }}
    name="type" value="proglang">
    <label for="proglang">Programming Language</label><br>

    <input type="radio" id="tools" 
    {{ old("type", $technology->type === "tools" ? "checked" : "") }}
    name="type" value="tools">
    <label for="tools">Tools</label><br>

    <input type="radio" id="framework" 
    {{ old("type", $technology->type === "framework" ? "checked" : "") }}
    name="type" value="framework">
    <label for="framework">Framework</label>

    <br><button type="submit">Simpan perubahan</button>
</form>