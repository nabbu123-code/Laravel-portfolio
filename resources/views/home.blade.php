@extends('layouts.app')

@section('title','Home')

@section('content')

       <!-- =========================
     Spinner Start
========================= -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">

    <div class="spinner-border text-primary" style="width:4rem;height:4rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>

</div>
<!-- Spinner End -->



<!-- =========================
     Hero Slider Start
========================= -->

<div class="container-fluid px-0">

    <div id="carouselId" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselId" data-bs-slide-to="1"></button>
        </div>

        <div class="carousel-inner">

            <!-- Slide 1 -->

            <div class="carousel-item active">

                <img src="{{ asset('img/carousel-1.jpg') }}"
                     class="d-block w-100"
                     alt="BVM People Consulting">

                <div class="carousel-caption">

                    <div class="container">

                        <div class="row justify-content-center">

                            <div class="col-lg-9 text-center">

                                <span class="badge bg-primary px-4 py-2 mb-3 fs-6">

                                    Registered MSME

                                </span>

                                <h1 class="display-2 fw-bold text-white mb-4">

                                    Is Your Business Growing,
                                    <br>
                                    But Managing People Becoming Complex?

                                </h1>

                                <p class="lead text-white mb-5">

                                    BVM People Consulting blends modern HR systems
                                    with the timeless Tridev philosophy to help
                                    businesses build, nurture and scale
                                    high-performing teams.

                                </p>

                                <a href="{{ route('services') }}"
                                   class="btn btn-primary rounded-pill px-5 py-3 me-3">

                                    Explore Services

                                </a>

                                <a href="{{ route('contact') }}"
                                   class="btn btn-light rounded-pill px-5 py-3">

                                    Contact Us

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- Slide 2 -->

            <div class="carousel-item">

                <img src="{{ asset('img/carousel-2.jpg') }}"
                     class="d-block w-100"
                     alt="Strategic HR">

                <div class="carousel-caption">

                    <div class="container">

                        <div class="row justify-content-center">

                            <div class="col-lg-9 text-center">

                                <span class="badge bg-warning text-dark px-4 py-2 mb-3 fs-6">

                                    Your Total Talent Partner

                                </span>

  <h1 class="display-3 fw-bold text-white mb-4 lh-sm">

    <span class="d-block">Build the Right People.</span>

    <span class="d-block">Build the Right Culture.</span>

    <span class="d-block">Build the Right Business.</span>

</h1>

                                <p class="lead text-white mb-5">

                                    Executive Search • Staffing • Corporate Training •
                                    Payroll Compliance • Virtual CHRO •
                                    HR Audits • Policy Structuring

                                </p>

                                <a href="{{ route('contact') }}"
                                   class="btn btn-primary rounded-pill px-5 py-3">

                                    Book Free Consultation

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

    </div>

</div>

<!-- =========================
     Hero Slider End
========================= -->




<!-- =========================
     Fact Start
========================= -->

<div class="container-fluid bg-primary py-5">

    <div class="container">

        <div class="row justify-content-center g-4 text-center">

            <!-- Counter 1 -->
            <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay=".5s">

                <div class="counter-box p-4 rounded bg-white shadow h-100">

                    <i class="fas fa-file-contract fa-3x text-primary mb-3"></i>

                    <h1 class="display-5 fw-bold text-dark">
                        100%
                    </h1>

                    <h5 class="mb-2">
                        HR Compliance Support
                    </h5>

                    <p class="text-muted mb-0">
                        Helping businesses stay compliant with confidence.
                    </p>

                </div>

            </div>

            <!-- Counter 2 -->
            <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay=".7s">

                <div class="counter-box p-4 rounded bg-white shadow h-100">

                    <i class="fas fa-handshake fa-3x text-primary mb-3"></i>

                    <h1 class="display-5 fw-bold text-dark">
                        Trusted
                    </h1>

                    <h5 class="mb-2">
                        HR Consulting Partner
                    </h5>

                    <p class="text-muted mb-0">
                        Supporting startups, MSMEs and growing organizations with strategic HR solutions.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- =========================
     Fact End
========================= -->


<!-- =========================
     About Start
========================= -->

