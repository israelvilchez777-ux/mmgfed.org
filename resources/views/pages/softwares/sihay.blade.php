<!-- resources/views/software-presentation.blade.php -->

@extends('layouts.app')

@section('title', 'Software Presentation')

@section('content')
<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center" style="margin-top:100px;">
        <h1 class="fw-bold">SIHAY<br>Software Solutions</h1>
        <p class="text-muted">Empowering your workflow with intuitive and efficient software.</p>
    </div>
    <!-- SOFTWARE 3 -->
    <!-- SOFTWARE 3: Hospital Information System -->
<div class="row align-items-center mb-2">
    <div class="col-md-6 text-center wow fadeIn" style="margin-top:-300px;">
        <img src="{{ asset('assets/images/gif/sihay.gif') }}" 
             alt="Hospital Information System Logo" 
             class="img-fluid mb-3 wow fadeInUp" 
             style="max-height: 100px;">
        <h3 class="fw-bold">SIHAY</h3>
        <h4> PhilHealth Claims Platform</h4>
        <p class="text-muted">
            A comprehensive solution for hospital operations, combining patient care management with robust financial tracking and accounting features.
        </p>
    </div>

    <div class="col-md-6">
    <div class="accordion mt-5 wow fadeIn" id="philhealthAccordion">
        <div class="text-center fw-bold py-2 wow bounceIn" style="margin-top:-50px;">
            <h4 class="text-white">KEY FEATURES</h4>
        </div><br>

        <!-- 1. eClaims Integration -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingOne">
                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature1" aria-expanded="false" aria-controls="pfeature1">
                    🌐 eClaims Integration
                </button>
            </h2>
            <div id="pfeature1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/eclaims.png') }}" class="img-fluid mb-2" alt="eClaims Integration"><br> 
                    <strong>Definition:</strong> Seamlessly links the hospital’s HIS to PhilHealth’s official eClaims portal for paperless claim submission.<br><br>
                    <strong>Uses:</strong> Speeds up processing, reduces paperwork, and ensures real-time claim transmission.
                </div>
            </div>
        </div>

        <!-- 2. Member Eligibility Verification -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature2" aria-expanded="false" aria-controls="pfeature2">
                    🧾 Member Eligibility Verification
                </button>
            </h2>
            <div id="pfeature2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/eligibility.png') }}" class="img-fluid mb-2" alt="Eligibility Verification"><br> 
                    <strong>Definition:</strong> Checks a patient’s PhilHealth membership, contributions, and benefits before admission or billing.<br><br>
                    <strong>Uses:</strong> Prevents claim denials by ensuring valid coverage before service delivery.
                </div>
            </div>
        </div>

        <!-- 3. Claims Tracking -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature3" aria-expanded="false" aria-controls="pfeature3">
                    📊 Claims Tracking
                </button>
            </h2>
            <div id="pfeature3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/tracking.png') }}" class="img-fluid mb-2" alt="Claims Tracking"><br> 
                    <strong>Definition:</strong> Monitors claim status from submission to approval or rejection.<br><br>
                    <strong>Uses:</strong> Enables faster follow-ups, reduces delays, and improves reimbursement timelines.
                </div>
            </div>
        </div>

        <!-- 4. Document Management -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature4" aria-expanded="false" aria-controls="pfeature4">
                    📂 Document Management
                </button>
            </h2>
            <div id="pfeature4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/documents.png') }}" class="img-fluid mb-2" alt="Document Management"><br> 
                    <strong>Definition:</strong> Stores and organizes required PhilHealth claim documents like CF1, CF2, and medical abstracts.<br><br>
                    <strong>Uses:</strong> Ensures completeness of claims, reduces lost files, and speeds up compliance checks.
                </div>
            </div>
        </div>

        <!-- 5. Auto-Calculation of Benefits -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature5" aria-expanded="false" aria-controls="pfeature5">
                    🧮 Auto-Calculation of Benefits
                </button>
            </h2>
            <div id="pfeature5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/calculation.png') }}" class="img-fluid mb-2" alt="Auto Calculation"><br> 
                    <strong>Definition:</strong> Automatically computes case rates, professional fees, and reimbursements.<br><br>
                    <strong>Uses:</strong> Minimizes human errors, ensures accuracy, and speeds up claim preparation.
                </div>
            </div>
        </div>

        <!-- 6. Error & Compliance Checks -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature6" aria-expanded="false" aria-controls="pfeature6">
                    ✅ Error & Compliance Checks
                </button>
            </h2>
            <div id="pfeature6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/compliance.png') }}" class="img-fluid mb-2" alt="Compliance Checks"><br> 
                    <strong>Definition:</strong> Validates claim data and attachments against PhilHealth’s rules before submission.<br><br>
                    <strong>Uses:</strong> Reduces rejections, ensures accurate coding, and improves claim acceptance rates.
                </div>
            </div>
        </div>

        <!-- 7. Reporting & Analytics -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingSeven">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfeature7" aria-expanded="false" aria-controls="pfeature7">
                    📈 Reporting & Analytics
                </button>
            </h2>
            <div id="pfeature7" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#philhealthAccordion">
                <div class="accordion-body">
                    <img src="{{ asset('images/reports.png') }}" class="img-fluid mb-2" alt="Reporting"><br> 
                    <strong>Definition:</strong> Generates detailed claim and reimbursement performance reports.<br><br>
                    <strong>Uses:</strong> Helps management track trends, identify bottlenecks, and improve operational efficiency.
                </div>
            </div>
        </div>
    </div>
</div>

</div><br>
@endsection
