@extends('layouts.base')

@section("content")
   @if(session('message'))
            <div class="alert-success">{{ session('message') }}</div>
        @endif
    <div class="modern-form-wrapper">


        <div class="form-panel">

            <ul class="step-list" id="stepIndicator">
                <li class="active">1. Basic Info</li>
                <li>2. Adress Details</li>
                <li>3. Operational Details</li>
                <li>4. Documents</li>
                <li>5. Timings & Status</li>
            </ul>

            <form method="POST" action="{{ route('restaurant.store') }}" enctype="multipart/form-data" class="modern-form"
                id="multiStepForm">
                @csrf
                <h2 class="modern-title">Partner With Us</h2>

                {{-- Step 1 --}}
                <div class="form-step active">
                    <div class="input-wrapper">
                        <select class="modern-input" name="user_id" required>
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select><label class="floating-label">User_ID</label>
                        @error('User_ID') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="owner_name" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Owner Name</label>
                        @error('owner_name') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-wrapper">
                        <input type="text" name="restaurant_name" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Restaurant Name</label>
                        @error('restaurant_name') <span class="error-msg">{{ $message }}</span> @enderror

                    </div>
                    <div class="input-wrapper">
                        <input type="tel" name="mobile" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Mobile Number</label>
                        @error('mobile') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="tel" name="rest_mobile" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Restaurant Mobile Number</label>
                        @error('rest_mobile') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                </div>

                {{-- Step 2 --}}
                <div class="form-step">
                    <div class="input-wrapper">
                        <input type="text" name="shop_name" class="modern-input" require placeholder=" ">
                        <label class="floating-label">Bulding No/Shop No.</label>

                        @error('shop_name') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="tower" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Building Name</label>
                        @error('tower') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="area" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Area /Landmark /Sector</label>
                        @error('area') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="city" class="modern-input" required placeholder=" ">
                        <label class="floating-label">City</label>
                        @error('city') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>


                </div>


                {{-- Step 3 --}}

                <div class="form-step">
                    <div class="input-wrapper">
                        <input type="text" name="pan_no" class="modern-input" required placeholder=" ">
                        <label class="floating-label">PAN Number</label>
                        @error('pan') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="fssai_no" class="modern-input" placeholder=" ">
                        <label class="floating-label">FSSAI License</label>

                        @error('fssai') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="gst" class="modern-input" placeholder=" ">
                        <label class="floating-label">GST Number</label>
                        @error('gst') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="bank" class="modern-input" required placeholder=" ">
                        <label class="floating-label">Bank Account Number</label>
                        @error('bank') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="text" name="ifsc" class="modern-input" required placeholder=" ">
                        <label class="floating-label">IFSC Number</label>
                        @error('bank') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Step 4 --}}
                <div class="form-step">
                    <div class="input-wrapper">
                        <input type="file" name="pan_doc" class="modern-input" required placeholder=" ">
                        <label class="floating-label">PAN Card</label>
                        @error('pan_doc') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <input type="file" name="fssai_doc" class="modern-input" placeholder=" ">
                        <label class="floating-label">FSSAI License</label>
                        @error('fssai_doc') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <label class="floating-label">Menu Image</label>
                        <input type="file" name="menuImage" class="modern-input">
                        @error('menuImage') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <label class="floating-label">Profile Food Image</label>
                        <input type="file" name="profileImage" class="modern-input">
                        @error('profileImage') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>


                </div>

                <div class="form-step">
                    <div class="input-wrapper">
                        <input type="time" id="otime" name="open_time"
                            class="modern-input" required />
                        <label for="otime" class="floating-label">Open time</label>
                        @error('otime') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-wrapper">
                        <input type="time" id="ctime" name="close_time" class="modern-input" required />
                        <label for="ctime" class="floating-label">Close time</label>
                        @error('ctime') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-wrapper">
                        <select name="verified" class="modern-input" required>
                            <option value="">--Select Status--</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                        </select><label class="floating-label">Status</label>
                        @error('User_ID') <span class="error-msg">{{ $message }}</span> @enderror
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
                document.getElementById('multiStepForm').submit();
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