<div class="container-fluid py-5 my-5">

    <div class="container">

        <div class="row g-5 align-items-center">

            <!-- Images -->

            <div class="col-lg-5 wow fadeInLeft" data-wow-delay=".3s">

                <div class="position-relative">

                    <img src="{{ asset('img/about-1.jpg') }}"
                        class="img-fluid rounded shadow-lg w-100"
                        alt="BVM People Consulting">

                    <div class="position-absolute"
                        style="bottom:-30px;right:-30px;width:70%;">

                        <img src="{{ asset('img/about-2.jpg') }}"
                            class="img-fluid rounded shadow-lg border border-4 border-white"
                            alt="HR Consulting">

                    </div>

                </div>

            </div>

            <!-- Content -->

            <div class="col-lg-7 wow fadeInRight" data-wow-delay=".5s">

                <h6 class="text-primary fw-bold text-uppercase">

                    About BVM People Consulting

                </h6>

                <h1 class="display-5 fw-bold mb-4">

                    Your Trusted HR & Talent Consulting Partner

                </h1>


                <p>

                    <strong>BVM People Consulting</strong> (Registered MSME)
                    blends modern HR systems with the timeless
                    <strong>Tridev Philosophy</strong> to help organizations
                    attract, develop and retain exceptional talent.

                </p>

                <p>

                    We believe every successful organization is built on
                    the right people, the right culture and the right
                    leadership. Our customized HR solutions help startups,
                    MSMEs and established businesses build high-performing,
                    compliant and future-ready workforces.

                </p>

                <div class="row mt-4">

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                Executive Search & Recruitment

                            </span>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                Corporate Training

                            </span>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                Payroll & HR Compliance

                            </span>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                Employee Counselling

                            </span>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                MSME Advisory

                            </span>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="d-flex">

                            <i class="fas fa-check-circle text-primary mt-1 me-3"></i>

                            <span>

                                Virtual / Fractional CHRO

                            </span>

                        </div>

                    </div>

                </div>

                <div class="mt-4">

                    <a href="{{ route('about') }}"
                        class="btn btn-primary rounded-pill px-5 py-3">

                        Learn More

                    </a>

                    <a href="{{ route('contact') }}"
                        class="btn btn-outline-primary rounded-pill px-5 py-3 ms-2">

                        Contact Us

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- =========================
     About End
========================= -->

<!-- ==========================================
Vision & Mission
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="text-center mb-5">

        <h5 class="text-primary fw-bold">

            Our Purpose

        </h5>

        <h2 class="display-5 fw-bold">

            Vision & Mission

        </h2>

    </div>

    <div class="row g-4">

        <!-- Vision -->

        <div class="col-lg-6">

            <div class="bg-light rounded-4 shadow p-5 h-100">

                <div class="mb-4">

                    <i class="fas fa-eye fa-3x text-primary"></i>

                </div>

                <h3 class="fw-bold mb-4">

                    Our Vision

                </h3>

                <p class="text-muted">

                    To be the <strong>primordial catalyst for organizational excellence</strong>,
                    where ancient wisdom meets modern Human Resource strategy
                    to create workplaces that are ethically grounded,
                    operationally sustainable and perpetually evolving.

                </p>

            </div>

        </div>

        <!-- Mission -->

        <div class="col-lg-6">

            <div class="bg-primary text-white rounded-4 shadow p-5 h-100">

                <div class="mb-4">

                    <i class="fas fa-bullseye fa-3x"></i>

                </div>

                <h3 class="fw-bold mb-4">

                    Our Mission

                </h3>

                <p>

                    BVM People Consulting empowers the HR ecosystem
                    through ethical Placements, transformative Training &
                    Counselling and decisive Strategic Advisory that
                    solve workforce challenges and accelerate business growth.

                </p>

            </div>

        </div>

    </div>

</div>



       <!-- =========================
     Services Start
========================= -->

<div class="container-fluid services py-5">

    <div class="container">

        <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width:700px;">

            <h5 class="text-primary fw-bold">

                Our Services

            </h5>

            <h1 class="display-5 fw-bold">

                Comprehensive HR & Business Consulting Solutions

            </h1>

            <p class="text-muted">

                We partner with organizations to build high-performing teams,
                strengthen leadership and create sustainable business growth.

            </p>

        </div>

        <div class="row g-4">

            <!-- Service 1 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".1s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-users fa-4x text-primary mb-4"></i>

                        <h4>

                            Behavioural & Soft Skills Trainings

                        </h4>

                        <p>

                            Practical corporate training programs designed to improve communication,
                            leadership, teamwork and workplace productivity.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Service 2 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-user-tie fa-4x text-primary mb-4"></i>

                        <h4>

                            Recruitment & Placement Services

                        </h4>

                        <p>

                            Finding the right people for the right roles through
                            strategic recruitment and executive search.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Service 3 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".3s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-chart-line fa-4x text-primary mb-4"></i>

                        <h4>

                            Management Consultancy

                        </h4>

                        <p>

                            Helping organizations improve processes,
                            workforce planning and long-term business strategy.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Service 4 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-comments fa-4x text-primary mb-4"></i>

                        <h4>

                            Personal & Career Counselling

                        </h4>

                        <p>

                            Professional career guidance for students,
                            job seekers and working professionals.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Service 5 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".5s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-building fa-4x text-primary mb-4"></i>

                        <h4>

                            MSME Advisory

                        </h4>

                        <p>

                            Strategic advisory services helping MSMEs
                            grow through effective HR and business practices.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Service 6 -->

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">

                <div class="services-item bg-light rounded shadow h-100">

                    <div class="p-5 text-center">

                        <i class="fas fa-briefcase fa-4x text-primary mb-4"></i>

                        <h4>

                            A-la-carte HR Services

                        </h4>

                        <p>

                            Onboarding, Performance Management,
                            Learning & Development, Exit Management,
                            Policy Structuring and customized HR solutions.

                        </p>

                        <a href="{{ route('services') }}"
                           class="btn btn-primary rounded-pill px-4">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <div class="text-center mt-5">

            <a href="{{ route('services') }}"
               class="btn btn-outline-primary btn-lg rounded-pill px-5">

                View All Services

            </a>

        </div>

    </div>

</div>

<!-- =========================
     Services End
========================= -->



<!-- ==========================================
Our Three Pillars
========================================== -->

<div class="container pb-5">

    <!-- Section Heading -->

    <div class="text-center mx-auto mb-5" style="max-width: 750px;">

        <h5 class="text-primary fw-bold text-uppercase">
            Our Core Strength
        </h5>

        <h1 class="display-5 fw-bold mb-3">
            Our Three Pillars of BVM Services
        </h1>

        <p class="text-muted fs-5">
            At BVM People Consulting, our services are built on three powerful
            pillars that help organizations create exceptional talent, sustain
            high-performing teams, and transform businesses into future-ready
            enterprises.
        </p>

    </div>

    <div class="row g-4">

        <!-- Create -->

        <div class="col-lg-4">

            <div class="text-center border rounded-4 p-4 h-100">

                <i class="fas fa-seedling fa-3x text-success mb-4"></i>

                <h4>Create (The Lotus)</h4>

                <p>
                    We plant the seeds of talent through ethical recruitment,
                    ensuring every organization begins with a strong
                    foundation of high-potential professionals.
                </p>

            </div>

        </div>

        <!-- Sustain -->

        <div class="col-lg-4">

            <div class="text-center border rounded-4 p-4 h-100">

                <i class="fas fa-fire fa-3x text-danger mb-4"></i>

                <h4>Sustain (The Fire)</h4>

                <p>
                    We nurture the internal strength of organizations
                    through leadership development,
                    behavioural training,
                    counselling and continuous capability building.
                </p>

            </div>

        </div>

        <!-- Transform -->

        <div class="col-lg-4">

            <div class="text-center border rounded-4 p-4 h-100">

                <i class="fas fa-landmark fa-3x text-primary mb-4"></i>

                <h4>Transform (The Trishul)</h4>

                <p>
                    Strategic HR advisory helps organizations
                    overcome operational challenges,
                    align business objectives and
                    build sustainable long-term growth.
                </p>

            </div>

        </div>

    </div>

</div>


<!-- =========================
Contact Form
========================= -->

<div class="container py-5" id="home-enquiry-form">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7 wow fadeInUp" data-wow-delay=".5s">

            <div class="bg-white rounded-4 shadow-lg border p-5">

                <div class="text-center mb-4">

                    <h3 class="fw-bold">

                        Request a Free Consultation

                    </h3>

                    <p class="text-muted">

                        Fill in the form below and our HR experts will contact you shortly.

                    </p>

                </div>

                @if(session('success'))

                    <div class="alert alert-success alert-dismissible fade show">

                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>

                    </div>

                @endif

                <form action="{{ route('enquiry.store') }}" method="POST">

                    @csrf

                    <div class="row">

                        <!-- Full Name -->

                        <div class="col-md-6 mb-3">

                            <input
                                type="text"
                                name="name"
                                class="form-control py-3 @error('name') is-invalid @enderror"
                                placeholder="Full Name *"
                                value="{{ old('name') }}">

                            @error('name')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <!-- Company -->

                        <div class="col-md-6 mb-3">

                            <input
                                type="text"
                                name="company"
                                class="form-control py-3 @error('company') is-invalid @enderror"
                                placeholder="Company Name"
                                value="{{ old('company') }}">

                            @error('company')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                    <div class="row">

                        <!-- Email -->

                        <div class="col-md-6 mb-3">

                            <input
                                type="email"
                                name="email"
                                class="form-control py-3 @error('email') is-invalid @enderror"
                                placeholder="Email Address *"
                                value="{{ old('email') }}">

                            @error('email')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <!-- Phone -->

                        <div class="col-md-6 mb-3">

                            <input
                                type="text"
                                name="phone"
                                class="form-control py-3 @error('phone') is-invalid @enderror"
                                placeholder="Phone Number *"
                                value="{{ old('phone') }}">

                            @error('phone')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                    <!-- Service -->

                    <div class="mb-3">

                        <select
                            name="service"
                            class="form-select py-3 @error('service') is-invalid @enderror">

                            <option value="">Select Service *</option>

                            <option value="Recruitment & Placement" {{ old('service')=='Recruitment & Placement' ? 'selected' : '' }}>
                                Recruitment & Placement
                            </option>

                            <option value="Behavioural & Soft Skills Training" {{ old('service')=='Behavioural & Soft Skills Training' ? 'selected' : '' }}>
                                Behavioural & Soft Skills Training
                            </option>

                            <option value="MSME Advisory" {{ old('service')=='MSME Advisory' ? 'selected' : '' }}>
                                MSME Advisory
                            </option>

                            <option value="HR Compliance" {{ old('service')=='HR Compliance' ? 'selected' : '' }}>
                                HR Compliance
                            </option>

                            <option value="Virtual CHRO" {{ old('service')=='Virtual CHRO' ? 'selected' : '' }}>
                                Virtual CHRO
                            </option>

                        </select>

                        @error('service')

                            <div class="invalid-feedback d-block">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <!-- Message -->

                    <div class="mb-4">

                        <textarea
                            name="message"
                            rows="6"
                            class="form-control @error('message') is-invalid @enderror"
                            placeholder="Tell us about your requirement...">{{ old('message') }}</textarea>

                        @error('message')

                            <div class="invalid-feedback d-block">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="text-center">

                        <button
                            type="submit"
                            class="btn btn-primary btn-lg rounded-pill px-5 py-3">

                            <i class="fas fa-paper-plane me-2"></i>

                            Send Enquiry

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- =========================
Contact End
========================= -->

<!-- =========================
     CTA Start
========================= -->

<div class="container-fluid bg-primary py-5">

    <div class="container text-center text-white">

        <h1 class="display-5 fw-bold mb-4">

            Ready to Build a High-Performing Workforce?

        </h1>

        <p class="lead mb-4">

            Whether you're hiring your first employee or scaling your business,
            BVM People Consulting is here to help with recruitment,
            HR consulting, corporate training and strategic advisory.

        </p>

       

        <a href="{{ route('services') }}"
           class="btn btn-outline-light btn-lg rounded-pill px-5">

            Explore Services

        </a>

    </div>

</div>
<br><br>
<!-- =========================
     CTA End
========================= -->








<!-- WhatsApp -->

<a href="https://wa.me/919158892345"
   target="_blank"
   class="btn btn-success rounded-circle position-fixed"
   style="bottom:90px;right:25px;width:60px;height:60px;z-index:999;">

<i class="fab fa-whatsapp fa-2x mt-2"></i>

</a>




<!-- Back To Top -->

<a href="#"
class="btn btn-primary rounded-circle back-to-top">

<i class="fa fa-arrow-up"></i>

</a>




        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
        <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
        <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
        <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

        <!-- Template Javascript -->
        <script src="{{ asset('js/main.js') }}"></script>

@if(session('success') || $errors->any())
<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        const target = document.getElementById("home-enquiry-form");
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }
    }, 500);
});
</script>
@endif

@endsection

