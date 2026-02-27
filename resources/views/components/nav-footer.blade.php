<div class="bg-light w-100 d-flex justify-content-center p-2 position-sticky bottom-0 z-3">
    <ul class="nav nav-pills d-flex gap-2">
        <li class="nav-item">
            <a class="{{ request()->is('projects') ? 'active':'' }} nav-link border p-2" href="/projects">projects</a>
        </li>
        <li class="nav-item">
            <a class="{{ request()->is('timer') ? 'active':'' }} nav-link border p-2" href="/timer">timer</a>
        </li>
    </ul>
</div>
