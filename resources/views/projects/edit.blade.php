<x-layout>
    <div class="bg-light gap-2 w-100 m-auto d-flex justify-content-between p-2 position-sticky top-0 z-3">
        <a href="/projects" class="btn btn-outline-primary"><-</a>

        <div>
            <a href="" action="submit" class="btn btn-outline-primary">delete</a>

            <button form="update-form" id="update-button" action="submit" class="btn btn-outline-primary">save</button>
        </div>
    </div>


        <form id="update-form" method="post" action="">
            @csrf
            <div class="ms-2 me-2 mt-3">
                <p class="text-black m-0">type name of the project:</p>
                <input
                    id="project-name"
                    name="project-name"
                    class="form-control p-1 bg-light text-black border border-black rounded-2"
                    value="{{ $projectName }}"
                    required
                >
                @error('project-name')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="ms-2 me-2 mt-3">
                <p class="text-black m-0">type comment for project(optional):</p>
                <textarea
                    id="project-comment"
                    name="project-comment"
                    class="form-control text-break p-1 bg-light text-black border border-black rounded-2"
                    rows="3"
                    oninput="autoResize(this)"
                    style="overflow:hidden; resize:none;">{{ $projectComments }}</textarea>
                @error('project-comment')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            {{-- tasks --}}
            <div class=" ms-2 me-2" id="tasks-div">
                {{-- spawn when button toggled  --}}
            </div>

            <div class="ms-2 me-2 mt-2">
                <button id="create-task-button" class="btn btn-outline-primary">add</button>
            </div>
        </form>

    <script>
        const projectComment = document.getElementById("project-comment");
        document.addEventListener("DOMContentLoaded", () => {
            projectComment.style.height = projectComment.scrollHeight + "px";
        })

        const createTaskButton = document.getElementById("create-task-button");
        createTaskButton.addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("tasks-div").
                innerHTML +=
                "<div class='mt-2 d-flex gap-1'>" +
                " <input class='form-check-input border-dark' type='checkbox'>" +
                " <textarea name='project-comment'" +
                " class='form-control text-break p-1 bg-light text-dark border border-dark rounded-2'" +
                " rows='1'" +
                " oninput='autoResize(this)'" +
                " style='overflow:hidden; resize:none;''></textarea>" +
                " <div>"
        });

        function autoResize(el) {
            el.style.height = el.scrollHeight + "px";
        }

        // click update button
        updateButton = document.getElementById('update-button');
        // get name, comment, send to put projects/{id}
        const projectName = document.getElementById("project-name");
        const urlParts = window.location.pathname.split('/');
        const projectId = urlParts[2]; // "8"
        updateButton.addEventListener('click', (e) => {
            e.preventDefault();
            fetch(`/projects/${projectId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _token: '{{ csrf_token() }}',
                    'project-name': projectName.value,
                    'project-comment': projectComment.value
                })
            }).then(response => {
                if (response.ok) {
                    window.location.href = '/projects';
                }
            });
        })
        // get all tasks
        // send tasks to ???
        // redirect to /projects

    </script>
</x-layout>
