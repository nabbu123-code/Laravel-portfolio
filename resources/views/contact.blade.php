@extends('layouts.app')

@section('title','Contact Us')

@section('content')

@include('partials.page-banner', [
    'title' => 'Contact Us',
    'subtitle' => 'Building Stronger Businesses Through Strategic HR Solutions'
])





<!-- ==========================================
Contact Intro
========================================== -->

<div class="container py-5" id="consultation-form">

<div class="row align-items-center">

<div class="col-lg-6">

<h5 class="text-primary">

Let's Connect

</h5>

<h2 class="display-5 fw-bold mb-4">

We're Here To Help Your Business Grow

</h2>

<p>

Whether you're looking for recruitment,
HR consulting, corporate training,
MSME advisory or strategic HR support,
our team is ready to assist you.

</p>

<p>

Reach out today to discuss your
business requirements and discover
how BVM People Consulting can become
your trusted HR partner.

</p>

</div>

<div class="col-lg-6">

<img src="{{ asset('img/contact.jpg') }}"
class="img-fluid rounded shadow"
alt="Contact">

</div>

</div>

</div>





<!-- ==========================================
Contact Information
========================================== -->

<div class="container-fluid bg-light py-5">

<div class="container">

<div class="row g-4">

<!-- Phone -->

<div class="col-lg-3">

<div class="bg-white rounded shadow text-center p-5 h-100">

<i class="fas fa-phone fa-3x text-primary mb-4"></i>

<h4>

Call Us

</h4>

<p>

+91 91588 92345

</p>

</div>

</div>





<!-- Email -->

<div class="col-lg-3">

<div class="bg-white rounded shadow text-center p-5 h-100">

<i class="fas fa-envelope fa-3x text-primary mb-4"></i>

<h4>

Email

</h4>

<p>

careers@bvmconsulting.in

</p>

</div>

</div>





<!-- Address -->

<div class="col-lg-3">

<div class="bg-white rounded shadow text-center p-5 h-100">

<i class="fas fa-location-dot fa-3x text-primary mb-4"></i>

<h4>

Office

</h4>

<p>

Pimple Saudagar

Pune, Maharashtra

</p>

</div>

</div>





<!-- Website -->

<div class="col-lg-3">

<div class="bg-white rounded shadow text-center p-5 h-100">

<i class="fas fa-globe fa-3x text-primary mb-4"></i>

<h4>

Website

</h4>

<p>

www.bvmconsulting.in

</p>

</div>

</div>

</div>

</div>

</div>

<div class="text-center mb-5">

    <img src="{{ asset('img/founder.jpg') }}"
         class="rounded-circle shadow"
         width="180"
         alt="Founder">

    <h3 class="mt-4">

        Speak Directly With Our HR Expert

    </h3>

    <p class="text-muted">

        Schedule your consultation with our Strategic HR Leader.

    </p>

</div>

<!-- ==========================================
Contact Form Start
========================================== -->

<div class="container py-5" id="contact-form-section">

<div class="row g-5">

<div class="col-lg-7">

<div class="bg-white rounded shadow p-5">

<h3 class="mb-4">

Send Us A Message

</h3>

<p class="text-muted mb-4">

Have a question or looking for HR support?
Fill out the form below and our team will get back to you.

