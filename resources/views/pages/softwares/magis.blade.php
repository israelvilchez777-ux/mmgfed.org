<!-- resources/views/software-presentation.blade.php -->

@extends('layouts.app')

@section('title', 'Software Presentation')

@section('content')
<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center" style="margin-top:100px;">
        <h1 class="fw-bold wow fadeInUp">MAGIS HIS <br>Software Solutions</h1>
        <p class="text-muted wow fadeInUp">Empowering your workflow with intuitive and efficient software.</p>
    </div>
    <!-- SOFTWARE 3 -->
    <!-- SOFTWARE 3: Hospital Information System -->
<div class="row align-items-center mb-2">
    <div class="col-md-6 text-center wow fadeInUp" style="margin-top:-300px;">
        <img src="{{ asset('assets/images/gif/magis.gif') }}" 
             alt="Hospital Information System Logo" 
             class="img-fluid mb-3 wow fadeInUp" 
             style="max-height: 100px;">
        <h3 class="fw-bold">MAGIS</h3>
        <h4> Hospital Information System</h4>
        <p class="text-muted">
            A comprehensive solution for hospital operations, combining patient care management with robust financial tracking and accounting features.
        </p>
    </div>

    <div class="col-md-6">
        <div class="accordion mt-5 wow fadeIn" id="hisAccordion">
                 <div class="text-center fw-bold py-2 wow bounceIn" style="margin-top:-50px;">
                    <h4 class="text-white">KEY FEATURES</h4>
                </div><br>
           <!-- 1. Patient Registration (Care) -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingOne">
                         <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature1" aria-expanded="false" aria-controls="feature1">
                            🏥 Patient Care
                        </button>
                    </h2>
                    <div id="feature1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/patient_registration.png') }}" class="img-fluid mb-2" alt="Patient Registration"><br> 
                            <strong>Definition:</strong> Records new patient details and assigns a unique ID for their hospital care journey.<br><br>
                            <strong>Uses:</strong> Simplifies patient onboarding, reduces duplicate records, and ensures accurate personal and medical data for treatment.
                        </div>
                    </div>
                </div>

                <!-- 2. Electronic Medical Records (EMR) -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature2" aria-expanded="false" aria-controls="feature2">
                            📋 Medical Records (MR)
                        </button>
                    </h2>
                    <div id="feature2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/emr.png') }}" class="img-fluid mb-2" alt="EMR"><br> 
                            <strong>Definition:</strong>Digital repository of patients’ medical history, test results, and treatment plans.<br><br>
                            <strong>Uses:</strong> Improves care coordination, supports quick clinical decisions, and facilitates secure information sharing between departments.
                        </div>
                    </div>
                </div>

                <!-- 3. Laboratory Management -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature3" aria-expanded="false" aria-controls="feature3">
                           🧪 Diagnostic Management
                        </button>
                    </h2>
                    <div id="feature3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/laboratory.png') }}" class="img-fluid mb-2" alt="Laboratory"><br> 
                            <strong>Definition:</strong>Tracks lab test requests, processes, and results digitally.<br><br>
                            <strong>Uses:</strong> Minimizes errors, accelerates result delivery, and enhances data accuracy for diagnostics.
                        </div>
                    </div>
                </div>

                <!-- 3. Pharmacy Management -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature4" aria-expanded="false" aria-controls="feature3">
                            💊 Pharmacy Management
                        </button>
                    </h2>
                    <div id="feature4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/laboratory.png') }}" class="img-fluid mb-2" alt="Laboratory"><br> 
                            <strong>Definition:</strong>Tracks lab test requests, processes, and results digitally.<br><br>
                            <strong>Uses:</strong> Minimizes errors, accelerates result delivery, and enhances data accuracy for diagnostics.
                        </div>
                    </div>
                </div>

                <!-- 4. Billing & Accounting -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature5" aria-expanded="false" aria-controls="feature4">
                           🏦 Billing & Accounting
                        </button>
                    </h2>
                    <div id="feature5" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/billing.png') }}" class="img-fluid mb-2" alt="Billing"><br>
                            <strong>Definition:</strong> Automates patient billing, payment processing, and financial reporting.<br><br>
                            <strong>Uses:</strong> Enhances revenue cycle efficiency, reduces billing errors, and ensures transparent financial tracking.
                        </div>
                    </div>
                </div>

                 <!-- 6. Charging Module -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature6" aria-expanded="false" aria-controls="feature6">
                           💰 Cashier Management
                        </button>
                    </h2>
                    <div id="feature6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/charging.png') }}" class="img-fluid mb-2" alt="Charging"><br> 
                            <strong>Definition:</strong>Automatically applies charges for medical services, procedures, and items used during patient care.<br><br>
                            <strong>Uses:</strong> Ensures accurate service costing, improves revenue capture, and eliminates manual charge entry errors.
                        </div>
                    </div>
                </div>     
                 <!-- 6. Charging Module -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature7" aria-expanded="false" aria-controls="feature6">
                           💳 Charging Module
                        </button>
                    </h2>
                    <div id="feature7" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/charging.png') }}" class="img-fluid mb-2" alt="Charging"><br> 
                            <strong>Definition:</strong>Automatically applies charges for medical services, procedures, and items used during patient care.<br><br>
                            <strong>Uses:</strong> Ensures accurate service costing, improves revenue capture, and eliminates manual charge entry errors.
                        </div>
                    </div>
                </div>     
                <!-- 5. Inventory Module -->
                <div class="accordion-item wow fadeInRight">
                    <h2 class="accordion-header " id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature8" aria-expanded="false" aria-controls="feature5">
                           📦 Inventory Module
                        </button>
                    </h2>
                    <div id="feature8" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#hisAccordion">
                        <div class="accordion-body">
                            <img src="{{ asset('images/inventory.png') }}" class="img-fluid mb-2" alt="Inventory"><br>
                            <strong>Definition:</strong> Monitors and manages hospital supplies, medicines, and equipment levels.<br><br>
                            <strong>Uses:</strong> Prevents stockouts, optimizes purchasing, and reduces wastage by tracking consumption trends.
                        </div>
                    </div>
                </div>        
        </div>           
    </div>
</div><br>
@endsection
