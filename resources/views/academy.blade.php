@extends('layouts.app')

@section('title','BVM Academy')

@section('content')

@include('partials.page-banner', [
    'title' => 'BVM Academy',
    'subtitle' => 'Developing Skills, Leadership & Professional Excellence Through Learning'
])





<!-- ===========================
Academy Intro
=========================== -->

<div class="container py-5">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="{{ asset('img/academy.jpg') }}"
class="img-fluid rounded shadow"
alt="Academy">

</div>

<div class="col-lg-6">

<h5 class="text-primary">

BVM Academy

</h5>

<h2 class="display-5 fw-bold mb-4">

Empowering People Through Learning

</h2>

<p>

BVM Academy is the learning and development
initiative of BVM People Consulting,
created to empower students,
professionals and organizations
through industry-focused training.

</p>

<p>

Our programs are designed to bridge
the gap between academic knowledge
and workplace expectations,
helping individuals become
confident professionals.

</p>

<p>

Whether you're a fresher,
working professional,
team leader or organization,
our practical learning approach
helps you stay ahead.

</p>

<a href="{{ route('contact') }}"
class="btn btn-primary rounded-pill px-5 py-3">

Enroll Now

</a>

</div>

</div>

</div>







<!-- ===========================
Training Programs
=========================== -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-primary">

Programs

</h5>

<h2 class="display-5 fw-bold">

Professional Learning Programs

</h2>

<p class="text-muted">

Designed for students,
employees and organizations.

</p>

</div>

<div class="row g-4">

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-comments fa-3x text-primary mb-4"></i>

<h4>

Behavioural Skills

</h4>

<p>

Improve communication,
confidence,
teamwork and workplace behaviour.

</p>

</div>

</div>

</div>

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-user-tie fa-3x text-primary mb-4"></i>

<h4>

Leadership Development

</h4>

<p>

Develop future leaders
through practical
leadership training.

</p>

</div>

</div>

</div>

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-handshake fa-3x text-primary mb-4"></i>

<h4>

Corporate Soft Skills

</h4>

<p>

Professional etiquette,
communication,
presentation
and customer interaction.

</p>

</div>

</div>

</div>

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-users fa-3x text-primary mb-4"></i>

<h4>

Team Building

</h4>

<p>

Interactive workshops
to improve collaboration
and workplace engagement.

</p>

</div>

</div>

</div>

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-chart-line fa-3x text-primary mb-4"></i>

<h4>

Performance Coaching

</h4>

<p>

Improve productivity,
goal setting
and professional growth.

</p>

</div>

</div>

</div>

<!-- Program -->

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center p-5">

<i class="fas fa-graduation-cap fa-3x text-primary mb-4"></i>

<h4>

Campus to Corporate

</h4>

<p>

Helping students
become industry-ready
professionals.

</p>

</div>

</div>

</div>

</div>

</div>

</div>

<!-- ==========================================
Learning Methodology Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">

            Our Learning Methodology

        </h5>

        <h2 class="display-5 fw-bold">

            Learn • Practice • Transform

        </h2>

        <p class="text-muted">

            Every training program is practical,
            interactive and focused on real workplace challenges.

        </p>

    </div>

    <div class="row g-4">

        <!-- Step 1 -->

        <div class="col-lg-3">

            <div class="bg-light rounded shadow text-center p-4 h-100">

                <div class="display-5 text-primary fw-bold mb-3">

                    01

                </div>

                <h4>

                    Learn

                </h4>

                <p>

                    Industry-oriented sessions
                    conducted by experienced HR
                    professionals and trainers.

                </p>

            </div>

        </div>

        <!-- Step 2 -->

        <div class="col-lg-3">

            <div class="bg-light rounded shadow text-center p-4 h-100">

                <div class="display-5 text-primary fw-bold mb-3">

                    02

                </div>

                <h4>

                    Practice

                </h4>

                <p>

                    Real-life case studies,
                    role plays,
                    activities and simulations
                    to build confidence.

                </p>

            </div>

        </div>

        <!-- Step 3 -->

        <div class="col-lg-3">

            <div class="bg-light rounded shadow text-center p-4 h-100">

                <div class="display-5 text-primary fw-bold mb-3">

                    03

                </div>

                <h4>

                    Improve

                </h4>

                <p>

                    Personalized feedback,
                    mentoring and continuous
                    skill enhancement.

                </p>

            </div>

        </div>

        <!-- Step 4 -->

        <div class="col-lg-3">

            <div class="bg-light rounded shadow text-center p-4 h-100">

                <div class="display-5 text-primary fw-bold mb-3">

                    04

                </div>

                <h4>

                    Grow

                </h4>

                <p>

                    Apply your new skills
                    confidently in your
                    professional career.

                </p>

            </div>

        </div>

    </div>

</div>

<!-- Learning Methodology End -->





<!-- ==========================================
Why Choose BVM Academy
========================================== -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-primary">

Why Choose Us

</h5>

<h2 class="display-5 fw-bold">

Why Professionals Choose BVM Academy

</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-user-graduate fa-3x text-primary mb-4"></i>

<h4>

Industry Experts

</h4>

<p>

Learn directly from experienced
HR professionals and corporate
trainers with practical knowledge.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-briefcase fa-3x text-primary mb-4"></i>

<h4>

Practical Training

</h4>

<p>

Every program includes
case studies,
activities,
presentations
and workplace scenarios.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-certificate fa-3x text-primary mb-4"></i>

<h4>

Professional Development

</h4>

<p>

Develop confidence,
leadership,
communication
and workplace excellence.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-users fa-3x text-primary mb-4"></i>

<h4>

Corporate Programs

</h4>

<p>

Customized training programs
for startups,
MSMEs and corporate organizations.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-lightbulb fa-3x text-primary mb-4"></i>

<h4>

Interactive Learning

</h4>

<p>

Hands-on workshops
that encourage participation,
innovation and collaboration.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="bg-white rounded shadow p-5 text-center h-100">

<i class="fas fa-chart-line fa-3x text-primary mb-4"></i>

<h4>

Career Growth

</h4>

<p>

Enhance your employability,
leadership potential
and professional performance.

</p>

</div>

</div>

</div>

</div>

</div>







<!-- ==========================================
Course Categories Start
========================================== -->

<div class="container-fluid bg-light py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-primary">

                Course Categories

            </h5>

            <h2 class="display-5 fw-bold">

                Learning Programs Designed For Every Stage

            </h2>

            <p class="text-muted">

                Whether you're a student, working professional or business owner,
                BVM Academy has programs designed to help you succeed.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-user-graduate fa-3x text-primary mb-4"></i>

                    <h4>

                        Students

                    </h4>

                    <p>

                        Campus to Corporate,
                        Interview Skills,
                        Resume Building,
                        Career Guidance.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-user-tie fa-3x text-primary mb-4"></i>

                    <h4>

                        Professionals

                    </h4>

                    <p>

                        Leadership,
                        Communication,
                        Emotional Intelligence,
                        Workplace Excellence.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-users fa-3x text-primary mb-4"></i>

                    <h4>

                        Corporate Teams

                    </h4>

                    <p>

                        Team Building,
                        Employee Engagement,
                        HR Workshops,
                        Behavioural Training.

                    </p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded shadow p-4 text-center h-100">

                    <i class="fas fa-building fa-3x text-primary mb-4"></i>

                    <h4>

                        Business Leaders

                    </h4>

                    <p>

                        HR Strategy,
                        Compliance,
                        Leadership Coaching,
                        Organizational Development.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Training Modes
========================================== -->

<div class="container py-5">

<div class="text-center mb-5">

<h5 class="text-primary">

Training Modes

</h5>

<h2 class="display-5 fw-bold">

Flexible Learning Options

</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="border rounded shadow p-5 text-center h-100">

<i class="fas fa-laptop fa-3x text-primary mb-4"></i>

<h4>

Online Training

</h4>

<p>

Interactive virtual sessions
accessible from anywhere,
supported by practical assignments
and live discussions.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="border rounded shadow p-5 text-center h-100">

<i class="fas fa-school fa-3x text-primary mb-4"></i>

<h4>

Classroom Training

</h4>

<p>

Instructor-led learning with
hands-on activities,
group discussions
and role-play exercises.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="border rounded shadow p-5 text-center h-100">

<i class="fas fa-building fa-3x text-primary mb-4"></i>

<h4>

Corporate Workshops

</h4>

<p>

Customized on-site and off-site
training programs designed
specifically for organizations.

</p>

</div>

</div>

</div>

</div>





<!-- ==========================================
Certification
========================================== -->

<div class="container-fluid bg-primary py-5">

