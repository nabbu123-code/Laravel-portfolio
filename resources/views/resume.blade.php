
@extends('layouts.app')

@section('title', 'Submit Resume | BVM People Consulting')

@section('content')

@include('partials.page-banner', [
    'title' => 'Submit Resume',
    'subtitle' => 'Register Your Profile And Join Our Talent Network For Future Opportunities'
])

<!-- ==========================================
Resume Introduction
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="row align-items-center g-5">

        <!-- Left -->

        <div class="col-lg-7 wow fadeInLeft" data-wow-delay=".2s">

            <span class="badge bg-primary px-3 py-2 mb-3">

                Candidate Information Form

            </span>

            <h2 class="display-5 fw-bold mb-4">

                Register Your Profile With
                BVM People Consulting

            </h2>

            <p class="lead text-muted">

                Whether you are a fresher,
                experienced professional,
                middle-management executive
                or senior leader,
                we help connect talented professionals
                with leading organizations across India.

            </p>

            <p>

                By submitting your Candidate Information Form (CIF),
                your profile becomes part of our recruitment database.
                Whenever a suitable opportunity matches your skills,
                qualifications and experience,
                our recruitment consultants will contact you.

            </p>

            <div class="row mt-4">

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>

                            Ethical Recruitment Process

                        </span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>

                            Verified Employment Opportunities

                        </span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>

                            Confidential Candidate Database

                        </span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <div class="d-flex">

                        <i class="fas fa-check-circle text-primary me-3 mt-1"></i>

                        <span>

                            Career Guidance & Support

                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Right -->

        <div class="col-lg-5 wow fadeInRight" data-wow-delay=".4s">

            <div class="bg-primary rounded-4 shadow-lg text-white p-5">

                <div class="text-center">

                    <i class="fas fa-user-tie fa-5x mb-4"></i>

                    <h3 class="fw-bold mb-4">

                        Why Register?

                    </h3>

                </div>

                <div class="mb-3">

                    <i class="fas fa-arrow-right me-2"></i>

                    Access to exclusive vacancies

                </div>

                <div class="mb-3">

                    <i class="fas fa-arrow-right me-2"></i>

                    Priority recruitment consideration

                </div>

                <div class="mb-3">

                    <i class="fas fa-arrow-right me-2"></i>

                    Professional career guidance

                </div>

                <div class="mb-3">

                    <i class="fas fa-arrow-right me-2"></i>

                    Resume database registration

                </div>

                <div>

                    <i class="fas fa-arrow-right me-2"></i>

                    HR experts with 30+ years of experience

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
Resume Form
========================================== -->

