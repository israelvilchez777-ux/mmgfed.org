<!-- resources/views/software-presentation.blade.php -->

@extends('layouts.app')

@section('title', 'Software Presentation')

@section('content')
<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center" style="margin-top:100px;">
        <h1 class="fw-bold">E - KONSULTA</h1>
        <p class="text-muted">Empowering your workflow with intuitive and efficient software.</p>
    </div>
    <!-- SOFTWARE 3 -->
    <!-- SOFTWARE 3: Hospital Information System -->
<div class="row align-items-center mb-2">
    <div class="col-md-6 text-center" style="margin-top:-150px;">
        <img src="{{ asset('assets/images/gif/ekunsulta.gif') }}" 
             alt="Hospital Information System Logo" 
             class="img-fluid mb-3 wow fadeInUp" 
             style="max-height: 100px;">
        <h3 class="fw-bold">E-KONSULTA</h3>
        <p class="text-muted">
            A comprehensive solution for hospital operations, combining patient care management with robust financial tracking and accounting features.
        </p>
    </div>

    <div class="col-md-6">
    <div class="accordion mt-5 wow fadeIn" id="philhealthAccordion">
        <div class="text-center fw-bold py-2 wow bounceIn" style="margin-top:-50px;">
            <h4 class="text-white">KEY FEATURES</h4>
        </div><br>

         <div class="accordion-item wow fadeInRight" >
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature1" aria-expanded="false" aria-controls="feature1">
                  ✅ Easy to Check Registration
                </button>
            </h2>
            <div id="feature1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Members can check the repatient registration anytime online through E-Konsulta <br>
                    <strong>Importance:</strong> Saves time, avoids long lines, and makes healthcare accessible even to those in remote areas.
                </div>
            </div>
        </div>

        <!-- 2 -->
        <div class="accordion-item wow fadeInRight" >
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature2" aria-expanded="false" aria-controls="feature2" >
                   📂 Digital Health Records
                </button>
            </h2>
            <div id="feature2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> All consultations, diagnostic results, and prescriptions are securely stored in a centralized system.<br>
                    <strong>Importance:</strong> Prevents loss of records, supports better follow-up care, and builds towards a unified national health record.
                </div>
            </div>
        </div>

        <!-- 3 -->
        <div class="accordion-item wow fadeInRight" >
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature3" aria-expanded="false" aria-controls="feature3" >
                  🔒 Secure System
                </button>
            </h2>
            <div id="feature3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Integrates with the PhilSys Digital National ID for reliable identity verification and ensures strict compliance with data privacy laws.<br>
                    <strong>Importance:</strong> Protects sensitive patient data and prevents fraudulent claims, giving both patients and providers confidence in the system.
                </div>
            </div>
        </div>

        <!-- 4 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature4" aria-expanded="false" aria-controls="feature4">
                    💊 Comprehensive Services
                </button>
            </h2>
            <div id="feature4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Covers primary care services such as general consultations, pediatrics, OB-GYN, preventive screening, diagnostic tests, and essential medicines.<br>
                    <strong>Importance:</strong> Provides holistic care in one system, reducing the need for multiple appointments or facilities.
                </div>
            </div>
        </div>

        <!-- 5 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature5" aria-expanded="false" aria-controls="feature5">
                   🧪 Laboratory and Diagnostic Results
                </button>
            </h2>
            <div id="feature5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Stores lab test results, X-rays, MRIs, and other diagnostic images with interpretation.<br>
                    <strong>Importance:</strong> Provides quick access to test results, reducing delays in diagnosis and treatment.
                </div>
            </div>
        </div>

        <!-- 6 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature6" aria-expanded="false" aria-controls="feature6">
                   💰 Affordable & Inclusive
                </button>
            </h2>
            <div id="feature6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Many services are covered under the PhilHealth Konsulta Package, minimizing out-of-pocket expenses, especially for marginalized families.<br>
                    <strong>Importance:</strong> Promotes universal healthcare access, ensuring that even low-income sectors can receive quality healthcare without financial strain.
                </div>
            </div>
        </div>

    </div>
</div>

</div><br>
@endsection
