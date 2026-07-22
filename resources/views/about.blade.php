@extends('layouts.app')

@section('title', 'About Us')

@section('content')

@include('partials.page-banner', [
    'title' => 'About Us',
    'subtitle' => 'Building Stronger Businesses Through Strategic HR Solutions'
])



<!-- ==========================================
About Company
========================================== -->

<div class="container py-5">

    <div class="row align-items-center g-5">

        <div class="col-lg-5 wow fadeInLeft" data-wow-delay=".2s">

            <img src="{{ asset('img/about-1.jpg') }}"
                 class="img-fluid rounded-4 shadow-lg"
                 alt="BVM People Consulting">

        </div>

        <div class="col-lg-7 wow fadeInRight" data-wow-delay=".4s">

            <h5 class="text-primary fw-bold text-uppercase">

                About BVM People Consulting

            </h5>

            <h2 class="display-5 fw-bold mb-4">

                Building Future-Ready Organizations Through Strategic Human Resource Leadership

            </h2>

            <p class="lead text-muted">

                BVM People Consulting is a Registered MSME and strategic Human Resource consulting firm committed to helping organizations build, strengthen and transform their workforce through ethical recruitment, people development and business-focused HR advisory.

            </p>

            <p>

                Our consulting philosophy combines proven HR practices with strategic business thinking to create workplaces that are ethically grounded, operationally sustainable and prepared for long-term growth.

            </p>

            <p>

                We partner with Startups, MSMEs, Manufacturing Industries, Logistics, Pharmaceuticals, IT, EPC, Automotive and Corporate Enterprises by delivering customized HR solutions aligned with their business objectives.

            </p>

            <div class="row mt-4">

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>Strategic HR Consulting</span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>Executive Recruitment</span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>Corporate Training</span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>HR Compliance & Advisory</span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ==========================================
Meet Our Founder
========================================== -->

<div class="container py-5">

    <div class="row align-items-center g-5">

        <div class="col-lg-4 text-center">

            <img src="{{ asset('img/founder.jpg') }}"
                 class="img-fluid rounded-4 shadow-lg"
                 alt="Founder">

        </div>

        <div class="col-lg-8">

            <h5 class="text-primary fw-bold">

                Meet Our Founder

            </h5>

            <h2 class="display-5 fw-bold mb-4">

                Strategic HR Leader & Business Advisor

            </h2>

            <p>

                With more than <strong>30 years of professional HR experience</strong>,
                our founder has successfully established and transformed
                Human Resource functions across Logistics,
                Manufacturing,
                Pharmaceuticals,
                Automotive,
                ITES,
                Oil & Gas,
                EPC
                and Interior Design industries.

            </p>

            <p>

                Having worked with organizations employing more than
                <strong>1,000+ employees</strong>,
                he has consistently delivered
                scalable HR systems,
                recruitment excellence,
                leadership development,
                compliance,
                HR digitalization,
                workforce planning
                and organizational transformation.

            </p>

            <p>

                Today, BVM People Consulting continues this legacy
                by helping organizations build ethical workplaces,
                develop exceptional talent
                and achieve sustainable business growth.

            </p>

            <div class="row mt-4">

                <div class="col-md-6">

                    <p>

                        <i class="fas fa-check-circle text-primary me-2"></i>

                        30+ Years Experience

                    </p>

                </div>

                <div class="col-md-6">

                    <p>

                        <i class="fas fa-check-circle text-primary me-2"></i>

                        Strategic HR Leadership

                    </p>

                </div>

                <div class="col-md-6">

                    <p>

                        <i class="fas fa-check-circle text-primary me-2"></i>

                        HR All-Rounder

                    </p>

                </div>

                <div class="col-md-6">

                    <p>

                        <i class="fas fa-check-circle text-primary me-2"></i>

                        CEO & Founder Advisor

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
Career Journey
========================================== -->

