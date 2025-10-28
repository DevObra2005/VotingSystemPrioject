@extends('layout.student')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Student Information Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 mx-auto text-center">
                <div class="card-header bg-success text-white fw-semibold rounded-top-4">
                    <i class="bi bi-person-badge me-2"></i> Student Information
                </div>
                <div class="card-body p-4 d-flex flex-column align-items-center">
                    <!-- Full Name -->
                    <div class="mb-3 text-center">
                        <i class="bi bi-person-circle text-success fs-3 mb-2"></i>
                        <p class="fw-semibold mb-1 text-muted">Full Name</p>
                        <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                    </div>

                    <!-- Grade Level -->
                    <div class="mb-3 text-center">
                        <i class="bi bi-mortarboard text-success fs-3 mb-2"></i>
                        <p class="fw-semibold mb-1 text-muted">Grade Level</p>
                        <h5 class="mb-0">{{ Auth::user()->grade }}</h5>
                    </div>

                    <!-- Section -->
                    <div class="mb-0 text-center">
                        <i class="bi bi-collection text-success fs-3 mb-2"></i>
                        <p class="fw-semibold mb-1 text-muted">Section</p>
                        <h5 class="mb-0">{{ Auth::user()->section}}</h5>
                    </div>
                </div>
            </div>

            <!-- Footer Card -->
            <div class="card border-0 shadow-sm rounded-4 mt-4 text-center p-4 bg-light mx-auto">
                <p class="mb-0 text-muted">
                    <i class="bi bi-info-circle me-2"></i>
                    Need to update your information? Contact your school administrator.
                </p>
            </div>

        </div>
    </div>
</div>
@endsection
