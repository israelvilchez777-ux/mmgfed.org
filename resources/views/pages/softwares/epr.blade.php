<!-- resources/views/software-presentation.blade.php -->

@extends('layouts.app')

@section('title', 'Software Presentation')

@section('content')
<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center" style="margin-top:100px;">
        <h1 class="fw-bold">E.P.R<br>Electronic Patient Record</h1>
        <p class="text-muted">Empowering your workflow with intuitive and efficient software.</p>
    </div>
    <!-- SOFTWARE 3 -->
    <!-- SOFTWARE 3: Hospital Information System -->
<div class="row align-items-center mb-2">
    <div class="col-md-6 text-center" style="margin-top:-350px;">
        <img src="{{ asset('assets/images/gif/epr.gif') }}" 
             alt="Hospital Information System Logo" 
             class="img-fluid mb-3 wow fadeInUp" 
             style="max-height: 100px;">
        <h3 class="fw-bold">E.P.R</h3>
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
                   🧍 Patient Demographics
                </button>
            </h2>
            <div id="feature1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Stores basic patient information such as name, age, gender, address, contact details, and unique patient ID.<br>
                    <strong>Importance:</strong> Ensures accurate identification of patients and reduces the risk of errors in treatment or billing.
                </div>
            </div>
        </div>

        <!-- 2 -->
        <div class="accordion-item wow fadeInRight" >
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature2" aria-expanded="false" aria-controls="feature2" >
                   📜 Medical History
                </button>
            </h2>
            <div id="feature2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Contains detailed records of past illnesses, surgeries, allergies, family history, and previous treatments.<br>
                    <strong>Importance:</strong> Helps healthcare providers make informed decisions by understanding a patient’s complete health background.
                </div>
            </div>
        </div>

        <!-- 3 -->
        <div class="accordion-item wow fadeInRight" >
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature3" aria-expanded="false" aria-controls="feature3" >
                   🩺 Clinical Notes
                </button>
            </h2>
            <div id="feature3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Digital notes from doctors, nurses, and other medical staff regarding diagnosis, treatment, and progress.<br>
                    <strong>Importance:</strong> Improves collaboration between healthcare providers and ensures continuity of care.
                </div>
            </div>
        </div>

        <!-- 4 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature4" aria-expanded="false" aria-controls="feature4">
                    💊 Medication Management
                </button>
            </h2>
            <div id="feature4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Lists prescribed medicines, dosages, schedules, and any drug allergies.<br>
                    <strong>Importance:</strong> Reduces the risk of medication errors and improves patient safety.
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
                   📅 Appointment Scheduling
                </button>
            </h2>
            <div id="feature6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Tracks and manages patient appointments, follow-ups, and cancellations.<br>
                    <strong>Importance:</strong> Enhances patient experience and improves clinic workflow efficiency.
                </div>
            </div>
        </div>

        <!-- 7 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingSeven">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature7" aria-expanded="false" aria-controls="feature7">
                   🔗 Integration with Other Systems
                </button>
            </h2>
            <div id="feature7" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Connects with pharmacy, radiology, and billing systems for seamless information flow.<br>
                    <strong>Importance:</strong> Prevents duplication of work and ensures all departments have updated patient information.
                </div>
            </div>
        </div>

        <!-- 8 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingEight">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature8" aria-expanded="false" aria-controls="feature8">
                   🔒 Data Security and Access Control
                </button>
            </h2>
            <div id="feature8" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Uses encryption, user authentication, and role-based access to protect patient information.<br>
                    <strong>Importance:</strong> Maintains confidentiality, complies with data protection laws, and builds patient trust.
                </div>
            </div>
        </div>

        <!-- 9 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingNine">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature9" aria-expanded="false" aria-controls="feature9">
                   🌐 Patient Portal
                </button>
            </h2>
            <div id="feature9" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> A secure online platform where patients can view their records, test results, and treatment plans.<br>
                    <strong>Importance:</strong> Empowers patients to take an active role in their healthcare.
                </div>
            </div>
        </div>

        <!-- 10 -->
        <div class="accordion-item wow fadeInRight">
            <h2 class="accordion-header" id="headingTen">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#feature10" aria-expanded="false" aria-controls="feature10">
                   📊 Analytics and Reporting
                </button>
            </h2>
            <div id="feature10" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#eprAccordion">
                <div class="accordion-body">
                    <strong>Description:</strong> Generates reports on patient outcomes, hospital performance, and disease trends.<br>
                    <strong>Importance:</strong> Supports evidence-based decision-making and healthcare planning.
                </div>
            </div>
        </div>

    </div>
</div>

</div><br>
@endsection
