<!-- resources/views/software-presentation.blade.php -->

@extends('layouts.app')

@section('title', 'Software Presentation')

@section('content')
<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center wow fadeInUp">
        <h1 class="fw-bold mt-5">HRMS<br>Software Solutions</h1>
        <p class="text-muted">Empowering your workflow with intuitive and efficient software.</p>
    </div>
    <!-- SOFTWARE 3 -->
    <!-- SOFTWARE 3: Hospital Information System -->
<div class="row align-items-center mb-2">
    <div class="col-md-6 text-center wow fadeInUp" style="margin-top:-300px;">
        <img src="{{ asset('assets/images/gif/hrms.gif') }}" 
             alt="Hospital Information System Logo" 
             class="img-fluid mb-3 wow fadeInUp" 
             style="max-height: 100px;">
        <h3 class="fw-bold">HRMS</h3>
        <h4>Human Resouces Management</h4>
        <p class="text-muted">
            A comprehensive solution for hospital operations, combining patient care management with robust financial tracking and accounting features.
        </p>
    </div>
        <div class="col-md-6">
            <div class="accordion mt-5 wow fadeIn" id="hrmsAccordion">
                <div class="text-center fw-bold py-2 wow bounceIn" style="margin-top:-150px;">
                    <h4 class="text-white">KEY FEATURES</h4>
                </div><br>

                <!-- 1. Employee Information Management -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature1" aria-expanded="false" aria-controls="hrmsFeature1">
                            👤 Employee Information Management
                        </button>
                    </h2>
                    <div id="hrmsFeature1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/employee_management.png') }}" class="img-fluid mb-2" alt="Employee Information"><br> 
                            <strong>Definition:</strong> Centralized database of all employee personal, professional, and employment details.<br><br>
                            <strong>Uses:</strong> Enables quick access to staff records, improves HR efficiency, and ensures compliance with regulations.
                        </div>
                    </div>
                </div>

                <!-- 2. Payroll Management -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature2" aria-expanded="false" aria-controls="hrmsFeature2">
                            💵 Payroll Management
                        </button>
                    </h2>
                    <div id="hrmsFeature2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/payroll.png') }}" class="img-fluid mb-2" alt="Payroll Management"><br> 
                            <strong>Definition:</strong> Automates salary calculations, deductions, tax compliance, and payslip generation.<br><br>
                            <strong>Uses:</strong> Reduces payroll errors, saves time, and ensures accurate, timely salary disbursement.
                        </div>
                    </div>
                </div>

                <!-- 3. Leave & Attendance Tracking -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature3" aria-expanded="false" aria-controls="hrmsFeature3">
                            📅 Leave & Attendance Tracking
                        </button>
                    </h2>
                    <div id="hrmsFeature3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/attendance.png') }}" class="img-fluid mb-2" alt="Leave and Attendance"><br> 
                            <strong>Definition:</strong> Monitors employee working hours, overtime, and leave requests.<br><br>
                            <strong>Uses:</strong> Improves workforce planning, ensures compliance with labor laws, and integrates with payroll for accurate pay.
                        </div>
                    </div>
                </div>

                <!-- 4. Recruitment & Onboarding -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature4" aria-expanded="false" aria-controls="hrmsFeature4">
                            📝 Recruitment & Onboarding
                        </button>
                    </h2>
                    <div id="hrmsFeature4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/recruitment.png') }}" class="img-fluid mb-2" alt="Recruitment"><br>
                            <strong>Definition:</strong> Streamlines job postings, applicant tracking, interviews, and new hire orientation.<br><br>
                            <strong>Uses:</strong> Reduces hiring time, enhances candidate experience, and ensures smooth employee integration.
                        </div>
                    </div>
                </div>

                <!-- 5. Performance Management -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature5" aria-expanded="false" aria-controls="hrmsFeature5">
                            📊 Performance Management
                        </button>
                    </h2>
                    <div id="hrmsFeature5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/performance.png') }}" class="img-fluid mb-2" alt="Performance Management"><br>
                            <strong>Definition:</strong> Tracks goals, appraisals, and feedback for continuous employee development.<br><br>
                            <strong>Uses:</strong> Improves productivity, identifies training needs, and motivates employees through structured evaluations.
                        </div>
                    </div>
                </div>

                <!-- 6. Training & Development -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hrmsFeature6" aria-expanded="false" aria-controls="hrmsFeature6">
                            🎓 Training & Development
                        </button>
                    </h2>
                    <div id="hrmsFeature6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#hrmsAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/training.png') }}" class="img-fluid mb-2" alt="Training"><br> 
                            <strong>Definition:</strong> Plans, schedules, and tracks employee skill enhancement programs.<br><br>
                            <strong>Uses:</strong> Encourages career growth, improves job performance, and boosts retention.
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div><br>
@endsection
