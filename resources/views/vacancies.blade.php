@extends('layouts.app')

@section('title','Current Vacancies')

@section('content')

@include('partials.page-banner', [
    'title' => 'Current Vacancies',
    'subtitle' => 'Explore Career Opportunities And Find The Right Role For Your Future'
])








<!-- ===========================
Introduction
=========================== -->

<div class="container py-5">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="{{ asset('img/vacancy.jpg') }}"
class="img-fluid rounded shadow"
alt="Career Opportunities">

</div>

<div class="col-lg-6">

<h5 class="text-primary">

CAREER OPPORTUNITIES

</h5>

<h2 class="display-5 fw-bold mb-4">

Connecting Great Talent With Great Companies

</h2>

<p>

At <strong>BVM People Consulting</strong>,
we partner with organizations across
multiple industries to identify,
recruit and place exceptional talent.

</p>

<p>

Whether you're an experienced professional,
a fresh graduate or someone looking for
the next career opportunity,
we're here to help you find the right role.

</p>

<p>

Browse our latest vacancies below
and apply through our Candidate
Information Form (CIF).

</p>

<a href="{{ route('resume') }}#resume-form"
class="btn btn-primary rounded-pill px-5 py-3">

Submit Resume

</a>

</div>

</div>

</div>








<!-- ==========================================
Recruitment Process Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">

            Recruitment Process

        </h5>

        <h2 class="display-5 fw-bold">

            Our Hiring Journey

        </h2>

        <p class="text-muted">

            We ensure every candidate experiences a transparent,
            professional and efficient recruitment process.

        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-3">

            <div class="text-center">

                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width:90px;height:90px;font-size:28px;">

                    1

                </div>

                <h4>

                    Apply

                </h4>

                <p>

                    Submit your resume through our Candidate Information Form.

                </p>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="text-center">

                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width:90px;height:90px;font-size:28px;">

                    2

                </div>

                <h4>

                    Screening

                </h4>

                <p>

                    Our HR consultants evaluate your profile and shortlist suitable opportunities.

                </p>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="text-center">

                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width:90px;height:90px;font-size:28px;">

                    3

                </div>

                <h4>

                    Interview

                </h4>

                <p>

                    Attend interviews with our client organizations after profile selection.

                </p>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="text-center">

                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width:90px;height:90px;font-size:28px;">

                    4

                </div>

                <h4>

                    Get Hired

                </h4>

                <p>

                    Receive your offer, complete onboarding and begin your new career.

                </p>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Why Register With BVM
========================================== -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-primary">

Why Choose BVM?

</h5>

<h2 class="display-5 fw-bold">

Benefits for Job Seekers

</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-user-check fa-3x text-primary mb-4"></i>

<h4>

Verified Opportunities

</h4>

<p>

We connect candidates with genuine openings from trusted employers across multiple industries.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-handshake fa-3x text-primary mb-4"></i>

<h4>

Career Guidance

</h4>

<p>

Receive support throughout the hiring process including profile review and interview guidance.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-chart-line fa-3x text-primary mb-4"></i>

<h4>

Long-Term Growth

</h4>

<p>

We aim to match candidates with opportunities that support long-term career development.

</p>

</div>

</div>

</div>

</div>

</div>





<!-- ==========================================
Job Categories
========================================== -->

<div class="container py-5">

<div class="text-center mb-5">

<h5 class="text-primary">

Job Categories

</h5>

<h2 class="display-5 fw-bold">

Explore Opportunities Across Industries

</h2>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="border rounded text-center p-4 h-100">

<i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>

<h5>IT & Technology</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="border rounded text-center p-4 h-100">

<i class="fas fa-industry fa-3x text-primary mb-3"></i>

<h5>Manufacturing</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="border rounded text-center p-4 h-100">

<i class="fas fa-user-md fa-3x text-primary mb-3"></i>

<h5>Healthcare</h5>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="border rounded text-center p-4 h-100">

<i class="fas fa-building fa-3x text-primary mb-3"></i>

<h5>Corporate & MSMEs</h5>

</div>

</div>

</div>

</div>



<!-- ==========================================
Frequently Asked Questions
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">

            Frequently Asked Questions

        </h5>

        <h2 class="display-5 fw-bold">

            Candidate FAQs

        </h2>

    </div>

    <div class="accordion" id="vacancyFaq">

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#vacancy1">

                    Is there any registration fee?

                </button>

            </h2>

            <div id="vacancy1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#vacancyFaq">

                <div class="accordion-body">

                    No. Candidates can submit their profile for available opportunities. Any recruitment process will be communicated transparently.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#vacancy2">

                    Can freshers apply?

                </button>

            </h2>

            <div id="vacancy2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#vacancyFaq">

                <div class="accordion-body">

                    Yes. Freshers can apply for eligible positions. Experienced professionals are also encouraged to register.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#vacancy3">

                    How will I know if I'm shortlisted?

                </button>

            </h2>

            <div id="vacancy3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#vacancyFaq">

                <div class="accordion-body">

                    Our recruitment team will contact shortlisted candidates by phone or email regarding the next steps.

                </div>

            </div>

        </div>



        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#vacancy4">

                    Can I apply for more than one job?

                </button>

            </h2>

            <div id="vacancy4"
                 class="accordion-collapse collapse"
                 data-bs-parent="#vacancyFaq">

                <div class="accordion-body">

                    Yes. If your profile matches multiple opportunities, you may be considered for more than one suitable position.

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
