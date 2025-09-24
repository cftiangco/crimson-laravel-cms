@extends('layout.main')
 
@section('title', '- Booking')

@section('location')
  <x-page-label label="Dashboard / Booking / {{$type->description}} / Edit" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Edit Schedule">

            @if ($errors->any())
                <div class="mt-5">
                @foreach($errors->all() as $err)
                    <p class="text-red-500">{{$err}}</p>
                @endforeach
                </div>
            @endif

            @if(Session::has('success'))
                <div class="mt-5">
                    <p class="text-green-500">{!! Session::get('success') !!}</p>
                </div>
            @endif
            
            <x-form-container method="POST" action="/dashboard/booking/{{$booking->type_id}}/edit/{{$booking->id}}">
                @csrf
                @method('PUT')
                <input type="hidden" value="{{$booking->id}}" name="id">
                <x-field-container>
                    <input type="hidden" name="patient_id" value="{{$booking->patient_id}}" id="pid">
                    <input type="hidden" name="type_id" value="{{$booking->type_id}}">
                    <x-text-box label="Patient" value="{{ $booking->patient_id . ': ' . $booking->lastname .', ' . $booking->firstname . ' ' . $booking->middlename }}" placeHolder="Patient's name (read-only)" name="patient" :readOnly="true" id="patient"/>

                    <x-dropdown label="Booking Status" name="booking_status_id">
                        @foreach($bookingStatus as $row)
                            <x-dropdown-option
                                :isSelected="$booking->booking_status_id == $row->id ? 'selected':'' "   
                                label="{{$row->description}}" 
                                value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                </x-field-container>

                <x-field-container>

                    <x-dropdown label="Doctor" name="doctor_id">
                        <x-dropdown-option label="N/A" value=""/>
                        @foreach($doctors as $row)
                            <x-dropdown-option
                                :isSelected="$booking->doctor_id == $row->id ? 'selected':'' "    
                                label="{{$row->id}} : {{$row->lastname}}, {{$row->firstname}} {{$row->middlename}}" 
                                value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                    <x-dropdown label="Procedure" name="procedure_id">
                        <x-dropdown-option label="N/A" value=""/>
                        @foreach($procedures as $row)
                            <x-dropdown-option
                                :isSelected="$booking->procedure_id == $row->id ? 'selected':'' "    
                                label="{{$row->description}}" 
                                value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                    <x-text-box label="Doctor Request Link" value="{{ $booking->doctor_request_link }}" placeHolder="Doctor Request Link" name="doctor_request_link" type="text"/>
                </x-field-container>

                <x-field-container>
                    <x-text-box label="Date" value="{{ $booking->schedule_date }}" placeHolder="Date" name="schedule_date" type="date"/>
                    <x-text-box label="Start Time" value="{{ $booking->schedule_stime }}" placeHolder="Start Time" type="time" name="schedule_stime"/>
                    <x-text-box label="End Time" value="{{ $booking->schedule_etime }}" placeHolder="End Time" type="time" name="schedule_etime"/>
                </x-field-container>
                
                <x-field-container>
                    <x-text-area
                        id="description" 
                        label="Description"
                        name="description"
                        value="{!! $booking->description !!}"
                    />
                </x-field-container>

                <x-field-container>
                    <x-text-area
                        id="remarks" 
                        label="Remarks"
                        name="remarks"
                        value="{!! $booking->remarks !!}"
                    />
                </x-field-container>
                
                <x-reg-submit-button 
                    label="Update"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection

@section('js')
    <script>
        CKEDITOR.replace('description', {
            width: '100%',
        });
        CKEDITOR.replace('remarks', {
            width: '100%',
        });
    </script>
@endsection
