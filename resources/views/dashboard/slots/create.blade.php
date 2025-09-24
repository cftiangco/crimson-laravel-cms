@extends('layout.main')
 
@section('title', '- Slot')

@section('location')
  <x-page-label label="Dashboard / Utilities / Slot / Create" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Create Slot">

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

            @if(Session::has('fail'))
                <div class="mt-5">
                    <p class="text-red-500">{!! Session::get('fail') !!}</p>
                </div>
            @endif
            
            <x-form-container method="POST" action="/dashboard/utilities/slots/create">
                @csrf
                    
                <x-dropdown label="Procedure" name="procedure_id">
                    @foreach($procedures as $row)
                        <x-dropdown-option label="{{$row->description}}" value="{{$row->id}}"/>
                    @endforeach
                </x-dropdown>

                <x-field-container>
                    <x-text-box
                        type="date" 
                        label="Date" 
                        value="{{ old('schedule_date') }}" 
                        placeHolder="Date" 
                        name="schedule_date"/>

                    <x-text-box
                        type="number" 
                        label="No. of Slot" 
                        value="{{ old('number_of_slots') }}" 
                        placeHolder="0" 
                        name="number_of_slots"/>
                </x-field-container>

                <x-reg-submit-button 
                    label="Submit"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection