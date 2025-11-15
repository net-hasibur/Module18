<nav class="navbar navbar-expand-lg bg-primary navbar-dark py-3 shadow-sm" >
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#">HASIBUR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill active bg-light text-primary fw-semibold" href="{{route('product.index')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill text-light fw-semibold" href="{{route('product.create')}}">Insert</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill text-light fw-semibold" href="#">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill text-light fw-semibold" href="#">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