<div class="container-fluid bg-light py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-primary fw-bold">

                Professional Journey

            </h5>

            <h2 class="display-4 fw-bold">

                Career Progression

            </h2>

            <p class="text-muted mx-auto" style="max-width:850px;">

                More than three decades of progressive Human Resource leadership
                across multinational organizations, manufacturing, healthcare,
                EPC, logistics, automotive, ITES and international assignments.

            </p>

        </div>

        <div class="row g-4">

            <!-- 2025 -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2025

                    </span>

                    <h4 class="fw-bold">

                        Head – HR & Recruitment @ RMB Connects

                    </h4>



                    <h6 class="text-primary">

                     Goa

                    </h6>

                    <p class="mb-0">

                        Spearheaded organizational structuring and foundational governance, driving end-to-end executive recruitment, policy formation, and corporate identity alignment to establish a scalable talent architecture.

                    </p>

                </div>

            </div>

            <!-- Petroexcel -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2020 – 2024

                    </span>

                    <h4 class="fw-bold">

                        Petroexcel Technology Services Private Limited,

                    </h4>

                    <h6 class="text-primary">

                        SEEPCO Group , Vadodara

                    </h6>

                    <p class="mb-0">

                        Spearheaded ground-up HR operations and digitisation by establishing five critical corporate offices in Vadodara and architecting the end-to-end lifecycle. Partnered with vertical heads and the global COO to align corporate policies, restructure compensation, and lead automated HR transitions as DarwinBox Project Manager.
                    </p>

                </div>

            </div>

            <!-- Lagos -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2019 – 2020

                    </span>

                    <h4 class="fw-bold">

                        Horizon Corporate Base Consultancy Limited,

                    </h4>

                    <h6 class="text-primary">

                        SEEPCO Group , Lagos, Nigeria

                    </h6>

                    <p>
Directed HR operations leadership for 850+ expatriates in Nigeria, partnering with the COO to pilot global HRMS implementations, design corporate policies, and establish compliance architectures. Concurrently orchestrated critical pandemic crisis management, steering cross-border workforce logistics, visa/RT-PCR protocols, and emergency international evacuation charter flights.

                    </p>

                </div>

            </div>

            <!-- FIGmd -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2017 – 2018

                    </span>

                    <h4 class="fw-bold">

                        FIGmd India Private Limited,

                    </h4>

                    <h6 class="text-primary">

                        Pune

                    </h6>

                    <p>
Built a group company from the ground up within quick turnaround time (TAT), directly collaborating with the CEO, COO, and Founders to architect the entire HR infrastructure, strategic talent acquisition, and performance frameworks.

                    </p>

                </div>

            </div>

            <!-- Endurance -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2017

                    </span>

                    <h4 class="fw-bold">

                        Endurance Technologies Limited,

                    </h4>

                    <h6 class="text-primary">

                        Aurangabad

                    </h6>

                    <p>

                       Aurangabad
Spearheaded corporate affairs and statutory compliance frameworks across multiple manufacturing plants, driving industrial approvals, critical utility infrastructure, and high-profile international corporate sporting events.

                    </p>

                </div>

            </div>

            <!-- Pfizer -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        2007 – 2017

                    </span>

                    <h4 class="fw-bold">

                        Orchid - Hospira - Pfizer Healthcare India Private Limited,

                    </h4>

                    <h6 class="text-primary">

                        Aurangabad

                    </h6>

                    <p>
