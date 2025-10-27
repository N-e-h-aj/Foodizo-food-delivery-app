@extends('layouts.restaurant')
@section('title','add timing section')

@section('content')
     <div class="form-panel">
        <form method="POST" action="{{ route('Timing.update',$rest_timing->id)}}" class="modern-form">
            @csrf
@method('patch')
            <h2 class="modern-title">Add Timing</h2>

            <div class="input-wrapper">
                <input type="time" id="otime" value="{{$rest_timing->opentime}}" name="otime" class="modern-input" required />
                <label for="otime" class="floating-label">Open time</label>
                @error('otime') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
            <input type="time" id="ctime" name="ctime" value="{{$rest_timing->closetime}}" class="modern-input" required />
<label for="ctime" class="floating-label">Close time</label>
                @error('ctime') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <select name="open24" id="open24" class="modern-input">
                    <option value="1" {{ $rest_timing->open_for_24_hours === 1 ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ $rest_timing->open_for_24_hours === 0 ? 'selected' : '' }}>No</option>
                </select>
                <label for="open24" class="floating-label">Is open for 24 Hours</label>
                @error('open24') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="input-wrapper">
                <select name="day" id="day" class="modern-input">
                    <option value="monday" {{$day = $rest_timing->week_of === 'monday' ? 'selected' : '' }}>Monday</option>
                    <option value="tuesday" {{$day = $rest_timing->week_of === 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                    <option value="wendesday" {{$day = $rest_timing->week_of === 'wendesday' ? 'selected' : '' }}>Wendesday</option>
                    <option value="thursday" {{$day = $rest_timing->week_of === 'thursday' ? 'selected' : '' }}>Thursday</option>
                    <option value="friday" {{$day = $rest_timing->week_of === 'friday' ? 'selected' : '' }}>Friday</option>
                    <option value="saturday" {{$day = $rest_timing->week_of === 'saturday' ? 'selected' : '' }}>Saturday</option>
                    <option value="sunday" {{$day = $rest_timing->week_of === 'sunday' ? 'selected' : '' }}>Sunday</option>
                </select>
                <label for="day" class="floating-label">Week off day</label>
                @error('day') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="modern-submit">Update</button>
        </form>
    </div>
</div>

@endsection