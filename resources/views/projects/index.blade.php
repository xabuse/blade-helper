<x-layout>
    <div class="bg-dark gap-2 w-100 m-auto d-flex justify-content-center border-bottom p-2 position-sticky top-0 z-3">
        <a href="{{ route('projects.create') }}" class="btn btn-outline-light">add</a>

        <form method="post" action="/logout">
            @csrf
            <button type="submit" class="btn btn-outline-light">logout</button>
        </form>

        <select class="form-select-sm">
            <option value="1">Done</option>
            <option value="2">Not Done</option>
        </select>
    </div>

    <div class="ms-2 me-2 mt-3" onclick="location.href='#';" style="cursor: pointer;">
        @foreach ($projects as $project)
            <div class="card mb-2 p-2 bg-dark text-light border border-light"
                 onclick="window.location='projects/{{ $project['id'] }}/edit';">
                <h5>{{ $project->name }}</h5>
                <p class="text-secondary">{{ $project->comments }}</p>
            </div>
        @endforeach
    </div>

    <x-nav-footer></x-nav-footer>
</x-layout>