Steered strategic OD interventions, talent frameworks, and comprehensive training architectures across three high-profile corporate transitions (Orchid, Hospira, and Pfizer) while leading compliance, employee relations, corporate identity and global audit readiness.

                    </p>

                </div>

            </div>

            <!-- Wipro -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        1993 – 2007

                    </span>

                    <h4 class="fw-bold">

                        Wipro Consumer Care & Lighting,

                    </h4>

                    <h6 class="text-primary">

                        Aurangabad & Pune

                    </h6>

                    <p>

                        Fast-tracked through five promotions to scale site manpower from zero to 300+ employees, while spearheading strategic PAN-India payroll automation, talent acquisition, performance frameworks, and engagement initiatives.

                    </p>

                </div>

            </div>

            <!-- Devgiri -->

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow p-4 h-100">

                    <span class="badge bg-primary fs-6 mb-3">

                        1992 – 1993

                    </span>

                    <h4 class="fw-bold">

                        Management Trainee @ Devgiri Enterprises

                    </h4>


                    <h6 class="text-primary">

                    Aurangabad

                     </h6>
                    <p>

                       Gained foundational HR and business management experience working with agency leadership to support FMCG product distribution for Colgate-Palmolive (I) Ltd.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Professional Qualifications
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary fw-bold text-uppercase">
            Academic Credentials
        </h5>

        <h2 class="display-4 fw-bold">
            Professional Qualifications
        </h2>

        <p class="text-muted mx-auto" style="max-width:700px;">
            Continuous learning and professional excellence have been the
            foundation of a successful HR career spanning more than three decades.
        </p>

    </div>

    <div class="row g-4">

        <!-- Qualification 1 -->

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow text-center p-4 h-100">

                <i class="fas fa-award fa-3x text-primary mb-4"></i>

                <h5 class="fw-bold">
                    EDPHRM
                </h5>

                <p class="text-muted mb-4">
                    XLRI Jamshedpur<br>
                    in collaboration with SHRM
                </p>

                <div class="d-inline-block px-4 py-2 rounded-pill bg-primary text-white fw-bold fs-5 shadow">
                    2025
                </div>

            </div>

        </div>

        <!-- Qualification 2 -->

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow text-center p-4 h-100">

                <i class="fas fa-user-graduate fa-3x text-primary mb-4"></i>

                <h5 class="fw-bold">
                    Master of Personnel Management
                </h5>

                <p class="text-muted mb-4">
                    NICDR,<br>
                    Pune University
                </p>

                <div class="d-inline-block px-4 py-2 rounded-pill bg-primary text-white fw-bold fs-5 shadow">
                    2008
                </div>

            </div>

        </div>

        <!-- Qualification 3 -->

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow text-center p-4 h-100">

                <i class="fas fa-graduation-cap fa-3x text-primary mb-4"></i>

                <h5 class="fw-bold">
                    Bachelor of Commerce
                </h5>

                <p class="text-muted mb-4">
                    Marathwada University,<br>
                    Aurangabad
                </p>

                <div class="d-inline-block px-4 py-2 rounded-pill bg-primary text-white fw-bold fs-5 shadow">
                    1992
                </div>

            </div>

        </div>

        <!-- Qualification 4 -->

        <div class="col-lg-3 col-md-6">

            <div class="bg-white rounded-4 shadow text-center p-4 h-100">

                <i class="fas fa-school fa-3x text-primary mb-4"></i>

                <h5 class="fw-bold">
                    Holy Cross Convent School
                </h5>

                <p class="text-muted mb-4">
                    Maharashtra State Board
                </p>

                <div class="d-inline-block px-4 py-2 rounded-pill bg-primary text-white fw-bold fs-5 shadow">
                    1987
                </div>

            </div>

        </div>

    </div>

</div>
<!-- ==========================================
Professional Registration
========================================== -->

