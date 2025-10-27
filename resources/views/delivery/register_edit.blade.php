@extends('layouts.base')
@section('title', 'Rider Registration')

@section('content')
    @if (session('message'))
        <div class="alert-success">{{ session('message') }}</div>
    @endif
    <div class="modern-form-wrapper">
        <div class="form-panel">
            <ul class="step-list" id="stepIndicator">
                <li class="active">1. Personal Info</li>
                <li>2. Vehicle & Address Info</li>
                <li>3. Documents</li>
            </ul>

            <form action="{{ route('delivery.update', $rider->id) }}" method="POST" enctype="multipart/form-data"
                class="modern-form" id="riderMultiStepForm">
                @csrf
                @method('PUT')
                <h2 class="modern-title">Join as a Rider & Get Verified</h2>

                {{-- Step 1: Personal Info --}}
                <div class="form-step active">
                    <div class="input-wrapper">
                        <input type="text" name="name" value="{{ $rider->name }}" class="modern-input"
                            value="{{ old('name') }}" required placeholder=" ">
                        <label class="floating-label">Full Name</label>
                        @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="email" name="email" class="modern-input" value="{{ $rider->email }}" required
                            placeholder=" ">
                        <label class="floating-label">Email Address</label>
                        @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="phone" class="modern-input" value="{{ $rider->phone }}" required
                            placeholder=" ">
                        <label class="floating-label">Phone Number</label>
                        @error('phone') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Step 2: Vehicle & Address Info --}}
                <div class="form-step">
                    <div class="input-wrapper">
                        <select name="vehicle" class="modern-input" required>
                            <option value="">Select Vehicle</option>
                            <option value="bike" {{ $rider->vehicle == 'bike' ? 'selected' : '' }}>Bike</option>
                            <option value="car" {{ $rider->vehicle == 'car' ? 'selected' : '' }}>Car</option>
                            <option value="scooter" {{ $rider->vehicle == 'scooter' ? 'selected' : '' }}>Scooter</option>
                        </select>
                        <label class="floating-label">Vehicle Type</label>
                        @error('vehicle') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    {{-- Address Fields --}}
                    <div class="input-wrapper">
                        <input type="text" name="shop_no" class="modern-input" value="{{ $rider->house_name }}"
                            placeholder=" ">
                        <label class="floating-label">House No / Name</label>
                        @error('shop_no') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="building_no" class="modern-input" value="{{ $rider['building_name/society']}}"
                            placeholder=" ">
                        <label class="floating-label">Building No/Name</label>
                        @error('building_no') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="area" class="modern-input" value="{{ $rider->area }}" placeholder=" ">
                        <label class="floating-label">Area</label>
                        @error('area') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="city" class="modern-input" value="{{ $rider->city }}" placeholder=" ">
                        <label class="floating-label">City</label>
                        @error('city') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

               {{-- Step 3: Documents --}}
                <div class="form-step">
                    <div class="input-wrapper">
                        @if($rider->id_document)
                            <div style="overflow: hidden;"><a href="{{ asset('storage/' . $rider->id_document) }}"
                                    target="_blank" class="view-image-link">View Existing File</a>
                            </div>
                        @endif

                        <label class="floating-label">ID Document (Passport / National ID)</label>
                        <input type="file" name="id_document" class="modern-input">
                        @error('id_document') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        @if($rider->license_document)
                            <div style="overflow: hidden;"><a href="{{ asset('storage/' . $rider->license_document) }}"
                                    target="_blank" class="view-image-link">View Existing File</a>
                            </div>
                        @endif <input type="file" name="license_document" class="modern-input">
                        <label class="floating-label">Driving License</label>
                        @error('license_document') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        @if($rider->vehicle_document)
                            <div style="overflow: hidden;"><a href="{{ asset('storage/' . $rider->vehicle_document) }}"
                                    target="_blank" class="view-image-link">View Existing File</a>
                            </div>
                        @endif<input type="file" name="vehicle_document" class="modern-input">
                        <label class="floating-label">Vehicle Info (Registration / Insurance)</label>
                        @error('vehicle_document') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>


                <div class="form-buttons">
                    <button type="button" class="modern-submit" onclick="prevStep()" id="prevBtn"
                        style="display:none">Back</button>
                    <button type="button" class="modern-submit" onclick="nextStep()" id="nextBtn">Next</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll('.form-step');
        const indicators = document.querySelectorAll('.step-list li');

        function showStep(n) {
            steps.forEach((step, i) => step.classList.toggle('active', i === n));
            indicators.forEach((li, i) => li.classList.toggle('active', i === n));
            document.getElementById('prevBtn').style.display = n > 0 ? 'inline-block' : 'none';
            document.getElementById('nextBtn').textContent = (n === steps.length - 1) ? 'Submit' : 'Next';
        }

        function nextStep() {
            if (currentStep === steps.length - 1) {
                document.getElementById('riderMultiStepForm').submit();
            } else {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        }

        showStep(currentStep);
    </script>

@endsection