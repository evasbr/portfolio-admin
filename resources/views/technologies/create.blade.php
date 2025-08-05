<h1>Create Technology</h1>

<form action="{{ route('technologies.store') }}" method="POST">
    @csrf
    <label for="name">Nama</label><br>
    <input id="name" type="text" name="name" placeholder="Technology name"><br>
    <label for="icon">Icon</label><br>
    <input id="icon" type="text" name="icon" placeholder="Icon"><br>
    
    <p>Jenis</p>
    <input type="radio" id="proglang" name="type" value="proglang">
    <label for="proglang">Programming Language</label><br>
    <input type="radio" id="tools" name="type" value="tools">
    <label for="tools">Tools</label><br>
    <input type="radio" id="framework" name="type" value="framework">
    <label for="framework">Framework</label>

    <br><button type="submit">Save</button>
</form>