<div class="container-fluid bg-primary py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8 wow fadeInLeft">

                <h5 class="text-white fw-bold">

                    Professional Recognition

                </h5>

                <h2 class="display-5 fw-bold text-white mb-4">

                    Registered Maharashtra Labour Welfare Officer

                </h2>

                <p class="lead text-white">

                    Professionally registered with the Directorate of Industrial
                    Safety & Health (DISH), Government of Maharashtra,
                    demonstrating commitment to statutory compliance,
                    labour welfare and ethical Human Resource management.

                </p>

            </div>

            <div class="col-lg-4 text-center wow fadeInRight">

                <div class="bg-white rounded-4 shadow-lg p-5">

                    <i class="fas fa-certificate fa-5x text-primary mb-4"></i>

                    <h3 class="fw-bold">

                        Registered

                    </h3>

                    <p class="mb-1">

                        Maharashtra Labour Welfare Officer

                    </p>

                    <span class="badge bg-primary fs-6">

                        Since 2015

                    </span>

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Industry Expertise
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h2 class="display-5 fw-bold">

            Industry Experience

        </h2>



        <p class="text-muted mx-auto" style="max-width:850px;">

            Our practical HR expertise spans multiple industries,
            enabling us to understand sector-specific workforce challenges
            and deliver customized Human Resource solutions.

        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-truck fa-3x text-primary mb-3"></i>

                <h5>Logistics</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-industry fa-3x text-primary mb-3"></i>

                <h5>Manufacturing</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-capsules fa-3x text-primary mb-3"></i>

                <h5>Pharmaceuticals</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-car fa-3x text-primary mb-3"></i>

                <h5>Automotive</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>

                <h5>ITES</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-oil-can fa-3x text-primary mb-3"></i>

                <h5>Oil & Gas</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-hard-hat fa-3x text-primary mb-3"></i>

                <h5>EPC Projects</h5>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="text-center shadow rounded-4 p-4 h-100">

                <i class="fas fa-building fa-3x text-primary mb-3"></i>

                <h5>Interior Design</h5>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Leadership Capabilities
========================================== -->

<div class="container-fluid bg-light py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-primary fw-bold">

                Leadership Expertise

            </h5>

            <h2 class="display-5 fw-bold">

                Strategic HR Capabilities

            </h2>

        </div>
<div class="row justify-content-center g-4">

    <div class="col-lg-5 col-md-6">

        <div class="bg-white rounded-4 shadow p-4 h-100">

            <i class="fas fa-users fa-3x text-primary mb-4"></i>

            <h4>HR Transformation</h4>

            <p>
                Building HR departments from the ground up,
                implementing scalable HR frameworks,
                governance models and organizational structures.
            </p>

        </div>

    </div>

    <div class="col-lg-5 col-md-6">

        <div class="bg-white rounded-4 shadow p-4 h-100">

            <i class="fas fa-globe fa-3x text-primary mb-4"></i>

            <h4>Global Workforce</h4>

            <p>
                International HR operations,
                expatriate management,
                workforce planning
                and multi-location HR governance.
            </p>

        </div>

    </div>

</div>

        </div>

    </div>

</div>





<!-- ==========================================
Why Organizations Choose BVM
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h5 class="text-primary fw-bold">

            Why Choose BVM

        </h5>

        <h2 class="display-5 fw-bold">

            Delivering Measurable HR Excellence

        </h2>

    </div>

    <div class="row">

        <div class="col-lg-6">

            <ul class="list-group list-group-flush fs-5">

                <li class="list-group-item">
                    ✅ 30+ Years of HR Leadership
                </li>

                <li class="list-group-item">
                    ✅ Trusted Advisor to CEOs & Founders
                </li>

                <li class="list-group-item">
                    ✅ Experience Across Multiple Industries
                </li>

                <li class="list-group-item">
                    ✅ Ethical Recruitment Practices
                </li>

                <li class="list-group-item">
                    ✅ Strategic Workforce Planning
                </li>

                <li class="list-group-item">
                    ✅ HR Compliance & Governance
                </li>

            </ul>

        </div>

        <div class="col-lg-6">

            <ul class="list-group list-group-flush fs-5">

                <li class="list-group-item">
                    ✅ Enterprise HR Transformation
                </li>

                <li class="list-group-item">
                    ✅ Corporate Training & Counselling
                </li>

                <li class="list-group-item">
                    ✅ HR Digitalization
                </li>

                <li class="list-group-item">
                    ✅ Executive Recruitment
                </li>

                <li class="list-group-item">
                    ✅ MSME Advisory Services
                </li>

                <li class="list-group-item">
                    ✅ Long-Term Business Partnership
                </li>

            </ul>

        </div>

    </div>

</div>

<!-- ==========================================
Business Impact
========================================== -->

