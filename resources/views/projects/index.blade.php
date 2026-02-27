<x-layout>
    <div
        class="m-auto bg-light gap-2 w-100 d-flex justify-content-center p-2 position-sticky top-0 z-3">
        <a href="{{ route('projects.create') }}" class="btn btn-outline-primary">add</a>

        <form method="post" action="/logout">
            @csrf
            <button type="submit" class="btn btn-outline-primary">logout</button>
        </form>

        <select class="form-select-sm">
            <option value="1">Done</option>
            <option value="2">Not Done</option>
        </select>
    </div>

    <div class="me-2 ms-2">
        <div class="m-auto mt-2" onclick="location.href='#';" style="cursor: pointer;">
            @foreach ($projects as $project)
                <div class="card mb-2 p-2 text-black border border-black project-card"
                     onclick="window.location='projects/{{ $project['id'] }}/edit';">
                    <h5>{{ $project->name }}</h5>
                    <p class="text-secondary">{{ $project->comments }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <x-nav-footer></x-nav-footer>
</x-layout>
