<x-layout>
    <div class="bg-light gap-2 w-100 m-auto d-flex justify-content-between  p-2 position-sticky top-0 z-3">
        <a href="/projects" class="btn btn-outline-primary"><-</a>

        <button form="save-form" action="submit" class="btn btn-outline-primary">save</button>
    </div>

    <form id="save-form" method="post" action="{{ route('projects.store') }}">
        @csrf
        <div class="ms-2 me-2 mt-3">
            <p class="m-0 text-black">type name of the project:</p>
            <input
                name="project-name"
                class="form-control p-1 bg-light text-black border border-black rounded-2"
                required
            >
            @error('project-name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="ms-2 me-2 mt-3">
            <p class="text-black m-0">type comment for project(optional):</p>
            <textarea
                name="project-comment"
                class="form-control text-break p-1 bg-light text-dark border border-black rounded-2"
                rows="3"
                oninput="autoResize(this)"
                style="overflow:hidden; resize:none;"></textarea>
            @error('project-comment')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>




    </form>
</x-layout>

<script>
    function autoResize(el) {
        el.style.height = "auto";
        el.style.height = el.scrollHeight + "px";
    }
</script>