<div class="container text-center text-white">

<i class="fas fa-award fa-4x mb-4"></i>

<h2 class="display-5 fw-bold mb-4">

Certificate of Participation

</h2>

<p class="lead">

Participants successfully completing
our training programs receive
a Certificate of Participation
from BVM Academy,
recognizing their commitment
to professional development.

</p>

</div>

</div>





<!-- ==========================================
Student Benefits
========================================== -->

<div class="container py-5">

<div class="text-center mb-5">

<h5 class="text-primary">

Benefits

</h5>

<h2 class="display-5 fw-bold">

Why Join BVM Academy?

</h2>

</div>

<div class="row g-4">

<div class="col-lg-6">

<ul class="list-group list-group-flush shadow">

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Experienced Corporate Trainers

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Real Industry Case Studies

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Interactive Learning Sessions

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Career Guidance & Mentoring

</li>

</ul>

</div>

<div class="col-lg-6">

<ul class="list-group list-group-flush shadow">

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Corporate Exposure

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Leadership Development

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Professional Networking

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Continuous Learning Support

</li>

</ul>

</div>

</div>

</div>

<!-- ==========================================
Frequently Asked Questions Start
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary">
            Frequently Asked Questions
        </h5>

        <h2 class="display-5 fw-bold">
            Everything You Need To Know
        </h2>

        <p class="text-muted">
            Have questions about our training programs? Here are some quick answers.
        </p>

    </div>

    <div class="accordion" id="academyFaq">

        <!-- FAQ 1 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#academyFaq1">

                    Who can join BVM Academy?

                </button>

            </h2>

            <div id="academyFaq1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#academyFaq">

                <div class="accordion-body">

                    Students, fresh graduates, working professionals,
                    managers, business owners and corporate teams can
                    participate in our learning programs.

                </div>

            </div>

        </div>

        <!-- FAQ 2 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#academyFaq2">

                    Are the training programs available online?

                </button>

            </h2>

            <div id="academyFaq2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#academyFaq">

                <div class="accordion-body">

                    Yes. We offer Online,
                    Classroom and Corporate
                    training programs based on
                    client requirements.

                </div>

            </div>

        </div>

        <!-- FAQ 3 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#academyFaq3">

                    Do participants receive a certificate?

                </button>

            </h2>

            <div id="academyFaq3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#academyFaq">

                <div class="accordion-body">

                    Yes. Participants who successfully
                    complete the training receive
                    a Certificate of Participation
                    from BVM Academy.

                </div>

            </div>

        </div>

        <!-- FAQ 4 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#academyFaq4">

                    Can organizations request customized training?

                </button>

            </h2>

            <div id="academyFaq4"
                 class="accordion-collapse collapse"
                 data-bs-parent="#academyFaq">

                <div class="accordion-body">

                    Absolutely.
                    Every corporate program is
                    customized according to the
                    organization's learning objectives.

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Final CTA
========================================== -->

<div class="container-fluid bg-primary py-5">

    <div class="container text-center text-white">

        <h2 class="display-4 fw-bold mb-4">

            Ready To Transform Your Skills?

        </h2>

        <p class="lead mb-4">

            Join BVM Academy and learn from experienced HR professionals
            through practical, industry-oriented training programs designed
            to help you grow personally and professionally.

        </p>

        <a href="{{ route('contact') }}"
           class="btn btn-light btn-lg rounded-pill px-5 me-3">

            Enroll Today

        </a>

        <a href="{{ route('services') }}"
           class="btn btn-outline-light btn-lg rounded-pill px-5">

            Explore Services

        </a>

    </div>

</div>





<!-- ==========================================
Contact Banner
========================================== -->

<div class="container py-5">

    <div class="row">

        <div class="col-lg-12">

            <div class="bg-light rounded shadow p-5 text-center">

                <h2 class="fw-bold mb-4">

                    Need Help Choosing The Right Program?

                </h2>

                <p class="lead">

                    Our team will help you select the most suitable
                    training program based on your career goals,
                    professional development needs or organizational
                    learning requirements.

                </p>

                <div class="mt-4">

                    <a href="{{ route('contact') }}"
                       class="btn btn-primary rounded-pill px-5 py-3 me-3">

                        Contact Us

                    </a>

                    <a href="tel:+919158892345"
                       class="btn btn-outline-primary rounded-pill px-5 py-3">

                        Call Now

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
