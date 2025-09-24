@extends('layout.main')
 
@section('title', '- Patients')

@section('location')
  <x-page-label label="Dashboard / Patients / Edit" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Edit Patient">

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
            
            <x-form-container method="POST" action="/dashboard/patients/{{$patient->slug}}/edit">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{$patient->slug}}">

                <x-field-container>
                    <x-text-box label="First Name" value="{{ $patient->firstname }}" placeHolder="First Name" name="firstname"/>
                    <x-text-box label="Middle Name" value="{{ $patient->middlename }}" placeHolder="Middle Name" name="middlename"/>
                    <x-text-box label="Last Name" value="{{  $patient->lastname }}" placeHolder="lastname Name" name="lastname"/>
                </x-field-container>

                <x-field-container>

                    <x-text-box label="Birthday" value="{{  $patient->birthday }}" placeHolder="Birthday" name="birthday" type="date"/>
                    
                    <x-dropdown label="Gender" name="gender">
                        <x-dropdown-option 
                            label="Male"
                            :isSelected="$patient->gender == 1 ? 'selected':'' "  
                            value="1"/>
                        <x-dropdown-option 
                            label="Female"
                            :isSelected="$patient->gender == 2 ? 'selected':'' "   
                            value="2"/>
                    </x-dropdown>

                </x-field-container>

                <x-field-container>

                    <x-contact-textbox 
                        label="Contact No." 
                        value="{{  $patient->contactNo }}" 
                        placeHolder="Contact No" 
                        name="contactNo"
                        :withIcon="true"
                    >
                        <span class="text-gray-600 text-md w-2">+63</span>
                    </x-contact-textbox>
                    
                    <x-text-box label="Email" value="{{  $patient->email }}" placeHolder="Email" name="email" type="email" />

                   
                </x-field-container>
                
                <x-field-container>
                    <x-text-area 
                        label="Address"
                        name="address"
                        value="{{  $patient->address }}"
                    />
                </x-field-container>
                

                <x-reg-submit-button 
                    label="Update"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection