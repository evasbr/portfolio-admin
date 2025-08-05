<h1>Create Project</h1>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf
    @include('projects.form', ['project' => null])
    <button type="submit">Create</button>
</form>
