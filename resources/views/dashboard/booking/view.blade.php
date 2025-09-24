@extends('layout.main')
 
@section('title', '- Dashboard')

@section('location')
    <div class="w-full h-12 bg-gray-100 flex items-center">
        <h4 class="ms-4 tracking-wide font-semibold text-gray-500 text-sm">Dashboard / Booking / View</h4>
    </div>
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Status: {{$booking->status}}">
        
            <x-container>
                <x-heading title="Personal Information">
                    
                    <x-information 
                        label="Patient ID"
                        :value="$booking->patient_id"
                    />

                    <x-information 
                        label="Patient Name"
                        :value="strtoupper($booking->patient_name)"
                    />

                    <x-information 
                        label="Patient Birthday"
                        :value="$booking->patient_birthday"
                    />

                    <x-information 
                        label="Gender"
                        :value="$booking->patient_gender == 1 ? 'Male':'Female'"
                    />

                    <x-information 
                        label="Email"
                        :value="$booking->patient_email"
                    />

                    <x-information 
                        label="Contact Number"
                        :value="'+63' . $booking->patient_contactNo"
                    />

                    <x-information 
                        label="Address"
                        :value="$booking->patient_address"
                    />


                </x-heading>

                <x-heading title="Book Details ({{$booking->type}})" :actionLink="true" actionLinkLabel="Edit Record" actionLinkURL="/dashboard/booking/{{$booking->procedure_id}}/edit/{{$booking->id}}">
                    <x-information 
                        label="Booking ID"
                        :value="$booking->id"
                    />

                    <x-information 
                        label="Doctor"
                        :value="strtoupper($booking->doctor)"
                    />

                    <x-information 
                        label="Type"
                        :value="$booking->type"
                    />

                    <x-information 
                        label="Procedure"
                        :value="$booking->procedure"
                    />
                    
                    <x-information 
                        label="Date"
                        :value="$booking->schedule"
                    />

                    <x-information 
                        label="Time"
                        :value="$booking->stime . ' to ' . $booking->etime"
                    />

                    <x-information 
                        label="Doctor Request Link"
                        :value="$booking->doctor_request_link"
                    />

                    <x-information
                        :isEditor="true" 
                        label="Description"
                        :value="$booking->description"
                    />

                    <x-information
                        :isEditor="true"  
                        label="Remarks"
                        :value="$booking->remarks"
                    />

                    <x-information 
                        label="Booked By"
                        :value="$booking->user"
                    />

                    <x-information 
                        label="Date Encoded"
                        :value="$booking->tstamp"
                    />

                </x-heading>
                
                    
            </x-container>
   
            
        </x-option-container>
    </x-main-container>
@endsection