<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
           <img src="{{ asset('assets/images/headerlogo-4.png') }}" alt="Logo" style="max-width:250px;">
        </a>
        <div class="d-lg-none ms-auto me-3">
            <a class="btn custom-btn custom-border-btn" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample" style="color:darkslateblue;">Become a Member</a>
        </div>
        <button class="navbar-toggler bg-info" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-lg-auto">
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="{{ route('home') }}">Home</a>
                </li>

                <!-- About Us Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownAbout" role="button" data-bs-toggle="dropdown" aria-expanded="false">About Us</a>
                    <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownAbout" style="max-width: 100vw; width: auto; min-width: 250px; max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header text-primary">The MMG Federation</h6></li>
                        <li><a class="dropdown-item" href="{{ route('about') }}">Mission, Vision and Core Values</a></li>
                        <li><h6 class="dropdown-header mt-3 text-primary">Board, Management and Divisions</h6></li>
                        <li><a class="dropdown-item" href="{{ route('board') }}">Board of Directors, Management and Divisions</a></li>
                        <!--li><a class="dropdown-item" href="{{ route('fedcis') }}">Fedcis Division</a></li-->
                        <!--li><a class="dropdown-item" href="{{ route('scm') }}">SCM Division</a></li-->
                        <li><h6 class="dropdown-header mt-3 text-primary">The MMG Chapters</h6></li>
                        <li><a class="dropdown-item" href="{{ route('members') }}">MMG Member Chapters</a></li>
                    </ul>
                </li>

                <!-- Services Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownServices" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                    <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownServices" style="max-width: 100vw; width: auto; min-width: 150px; max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header text-primary">FEDCIS Division Services</h6></li>
                        <li><a class="dropdown-item" href="{{ route('app.magis') }}">MAGIS an Hospital Information System</a></li>
                        <li><a class="dropdown-item" href="{{ route('app.hrms') }}">HRMS a Human Resource Information System</a></li>
                        <li><a class="dropdown-item" href="{{ route('app.sihay') }}">SIHAY Philhealth E-Claims</a></li>
                        <li><a class="dropdown-item" href="{{ route('app.ekunsulta') }}">E-Kunsulta</a></li>
                        <li><a class="dropdown-item" href="{{ route('app.epr') }}">Electronic Patient Record</a></li>
                        <li><h6 class="dropdown-header mt-3 text-primary">SCM Division Services</h6></li>
                        <li><a class="dropdown-item" href="{{ route('scm.products') }}">Products and Services</a></li>
                    </ul>
                </li>

                <!-- Events Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownEvents" role="button" data-bs-toggle="dropdown" aria-expanded="false">Events</a>
                    <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownEvents" style="max-width: 100vw; width: auto; min-width: 150px; max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header text-primary">The MMG Federation Events</h6></li>
                        <li><a class="dropdown-item" href="{{ route('cmm') }}">Collegial Management Meeting</a></li>
                        <li><a class="dropdown-item" href="{{ route('ws') }}">Workshop and Seminars</a></li>
                        <li><a class="dropdown-item" href="{{ route('cmm') }}">Convergence</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                </li>

                <!-- Careers Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownCareers" role="button" data-bs-toggle="dropdown" aria-expanded="false">Careers</a>
                    <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownCareers" style="max-width: 100vw; width: auto; min-width: 150px; max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header text-primary">Find Opportunities With Us</h6></li>
                        <li><a class="dropdown-item" href="{{ route('register') }}">Job Openings</a></li>
                    </ul>
                </li>
            </ul>

            <div class="d-none d-lg-block ms-lg-3">
                <a class="btn custom-btn custom-border-btn d-flex justify-content-center align-items-center"
                   data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                   aria-controls="offcanvasExample"
                   style="width: 180px; height: 35px; padding: 5px; color: darkslateblue; font-family: 'Montserrat';">
                    Become a Member
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const navbarCollapse = document.getElementById("navbarNav");
        const navLinks = navbarCollapse.querySelectorAll(".nav-link");

        navLinks.forEach(function (link) {
            link.addEventListener("click", function () {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                if (bsCollapse && window.innerWidth < 992) {
                    bsCollapse.hide();
                }
            });
        });
    });
</script>