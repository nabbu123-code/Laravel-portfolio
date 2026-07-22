

        <!-- Navbar Start -->
        <div class="container-fluid bg-primary">
            <div class="container">
                <nav class="navbar navbar-dark navbar-expand-lg py-0">
                    <a href="{{ route('home') }}" class="navbar-brand">
                        <img src="{{ asset('img/logo.png') }}"
                          alt="BVM People Consulting"
                          style="height:95px; width:auto;">
                     </a>
                    <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-transparent" id="navbarCollapse">
                        <div class="navbar-nav ms-auto ">
                            <a href="{{ route('home') }}" class="nav-item nav-link active text-secondary">Home</a>
                            <a href="{{ route('about') }}" class="nav-item nav-link">About</a>
                            <a href="{{ route('services') }}" class="nav-item nav-link">Services</a>
                             <a href="{{ route('academy') }}" class="nav-item nav-link">Academy</a>
                              <a href="{{ route('vacancies') }}" class="nav-item nav-link">Vacancies</a>
                               <a href="{{ route('resume') }}" class="nav-item nav-link">Resume</a>
                            <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
                        </div>
                    </div>

                </nav>
            </div>
        </div>
        <!-- Navbar End -->
