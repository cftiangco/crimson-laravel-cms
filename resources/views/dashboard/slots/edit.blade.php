@extends('layout.main')
 
@section('title', '- Slot')

@section('location')
  <x-page-label label="Dashboard / Utilities / Slot / Edit" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Edit Slot">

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
            
            <x-form-container method="POST" action="/dashboard/utilities/slots/{{$procedureId}}/list/{{$slot->id}}/edit">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{$slot->id}}">
                <x-dropdown label="Procedure" name="procedure_id">
                    @foreach($procedures as $row)
                        <x-dropdown-option
                            :isSelected="$slot->procedure_id == $row->id ? 'selected':'' "   
                            label="{{$row->description}}" 
                            value="{{$row->id}}"/>
                    @endforeach
                </x-dropdown>

                <x-field-container>
                    <x-text-box
                        :readOnly="true"
                        type="date" 
                        label="Date" 
                        value="{{ $slot->schedule_date }}" 
                        placeHolder="Date" 
                        name="schedule_date"/>

                    <x-text-box
                        type="number" 
                        label="No. of Slot" 
                        value="{{ $slot->number_of_slots }}" 
                        placeHolder="0" 
                        name="number_of_slots"/>
                </x-field-container>

                <x-reg-submit-button 
                    label="Update"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection