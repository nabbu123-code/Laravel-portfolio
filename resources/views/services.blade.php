@extends('layouts.app')

@section('title','Our Services')

@section('content')

@include('partials.page-banner', [
    'title' => 'Our Services',
    'subtitle' => 'Comprehensive HR, Recruitment, Training & Business Consulting Solutions'
])






<!-- =========================
Introduction Start
========================= -->

<div class="container py-5">

    <div class="row align-items-center">

        <div class="col-lg-6 wow fadeInLeft">

            <img src="{{ asset('img/service.jpg') }}"
                 class="img-fluid rounded shadow"
                 alt="BVM Services">

        </div>

        <div class="col-lg-6 wow fadeInRight">

            <h5 class="text-primary">

                OUR SERVICES

            </h5>

            <h2 class="display-5 fw-bold mb-4">

                Strategic HR Solutions
                That Drive Business Growth

            </h2>

            <p>

                At <strong>BVM People Consulting</strong>,
                we help organizations build high-performing
                teams through innovative HR consulting,
                recruitment, learning & development,
                compliance management and strategic advisory.

            </p>

            <p>

                Our customized HR services are designed
                for startups, MSMEs and growing enterprises
                seeking professional HR support without the
                cost of maintaining a full in-house HR team.

            </p>

            <a href="{{ route('contact') }}"
               class="btn btn-primary rounded-pill px-5 py-3">

                Request Consultation

            </a>

        </div>

    </div>

</div>





<!-- =========================
Services Overview
========================= -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-primary">

What We Offer

</h5>

<h2 class="display-5 fw-bold">

Comprehensive HR & Business Solutions

</h2>

<p class="text-muted">

Helping businesses recruit, develop,
manage and retain exceptional talent.

</p>

</div>

<div class="row g-4">

<!-- Card 1 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-users fa-3x text-primary mb-4"></i>

<h4>

Behavioural &
Soft Skills Trainings

</h4>

<p>

Corporate training programs designed
to improve communication,
leadership and workplace performance.

</p>

</div>

</div>

</div>

<!-- Card 2 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-user-tie fa-3x text-primary mb-4"></i>

<h4>

Recruitment &
Placement Services

</h4>

<p>

Executive search,
recruitment,
staffing and onboarding
solutions.

</p>

</div>

</div>

</div>

<!-- Card 3 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-chart-line fa-3x text-primary mb-4"></i>

<h4>

Management
Consultancy

</h4>

<p>

Helping organizations improve
operations, workforce planning
and business performance.

</p>

</div>

</div>

</div>

<!-- Card 4 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-comments fa-3x text-primary mb-4"></i>

<h4>

Personal &
Career Counselling

</h4>

<p>

Career guidance,
professional counselling
and employee development.

</p>

</div>

</div>

</div>

<!-- Card 5 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-building fa-3x text-primary mb-4"></i>

<h4>

MSME
Advisory

</h4>

<p>

Business-focused HR advisory
for startups and MSMEs
to support sustainable growth.

</p>

</div>

</div>

</div>

<!-- Card 6 -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-briefcase fa-3x text-primary mb-4"></i>

<h4>

A-la-carte
HR Services

</h4>

<p>

Onboarding,
Performance Management,
L&D,
Exit Management
and customized HR solutions.

</p>

</div>

</div>

</div>

</div>

</div>

</div>

<!-- ==========================================
Detailed Services Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">

            Professional HR Solutions

        </h5>

        <h2 class="display-5 fw-bold">

            Services Tailored For Every Business

        </h2>

        <p class="text-muted">

            Every organization is unique. We customize our HR services
            according to your workforce, business goals and growth stage.

        </p>

    </div>

    <div class="row g-4">

        <!-- Recruitment -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-user-check fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        Recruitment & Executive Search

                    </h4>

                    <p>

                        We identify, evaluate and recruit qualified
                        professionals who align with your company's
                        culture and long-term business objectives.

                    </p>

                </div>

            </div>

        </div>

        <!-- Training -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-chalkboard-teacher fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        Corporate Training

                    </h4>

                    <p>

                        Interactive behavioural,
                        leadership and soft-skills
                        programs that improve employee
                        performance and productivity.

                    </p>

                </div>

            </div>

        </div>

        <!-- HR Compliance -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-file-contract fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        Payroll & HR Compliance

                    </h4>

                    <p>

                        Ensure statutory compliance,
                        documentation, payroll processes
                        and HR policies are managed
                        efficiently.

                    </p>

                </div>

            </div>

        </div>

        <!-- Counselling -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-heart fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        Employee Counselling

                    </h4>

                    <p>

                        Professional counselling that
                        supports employee wellbeing,
                        workplace relationships and
                        career growth.

                    </p>

                </div>

            </div>

        </div>

        <!-- MSME -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-building fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        MSME Advisory

                    </h4>

                    <p>

                        Practical HR and business
                        advisory services helping
                        MSMEs build scalable,
                        compliant organizations.

                    </p>

                </div>

            </div>

        </div>

        <!-- Virtual CHRO -->

        <div class="col-lg-6">

            <div class="d-flex bg-white shadow rounded p-4 h-100">

                <div class="me-4">

                    <i class="fas fa-briefcase fa-3x text-primary"></i>

                </div>

                <div>

                    <h4>

                        Virtual / Fractional CHRO

                    </h4>

                    <p>

                        Access experienced HR leadership
                        without hiring a full-time Chief
                        Human Resources Officer.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Detailed Services End -->





<!-- ==========================================
Why Choose BVM
========================================== -->

<div class="container-fluid bg-light py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-primary">

                Why Choose Us

            </h5>

            <h2 class="display-5 fw-bold">

                Your Trusted HR Growth Partner

            </h2>

        </div>

        <div class="row g-4">

            <div class="col-lg-3">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-users fa-3x text-primary mb-4"></i>

                    <h4>

                        People First

                    </h4>

                    <p>

                        Every HR strategy is designed around
                        people, culture and business growth.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-award fa-3x text-primary mb-4"></i>

                    <h4>

                        Experienced Experts

                    </h4>

                    <p>

                        HR professionals with practical
                        recruitment and advisory experience.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-lightbulb fa-3x text-primary mb-4"></i>

                    <h4>

                        Innovative Solutions

                    </h4>

                    <p>

                        Modern HR systems combined with
                        traditional people-first values.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-handshake fa-3x text-primary mb-4"></i>

                    <h4>

                        Long-Term Partnership

                    </h4>

                    <p>

                        We become an extension of your
                        organization for sustainable success.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
Industries We Serve Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">
            Industries We Serve
        </h5>

        <h2 class="display-5 fw-bold">
            HR Solutions Across Diverse Industries
        </h2>

        <p class="text-muted">
            Our expertise enables us to support businesses across
            multiple industries with customized HR strategies.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                <h5>IT & Technology</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-industry fa-3x text-primary mb-3"></i>
                <h5>Manufacturing</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                <h5>Healthcare</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-store fa-3x text-primary mb-3"></i>
                <h5>Retail & E-Commerce</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                <h5>Education</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-building fa-3x text-primary mb-3"></i>
                <h5>Startups & MSMEs</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-hotel fa-3x text-primary mb-3"></i>
                <h5>Hospitality</h5>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="text-center bg-light rounded shadow p-4 h-100">
                <i class="fas fa-ellipsis-h fa-3x text-primary mb-3"></i>
                <h5>Many More</h5>
            </div>
        </div>

    </div>

</div>

<!-- Industries End -->





<!-- ==========================================
Our Process Start
========================================== -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-primary">

Our Process

</h5>

<h2 class="display-5 fw-bold">

How We Work

</h2>

</div>

<div class="row">

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

1

</div>

<h4>

Understand

</h4>

<p>

We understand your business,
culture and workforce challenges.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

2

</div>

<h4>

Plan

</h4>

<p>

Our HR experts create a customized
strategy aligned with your goals.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

3

</div>

<h4>

Implement

</h4>

<p>

We execute recruitment,
training and HR initiatives
efficiently.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

4

</div>

<h4>

Grow

</h4>

<p>

Continuous support helps
your organization grow
with confidence.

</p>

</div>

</div>

</div>

</div>

</div>





<!-- ==========================================
Statistics
========================================== -->

<div class="container py-5">

    <div class="row justify-content-center text-center g-4">

        <!-- Compliance -->

        <div class="col-lg-5 col-md-6">

            <div class="p-4 rounded-4 shadow bg-white h-100">

                <h1 class="display-4 text-primary fw-bold">
                    100%
                </h1>

                <h5 class="fw-bold">
                    Compliance Support
                </h5>

                <p class="text-muted mb-0">
                    Helping businesses stay fully compliant with confidence and industry best practices.
                </p>

            </div>

        </div>

        <!-- HR Partner -->

        <div class="col-lg-5 col-md-6">

            <div class="p-4 rounded-4 shadow bg-white h-100">

                <h1 class="display-4 text-primary fw-bold">
                    Trusted
                </h1>

                <h5 class="fw-bold">
                    HR Consulting Partner
                </h5>

                <p class="text-muted mb-0">
                    Supporting startups, MSMEs, and growing organizations with strategic HR solutions.
                </p>

            </div>

        </div>

    </div>

</div>


<!-- ==========================================
CTA
========================================== -->

<div class="container-fluid bg-primary py-5">

<div class="container text-center text-white">

<h2 class="display-5 fw-bold mb-4">

Looking for the Right HR Partner?

</h2>

<p class="lead mb-5">

Whether you need recruitment,
training, HR compliance or strategic
consulting, our experts are ready
to help your business succeed.

</p>

<a href="{{ route('contact') }}"
class="btn btn-light btn-lg rounded-pill px-5 me-3">

Book Consultation

</a>

<a href="{{ route('contact') }}"
class="btn btn-outline-light btn-lg rounded-pill px-5">

Get In Touch

</a>

</div>

</div>

<!-- ==========================================
Frequently Asked Questions Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        
        <h2 class="display-5 fw-bold">
            Frequently Asked Questions
        </h2>

        <p class="text-muted">
            Find answers to common questions about our HR consulting services.
        </p>

    </div>

    <div class="accordion" id="serviceFaq">

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqOne">

                    Which businesses can benefit from BVM People Consulting?

                </button>

            </h2>

            <div id="faqOne"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#serviceFaq">

                <div class="accordion-body">

                    We work with startups, MSMEs, growing enterprises and
                    established organizations seeking professional HR support,
                    recruitment and business advisory services.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqTwo">

                    Do you provide customized HR solutions?

                </button>

            </h2>

            <div id="faqTwo"
                 class="accordion-collapse collapse"
                 data-bs-parent="#serviceFaq">

                <div class="accordion-body">

                    Yes. Every organization has different requirements.
                    Our services are fully customized according to your
                    business goals and workforce needs.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqThree">

                    Can you help with recruitment for specialized roles?

                </button>

            </h2>

            <div id="faqThree"
                 class="accordion-collapse collapse"
                 data-bs-parent="#serviceFaq">

                <div class="accordion-body">

                    Absolutely. We provide executive search,
                    recruitment and placement services for entry-level,
                    mid-level and leadership positions.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqFour">

                    Do you provide corporate training programs?

                </button>

            </h2>

            <div id="faqFour"
                 class="accordion-collapse collapse"
                 data-bs-parent="#serviceFaq">

                <div class="accordion-body">

                    Yes. We conduct Behavioural Skills,
                    Leadership Development,
                    Soft Skills,
                    Communication Skills,
                    Team Building and Employee Engagement programs.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqFive">

                    How do I get started?

                </button>

            </h2>

            <div id="faqFive"
                 class="accordion-collapse collapse"
                 data-bs-parent="#serviceFaq">

                <div class="accordion-body">

                    Simply contact us through our website,
                    email or phone. We'll understand your
                    requirements and recommend the best HR solution
                    for your organization.

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Final CTA
========================================== -->

<div class="container py-5">

    <div class="bg-light rounded-4 shadow p-5 text-center">

        <h2 class="display-5 fw-bold mb-3">

            Your Next Career Opportunity Starts Here

        </h2>

        <p class="text-muted mb-4">

            At <strong>BVM People Consulting</strong>, we don't just help
            companies hire talented professionals—we help individuals build
            meaningful and successful careers. Register your profile today
            and let us connect you with the right opportunity.

        </p>

        <a href="{{ route('resume') }}#resume-form"
           class="btn btn-primary rounded-pill px-5 py-3 me-3">

            <i class="fas fa-paper-plane me-2"></i>

            Submit Resume

        </a>

        <a href="{{ route('contact') }}"
           class="btn btn-outline-primary rounded-pill px-5 py-3">

            <i class="fas fa-phone me-2"></i>

            Contact Us

        </a>

    </div>

</div>
@endsection
