@extends('layouts.restaurant')
@section('title','add timing section')

@section('content')
     <div class="form-panel">
        <form method="POST" action="{{ route('Timing.store')}}" class="modern-form">
            @csrf

            <h2 class="modern-title">Add Timing</h2>

            <div class="input-wrapper">
                <input type="time" id="otime" name="otime" class="modern-input" required />
                <label for="otime" class="floating-label">Open time</label>
                @error('otime') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
            <input type="time" id="ctime" name="ctime" class="modern-input" required />
<label for="ctime" class="floating-label">Close time</label>
                @error('ctime') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <select name="open24" id="open24" class="modern-input">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
                <label for="open24" class="floating-label">Is open for 24Hours</label>
                @error('open24') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <select name="day" id="day" class="modern-input">
                    <option value="monday">Monday</option>
                    <option value="tuesday">Tuesday</option>
                    <option value="wendesday">Wendesday</option>
                    <option value="thursday">Thursday</option>
                    <option value="friday">Friday</option>
                    <option value="saturday">Saturday</option>
                    <option value="sunday">Sunday</option>
                </select>
                <label for="day" class="floating-label">Week off day</label>
                @error('day') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="modern-submit">ADD</button>
        </form>
    </div>
</div>

@endsection