<div class="container py-5" id="resume-form-section">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="bg-white rounded-4 shadow-lg p-5">

                <div class="text-center mb-5">
                    <h2 class="fw-bold">
                        Candidate Information Form
                    </h2>

                    <p class="text-muted">
                        Please fill all mandatory fields carefully.
                    </p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('resume.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

<!-- ===========================================================
1. YOUR NAME
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Your Name
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="name"
        value="{{ old('name') }}"
        class="form-control form-control-lg @error('name') is-invalid @enderror"
        placeholder="Enter Your Full Name">

    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
2. NAME OF FATHER / SPOUSE
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Name of Father / Spouse
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="father_spouse_name"
        value="{{ old('father_spouse_name') }}"
        class="form-control form-control-lg @error('father_spouse_name') is-invalid @enderror"
        placeholder="Enter Father's / Spouse's Name">

    @error('father_spouse_name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
3. PERSONAL EMAIL ID
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Personal Email ID
        <span class="text-danger">*</span>
    </label>

    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        class="form-control form-control-lg @error('email') is-invalid @enderror"
        placeholder="Enter Email Address">

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
4. WHATSAPP CONTACT NUMBER
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        WhatsApp Contact Number
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="phone"
        value="{{ old('phone') }}"
        class="form-control form-control-lg @error('phone') is-invalid @enderror"
        placeholder="Enter WhatsApp Number">

    @error('phone')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
<!-- ===========================================================
5. POSITION APPLYING FOR
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Position Applying For
        <span class="text-danger">*</span>
    </label>

    <select
        name="position"
        class="form-select form-select-lg @error('position') is-invalid @enderror">

        <option value="">-- Select Position --</option>

        <option value="Recruitment & Placement" {{ old('position') == 'Recruitment & Placement' ? 'selected' : '' }}>
            Recruitment & Placement
        </option>

        <option value="Behavioural & Soft Skills Training" {{ old('position') == 'Behavioural & Soft Skills Training' ? 'selected' : '' }}>
            Behavioural & Soft Skills Training
        </option>

        <option value="MSME Advisory" {{ old('position') == 'MSME Advisory' ? 'selected' : '' }}>
            MSME Advisory
        </option>

        <option value="HR Compliance" {{ old('position') == 'HR Compliance' ? 'selected' : '' }}>
            HR Compliance
        </option>

        <option value="Virtual CHRO" {{ old('position') == 'Virtual CHRO' ? 'selected' : '' }}>
            Virtual CHRO
        </option>

    </select>

    @error('position')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
6. DATE OF BIRTH
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Date of Birth
        <span class="text-danger">*</span>
    </label>

    <input
        type="date"
        name="dob"
        value="{{ old('dob') }}"
        class="form-control form-control-lg @error('dob') is-invalid @enderror">

    @error('dob')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
7. HOMETOWN LOCATION
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        HomeTown Location
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="hometown"
        value="{{ old('hometown') }}"
        class="form-control form-control-lg @error('hometown') is-invalid @enderror"
        placeholder="Enter HomeTown Location">

    @error('hometown')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
8. ARE YOU CURRENTLY EMPLOYED?
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Are you currently Employed?
        <span class="text-danger">*</span>
    </label>

    <select
        name="employment_status"
        class="form-select form-select-lg @error('employment_status') is-invalid @enderror">

        <option value="">Select</option>

        <option value="Yes"
            {{ old('employment_status') == 'Yes' ? 'selected' : '' }}>
            Yes
        </option>

        <option value="No"
            {{ old('employment_status') == 'No' ? 'selected' : '' }}>
            No
        </option>

    </select>

    @error('employment_status')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
9. LAST / CURRENT EMPLOYER
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Last / Current Employer
    </label>

    <input
        type="text"
        name="company"
        value="{{ old('company') }}"
        class="form-control form-control-lg @error('company') is-invalid @enderror"
        placeholder="Enter Last / Current Employer">

    @error('company')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
10. LAST / CURRENT DESIGNATION
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Last / Current Designation
    </label>

    <input
        type="text"
        name="designation"
        value="{{ old('designation') }}"
        class="form-control form-control-lg @error('designation') is-invalid @enderror"
        placeholder="Enter Last / Current Designation">

    @error('designation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
11. LAST / CURRENT LOCATION
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Last / Current Location
    </label>

    <input
        type="text"
        name="current_location"
        value="{{ old('current_location') }}"
        class="form-control form-control-lg @error('current_location') is-invalid @enderror"
        placeholder="Enter Last / Current Location">

    @error('current_location')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
12. YOUR WILLINGNESS TO RELOCATE TO PUNE
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Your Willingness to Relocate to Pune
        <span class="text-danger">*</span>
    </label>

    <select
        name="relocate"
        class="form-select form-select-lg @error('relocate') is-invalid @enderror">

        <option value="">Select</option>

        <option value="Yes"
            {{ old('relocate') == 'Yes' ? 'selected' : '' }}>
            Yes
        </option>

        <option value="No"
            {{ old('relocate') == 'No' ? 'selected' : '' }}>
            No
        </option>

    </select>

    @error('relocate')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- Highest Qualification -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Highest Qualification
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="qualification"
        value="{{ old('qualification') }}"
        class="form-control form-control-lg @error('qualification') is-invalid @enderror"
        placeholder="MBA / B.Tech / B.Com / M.Tech">

    @error('qualification')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>




<!-- ===========================================================
14. LAST / CURRENT CTC
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Last / Current CTC
    </label>

    <input
        type="text"
        name="current_salary"
        value="{{ old('current_salary') }}"
        class="form-control form-control-lg @error('current_salary') is-invalid @enderror"
        placeholder="Example: 4.50 LPA">

    @error('current_salary')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
15. REALISTIC EXPECTED CTC
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Realistic Expected CTC
    </label>

    <input
        type="text"
        name="expected_salary"
        value="{{ old('expected_salary') }}"
        class="form-control form-control-lg @error('expected_salary') is-invalid @enderror"
        placeholder="Example: 6.00 LPA">

    @error('expected_salary')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
16. HOW SOON CAN YOU JOIN (DAYS)
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        How Soon Can You Join (Days)
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="joining_days"
        value="{{ old('joining_days') }}"
        class="form-control form-control-lg @error('joining_days') is-invalid @enderror"
        placeholder="Example: 30 Days">

    @error('joining_days')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
17. MARITAL STATUS
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Marital Status
        <span class="text-danger">*</span>
    </label>

    <select
        name="marital_status"
        class="form-select form-select-lg @error('marital_status') is-invalid @enderror">

        <option value="">Select</option>

        <option value="Single"
            {{ old('marital_status')=='Single' ? 'selected' : '' }}>
            Single
        </option>

        <option value="Married"
            {{ old('marital_status')=='Married' ? 'selected' : '' }}>
            Married
        </option>

        <option value="Divorced"
            {{ old('marital_status')=='Divorced' ? 'selected' : '' }}>
            Divorced
        </option>

        <option value="Widowed"
            {{ old('marital_status')=='Widowed' ? 'selected' : '' }}>
            Widowed
        </option>

    </select>

    @error('marital_status')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
WEBSITE EXTRA FIELDS
=========================================================== -->

<!-- Father's Occupation -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Father's Occupation
    </label>

    <input
        type="text"
        name="father_occupation"
        value="{{ old('father_occupation') }}"
        class="form-control form-control-lg @error('father_occupation') is-invalid @enderror"
        placeholder="Enter Father's Occupation">

    @error('father_occupation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- Mother's Occupation -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Mother's Occupation
    </label>

    <input
        type="text"
        name="mother_occupation"
        value="{{ old('mother_occupation') }}"
        class="form-control form-control-lg @error('mother_occupation') is-invalid @enderror"
        placeholder="Enter Mother's Occupation">

    @error('mother_occupation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- Spouse Occupation -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Spouse's Occupation
    </label>

    <input
        type="text"
        name="spouse_occupation"
        value="{{ old('spouse_occupation') }}"
        class="form-control form-control-lg @error('spouse_occupation') is-invalid @enderror"
        placeholder="Enter Spouse's Occupation">

    @error('spouse_occupation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- Child 1 Occupation -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Child 1 Occupation
    </label>

    <input
        type="text"
        name="child1_occupation"
        value="{{ old('child1_occupation') }}"
        class="form-control form-control-lg @error('child1_occupation') is-invalid @enderror"
        placeholder="Enter Child 1 Occupation">

    @error('child1_occupation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- Child 2 Occupation -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Child 2 Occupation
    </label>

    <input
        type="text"
        name="child2_occupation"
        value="{{ old('child2_occupation') }}"
        class="form-control form-control-lg @error('child2_occupation') is-invalid @enderror"
        placeholder="Enter Child 2 Occupation">

    @error('child2_occupation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
13. TOTAL EXPERIENCE
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Total Experience (Rounded Off Years)
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="experience"
        value="{{ old('experience') }}"
        class="form-control form-control-lg @error('experience') is-invalid @enderror"
        placeholder="Example: 5 Years">

    @error('experience')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- Employment Type -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Employment Type
    </label>

    <select
        name="employment_type"
        class="form-select form-select-lg @error('employment_type') is-invalid @enderror">

        <option value="">Select Employment Type</option>

        <option value="Full Time"
            {{ old('employment_type')=='Full Time' ? 'selected':'' }}>
            Full Time
        </option>

        <option value="Part Time"
            {{ old('employment_type')=='Part Time' ? 'selected':'' }}>
            Part Time
        </option>

        <option value="Contract"
            {{ old('employment_type')=='Contract' ? 'selected':'' }}>
            Contract
        </option>

        <option value="Internship"
            {{ old('employment_type')=='Internship' ? 'selected':'' }}>
            Internship
        </option>

        <option value="Freelancer"
            {{ old('employment_type')=='Freelancer' ? 'selected':'' }}>
            Freelancer
        </option>

    </select>

    @error('employment_type')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- Preferred Job Location -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Preferred Job Location
        <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="preferred_location"
        value="{{ old('preferred_location') }}"
        class="form-control form-control-lg @error('preferred_location') is-invalid @enderror"
        placeholder="Preferred Job Location">

    @error('preferred_location')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<!-- ===========================================================
PROFESSIONAL DETAILS
=========================================================== -->

<div class="col-12 mb-4">

    <label class="form-label fw-semibold">
        Key Skills
        <span class="text-danger">*</span>
    </label>

    <textarea
        name="skills"
        rows="4"
        class="form-control @error('skills') is-invalid @enderror"
        placeholder="Example: PHP, Laravel, MySQL, HTML, CSS, JavaScript">{{ old('skills') }}</textarea>

    @error('skills')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>



<div class="col-12 mb-4">

    <label class="form-label fw-semibold">
        Career Objective
        <span class="text-danger">*</span>
    </label>

    <textarea
        name="objective"
        rows="5"
        class="form-control @error('objective') is-invalid @enderror"
        placeholder="Write your career objective">{{ old('objective') }}</textarea>

    @error('objective')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>



<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        LinkedIn Profile
    </label>

    <input
        type="url"
        name="linkedin"
        value="{{ old('linkedin') }}"
        class="form-control form-control-lg @error('linkedin') is-invalid @enderror"
        placeholder="https://linkedin.com/in/username">

    @error('linkedin')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Portfolio / Website
    </label>

    <input
        type="url"
        name="portfolio"
        value="{{ old('portfolio') }}"
        class="form-control form-control-lg @error('portfolio') is-invalid @enderror"
        placeholder="https://yourportfolio.com">

    @error('portfolio')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
UPLOAD DOCUMENTS
=========================================================== -->

<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Upload Resume
        <span class="text-danger">*</span>
    </label>

    <input
        type="file"
        name="resume"
        class="form-control form-control-lg @error('resume') is-invalid @enderror"
        accept=".pdf,.doc,.docx">

    <small class="text-muted">
        PDF, DOC or DOCX (Maximum 5 MB)
    </small>

    @error('resume')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>



<div class="col-md-6 mb-4">

    <label class="form-label fw-semibold">
        Passport Size Photograph
        <span class="text-danger">*</span>
    </label>

    <input
        type="file"
        name="photo"
        class="form-control form-control-lg @error('photo') is-invalid @enderror"
        accept=".jpg,.jpeg,.png">

    <small class="text-muted">
        JPG / JPEG / PNG (Maximum 2 MB)
    </small>

    @error('photo')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>



<!-- ===========================================================
DECLARATION
=========================================================== -->

<div class="col-12 mb-4">

    <div class="form-check mb-3">

        <input
            type="checkbox"
            id="declaration"
            name="declaration"
            value="1"
            {{ old('declaration') ? 'checked' : '' }}
            class="form-check-input @error('declaration') is-invalid @enderror">

        <label class="form-check-label" for="declaration">

            I hereby declare that the information furnished above is true and correct to the best of my knowledge.

        </label>

        @error('declaration')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>



    <div class="form-check">

        <input
            type="checkbox"
            id="privacy"
            name="privacy"
            value="1"
            {{ old('privacy') ? 'checked' : '' }}
            class="form-check-input @error('privacy') is-invalid @enderror">

        <label class="form-check-label" for="privacy">

            I agree to the Privacy Policy and consent to BVM People Consulting processing my personal information for recruitment purposes.

        </label>

        @error('privacy')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>



<!-- ===========================================================
SUBMIT BUTTON
=========================================================== -->

<div class="col-12 text-center mt-4">

    <button
        type="submit"
        class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">

        <i class="fa fa-paper-plane me-2"></i>

        Submit Application

    </button>

</div>

</div>
</form>

</div>
</div>
</div>





<!-- ==========================================
Why Register With BVM
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="text-center mb-5">

        <h5 class="text-primary fw-bold">

            Why Choose BVM People Consulting

        </h5>

        <h2 class="display-5 fw-bold">

            Your Career Is Our Commitment

        </h2>

    </div>

    <div class="row g-4">

        <div class="col-lg-4">

            <div class="text-center bg-light rounded-4 p-5 h-100 shadow">

                <i class="fas fa-user-check fa-4x text-primary mb-4"></i>

                <h4>

                    Verified Employers

                </h4>

                <p>

                    We collaborate with trusted organizations
                    across multiple industries to provide
                    genuine employment opportunities.

                </p>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="text-center bg-light rounded-4 p-5 h-100 shadow">

                <i class="fas fa-chart-line fa-4x text-primary mb-4"></i>

                <h4>

                    Career Growth

                </h4>

                <p>

                    We connect professionals with roles
                    that support long-term career development
                    and leadership opportunities.

                </p>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="text-center bg-light rounded-4 p-5 h-100 shadow">

                <i class="fas fa-user-shield fa-4x text-primary mb-4"></i>

                <h4>

                    Complete Confidentiality

                </h4>

                <p>

                    Your personal information and resume
                    are handled securely and shared only
                    with your consent.

                </p>

            </div>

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
FAQ
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="text-center mb-5">

        <h5 class="text-primary fw-bold">

            Frequently Asked Questions

        </h5>

        <h2 class="display-5 fw-bold">

            Candidate FAQs

        </h2>

    </div>

    <div class="accordion" id="resumeFaq">

        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">

                    Is there any registration fee?

                </button>

            </h2>

            <div id="faq1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#resumeFaq">

                <div class="accordion-body">

                    No. Registration with BVM People Consulting
                    is completely free for candidates.

                </div>

            </div>

        </div>





        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">

                    Will I receive a job immediately?

                </button>

            </h2>

            <div id="faq2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#resumeFaq">

                <div class="accordion-body">

                    We match your profile with suitable vacancies.
                    Our team contacts you whenever
                    relevant opportunities become available.

                </div>

            </div>

        </div>





        <div class="accordion-item">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq3">

                    Is my information confidential?

                </button>

            </h2>

            <div id="faq3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#resumeFaq">

                <div class="accordion-body">

                    Yes.
                    Your profile is kept confidential
                    and shared only with relevant employers
                    during the recruitment process.

                </div>

            </div>

        </div>

    </div>

</div>





<!-- ==========================================
Final CTA
========================================== -->

<div class="container py-5" id="consultation-form">

    <div class="bg-primary rounded-4 shadow-lg text-center text-white p-5">

        <h2 class="display-5 fw-bold mb-4">

            Your Next Career Opportunity Starts Here

        </h2>

        <p class="lead mb-4">

            Register today and become part of the
            BVM People Consulting Talent Network.

        </p>



        <a href="{{ route('contact') }}"
           class="btn btn-outline-light btn-lg rounded-pill px-5">

            Contact Recruitment Team

        </a>

    </div>

</div>


@if ($errors->any() || session('success'))

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('resume-form-section');

    if(form){

        form.scrollIntoView({
            behavior:'smooth',
            block:'start'
        });

    }

});

</script>

@endif


@endsection