</p>
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form id="contact-form"
      action="{{ route('contact.store') }}"
      method="POST">

    @csrf

    <div class="row">

        <!-- Full Name -->
        <div class="col-md-6 mb-4">

            <label class="form-label">
                Full Name *
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Enter Full Name">

            @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Email -->
        <div class="col-md-6 mb-4">

            <label class="form-label">
                Email Address *
            </label>

            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Enter Email Address">

            @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Phone -->
        <div class="col-md-6 mb-4">

            <label class="form-label">
                Mobile Number *
            </label>

            <input type="text"
                   name="phone"
                   value="{{ old('phone') }}"
                   class="form-control @error('phone') is-invalid @enderror"
                   placeholder="Enter Mobile Number">

            @error('phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Service -->
        <div class="col-md-6 mb-4">

            <label class="form-label">
                Inquiry Type *
            </label>

            <select name="service"
                    class="form-select @error('service') is-invalid @enderror">

                <option value="">Select Service</option>

                <option value="Recruitment & Placement"
                    {{ old('service')=='Recruitment & Placement' ? 'selected' : '' }}>
                    Recruitment & Placement
                </option>

                <option value="Corporate Training"
                    {{ old('service')=='Corporate Training' ? 'selected' : '' }}>
                    Corporate Training
                </option>

                <option value="Management Consultancy"
                    {{ old('service')=='Management Consultancy' ? 'selected' : '' }}>
                    Management Consultancy
                </option>

                <option value="Career Counselling"
                    {{ old('service')=='Career Counselling' ? 'selected' : '' }}>
                    Career Counselling
                </option>

                <option value="MSME Advisory"
                    {{ old('service')=='MSME Advisory' ? 'selected' : '' }}>
                    MSME Advisory
                </option>

                <option value="Virtual CHRO"
                    {{ old('service')=='Virtual CHRO' ? 'selected' : '' }}>
                    Virtual CHRO
                </option>

                <option value="General Inquiry"
                    {{ old('service')=='General Inquiry' ? 'selected' : '' }}>
                    General Inquiry
                </option>

            </select>

            @error('service')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Company -->
        <div class="col-12 mb-4">

            <label class="form-label">
                Company Name
            </label>

            <input type="text"
                   name="company"
                   value="{{ old('company') }}"
                   class="form-control @error('company') is-invalid @enderror"
                   placeholder="Enter Company Name">

            @error('company')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Message -->
        <div class="col-12 mb-4">

            <label class="form-label">
                Your Message *
            </label>

            <textarea
                name="message"
                rows="6"
                class="form-control @error('message') is-invalid @enderror"
                placeholder="Tell us about your requirement">{{ old('message') }}</textarea>

            @error('message')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
            @enderror

        </div>

        <!-- Submit -->
        <div class="col-12">

            <button type="submit"
                    class="btn btn-primary btn-lg rounded-pill px-5">

                <i class="fas fa-paper-plane me-2"></i>

                Send Message

            </button>

        </div>

    </div>

</form>

</div>

</div>






<div class="col-lg-5">

<div class="bg-light rounded shadow p-5 mb-4">

<h3 class="mb-4">

Office Address

</h3>

<p>

<strong>BVM People Consulting</strong>

</p>

<p>

Flat No. K-404,

Sai Dreams Phase-II,

Kate Vasti Road,

Opp. 24 Gaikwad Restaurant,

Pimple Saudagar,

Pune - 411027,

Maharashtra, India.

</p>

<hr>

<p>

<strong>Phone</strong><br>

+91 91588 92345

</p>

<p>

<strong>Email</strong><br>

careers@bvmconsulting.in

</p>

<p>

<strong>Website</strong><br>

www.bvmconsulting.in

</p>

</div>









</div>

</div>

</div>

</div>

<!-- ==========================================
Why Contact BVM
========================================== -->

<div class="container-fluid bg-light py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-primary">

                Why Contact BVM?

            </h5>

            <h2 class="display-5 fw-bold">

                We're More Than An HR Consultant

            </h2>

            <p class="text-muted">

                We become your long-term strategic people partner,
                helping your organization recruit, develop and retain
                exceptional talent.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="bg-white rounded shadow p-5 text-center h-100">

                    <i class="fas fa-users fa-3x text-primary mb-4"></i>

                    <h4>

                        Recruitment Experts

                    </h4>

                    <p>

                        Find the right people for your
                        organization through our
                        recruitment and placement services.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="bg-white rounded shadow p-5 text-center h-100">

                    <i class="fas fa-user-tie fa-3x text-primary mb-4"></i>

                    <h4>

                        HR Advisory

                    </h4>

                    <p>

                        Receive strategic HR guidance,
                        compliance support and workforce
                        planning from experienced consultants.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="bg-white rounded shadow p-5 text-center h-100">

                    <i class="fas fa-graduation-cap fa-3x text-primary mb-4"></i>

                    <h4>

                        Corporate Training

                    </h4>

                    <p>

                        Build stronger teams through
                        leadership development,
                        behavioural training and
                        learning programs.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Consultation Process
========================================== -->

<div class="container py-5" id="consultation-form">

<div class="text-center mb-5">

<h5 class="text-primary">

How We Work

</h5>

<h2 class="display-5 fw-bold">

Simple Consultation Process

</h2>

</div>

<div class="row">

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex
align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

1

</div>

<h4>

Connect

</h4>

<p>

Call,
Email
or submit
the contact form.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex
align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

2

</div>

<h4>

Consult

</h4>

<p>

Understand
your HR,
recruitment
or training needs.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex
align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

3

</div>

<h4>

Plan

</h4>

<p>

Develop a customized
solution aligned
with your business.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="text-center">

<div class="bg-primary rounded-circle text-white d-inline-flex
align-items-center justify-content-center mb-4"
style="width:90px;height:90px;font-size:30px;">

4

</div>

<h4>

Grow

</h4>

<p>

Implement,
monitor
and continuously
improve results.

</p>

</div>

</div>

</div>

</div>





<!-- ==========================================
Google Map
========================================== -->

<div class="container-fluid px-0">

<iframe
src="https://www.google.com/maps?q=Pimple%20Saudagar%20Pune&output=embed"
width="100%"
height="500"
style="border:0;"
allowfullscreen=""
loading="lazy">

</iframe>

</div>

<!-- ==========================================
Frequently Asked Questions
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="text-center mb-5">

       

        <h2 class="display-5 fw-bold">

            Frequently Asked Questions

        </h2>

        <p class="text-muted">

            Here are answers to some common questions about our HR consulting services.

        </p>

    </div>

    <div class="accordion" id="contactFaq">

        <!-- FAQ 1 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#contactFaq1">

                    Which businesses do you work with?

                </button>

            </h2>

            <div id="contactFaq1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#contactFaq">

                <div class="accordion-body">

                    We work with startups, MSMEs,
                    growing companies and established
                    organizations across multiple industries.

                </div>

            </div>

        </div>

        <!-- FAQ 2 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#contactFaq2">

                    Can I schedule a consultation?

                </button>

            </h2>

            <div id="contactFaq2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#contactFaq">

                <div class="accordion-body">

                    Yes. Contact us via phone,
                    email or the contact form
                    to schedule a consultation
                    with our HR experts.

                </div>

            </div>

        </div>

        <!-- FAQ 3 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#contactFaq3">

                    Do you provide customized HR solutions?

                </button>

            </h2>

            <div id="contactFaq3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#contactFaq">

                <div class="accordion-body">

                    Yes.
                    Every organization is unique,
                    and we tailor our HR consulting,
                    recruitment and training services
                    to meet your business objectives.

                </div>

            </div>

        </div>

        <!-- FAQ 4 -->

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#contactFaq4">

                    How quickly will I receive a response?

                </button>

            </h2>

            <div id="contactFaq4"
                 class="accordion-collapse collapse"
                 data-bs-parent="#contactFaq">

                <div class="accordion-body">

                    We aim to respond to all
                    inquiries within one business day.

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

            Let's Build Stronger Teams Together

        </h2>

        <p class="lead mb-4">

            Whether you need recruitment,
            corporate training,
            HR consulting or strategic workforce solutions,
            BVM People Consulting is here to support your growth.

        </p>

        <a href="tel:+919158892345"
           class="btn btn-light btn-lg rounded-pill px-5 me-3">

            <i class="fas fa-phone me-2"></i>

            Call Now

        </a>

        <a href="mailto:careers@bvmconsulting.in"
           class="btn btn-outline-light btn-lg rounded-pill px-5">

            <i class="fas fa-envelope me-2"></i>

            Email Us

        </a>

    </div>

</div>





<!-- ==========================================
Follow Us
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="text-center">

        <h5 class="text-primary">

            Stay Connected

        </h5>

        <h2 class="display-5 fw-bold mb-4">

            Follow BVM People Consulting

        </h2>

        <p class="text-muted mb-4">

            Stay updated with our latest HR insights,
            career opportunities and professional development initiatives.

        </p>


        <p class="mt-4 text-muted">

            <strong>BVM People Consulting (Registered MSME)</strong><br>

            Flat No. K-404, Sai Dreams Phase-II,<br>

            Kate Vasti Road, Opp. 24 Gaikwad Restaurant,<br>

            Pimple Saudagar, Pune – 411027, Maharashtra, India.

        </p>

    </div>

</div>

@if(session('success') || $errors->any())
<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        const target = document.getElementById("contact-form-section");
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