<div class="container-fluid bg-primary py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h5 class="text-white fw-bold">

                Our Impact

            </h5>

            <h2 class="display-4 fw-bold text-white">

                Building Better Organizations Through People

            </h2>

        </div>

        <div class="row text-center g-4">

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded-4 shadow p-4">

                    <h2 class="display-4 fw-bold text-primary">

                        30+

                    </h2>

                    <h5>

                        Years Experience

                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded-4 shadow p-4">

                    <h2 class="display-4 fw-bold text-primary">

                        8+

                    </h2>

                    <h5>

                        Industries Served

                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded-4 shadow p-4">

                    <h2 class="display-4 fw-bold text-primary">

                        1000+

                    </h2>

                    <h5>

                        Employees Managed

                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="bg-white rounded-4 shadow p-4">

                    <h2 class="display-4 fw-bold text-primary">

                        100%

                    </h2>

                    <h5>

                        Ethical HR Practices

                    </h5>

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Frequently Asked Questions
========================================== -->

<div class="container py-5">

    <div class="text-center mb-5">

        <h2 class="text-primary">

            Frequently Asked Questions

        </h2>



    </div>

    <div class="accordion" id="aboutFaq">

        <div class="accordion-item mb-3">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">

                    Which industries do you specialize in?

                </button>

            </h2>

            <div id="faq1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#aboutFaq">

                <div class="accordion-body">

                    We work with Manufacturing, Logistics,
                    Pharmaceuticals, Automotive,
                    ITES, Oil & Gas,
                    EPC Projects,
                    Interior Design
                    and MSMEs across multiple sectors.

                </div>

            </div>

        </div>





        <div class="accordion-item mb-3">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">

                    Do you provide HR consulting for startups and MSMEs?

                </button>

            </h2>

            <div id="faq2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutFaq">

                <div class="accordion-body">

                    Yes.

                    We design HR systems,
                    recruitment strategies,
                    policies,
                    compliance frameworks
                    and people management processes
                    specifically for startups
                    and growing MSMEs.

                </div>

            </div>

        </div>





        <div class="accordion-item mb-3">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq3">

                    What makes BVM People Consulting different?

                </button>

            </h2>

            <div id="faq3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutFaq">

                <div class="accordion-body">

                    We combine over three decades of
                    strategic HR leadership,
                    ethical recruitment,
                    leadership development,
                    HR transformation
                    and compliance expertise
                    to deliver practical,
                    business-focused solutions.

                </div>

            </div>

        </div>





        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq4">

                    Can you support organizations across India?

                </button>

            </h2>

            <div id="faq4"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutFaq">

                <div class="accordion-body">

                    Absolutely.

                    We support organizations
                    across India
                    and also have experience
                    handling international HR assignments
                    and expatriate workforce management.

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Final CTA
========================================== -->

<div class="container py-5">

    <div class="bg-light rounded-4 shadow-lg border p-5 text-center">

       <span class="badge bg-primary px-5 py-3 mb-4 fs-5 fw-semibold rounded-pill shadow">
    Let's Build Better Organizations Together
</span>

        <h2 class="display-5 fw-bold mb-4">

            Partner With BVM People Consulting

        </h2>

        <p class="lead text-muted mx-auto"
           style="max-width:850px;">

            Whether you're strengthening your HR function,
            hiring exceptional talent,
            improving organizational capability,
            or planning long-term workforce strategy,
            BVM People Consulting is committed to helping
            your organization achieve sustainable growth
            through people-centric solutions.

        </p>

        <div class="mt-4">

            <a href="{{ route('contact') }}"
               class="btn btn-primary btn-lg rounded-pill px-5 me-3">

                <i class="fas fa-calendar-check me-2"></i>

                Book a Consultation

            </a>

            <a href="{{ route('services') }}"
               class="btn btn-outline-primary btn-lg rounded-pill px-5">

                <i class="fas fa-arrow-right me-2"></i>

                Explore Our Services

            </a>

        </div>

    </div>

</div>

@endsection
