<x-layout>
    <form method="post" action="/logout">
        @csrf
        <button type="submit" class="btn btn-primary mt-3">Logout</button>
    </form>

    <a href="/projects" class="btn btn-primary mt-5">projects</a>
</x-layout>
