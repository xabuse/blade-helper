<x-layout>
    <div class="bg-dark gap-2 w-100 m-auto d-flex justify-content-between border-bottom p-2 position-sticky top-0 z-3">
        <a href="/projects" class="btn btn-outline-light"><-</a>

        <div>
            <a href="" action="submit" class="btn btn-outline-light">delete</a>

            <button form="save-form" action="submit" class="btn btn-outline-light">save</button>
        </div>
    </div>


        <form id="save-form" method="post" action="{{ route('projects.store') }}">
            @csrf
            <div class="ms-2 me-2 mt-3">
                <p class="m-0">type name of the project:</p>
                <input
                    name="project-name"
                    class="form-control p-1 bg-dark text-light border border-light rounded-2"
                    value="{{ $projectName }}"
                    required
                >
                @error('project-name')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="ms-2 me-2 mt-3">
                <p class="m-0">type comment for project(optional):</p>
                <textarea
                    name="project-comment"
                    class="form-control text-break p-1 bg-dark text-light border border-light rounded-2"
                    rows="3"
                    oninput="autoResize(this)"
                    style="overflow:hidden; resize:none;">{{ $projectComments }}</textarea>
                @error('project-comment')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
        </form>

    <script>
        function autoResize(el) {
            el.style.height = "auto";
            el.style.height = el.scrollHeight + "px";
        }
    </script>

</x-layout>
