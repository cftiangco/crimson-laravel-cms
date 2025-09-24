@extends('layout.main')
 
@section('title', '- Booking')

@section('location')
  <x-page-label label="Dashboard / Booking / {{$type->description}} / Add" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Add New Schedule" :actionButtonShow="true" actionButtonLabel="Search Patient" actionButtonId="search-patient">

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
            
            <x-form-container method="POST" action="/dashboard/booking/{{$type->id}}/new">
                @csrf

                <x-field-container>
                    <input type="hidden" name="patient_id" value="{{old('patient_id')}}" id="pid">
                    <input type="hidden" name="type_id" value="{{$type->id}}">
                    <x-text-box label="Patient" value="{{ old('patient') }}" placeHolder="Patient's name (read-only)" name="patient" :readOnly="true" id="patient"/>

                    <x-dropdown label="Booking Status" name="booking_status_id">
                        @foreach($bookingStatus as $row)
                            <x-dropdown-option label="{{$row->description}}" value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                </x-field-container>

                <x-field-container>

                    <x-dropdown label="Doctor" name="doctor_id">
                        <x-dropdown-option label="N/A" value="0"/>
                        @foreach($doctors as $row)
                            <x-dropdown-option
                                :isSelected="old('doctor_id') == $row->id ? 'selected' : ''"  
                                label="{{$row->id}} : {{$row->lastname}}, {{$row->firstname}} {{$row->middlename}}" 
                                value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                    <x-dropdown label="Procedure" name="procedure_id">
                        @foreach($procedures as $row)
                            <x-dropdown-option
                                :isSelected="old('procedure_id') == $row->id ? 'selected' : ''" 
                                label="{{$row->description}}" 
                                value="{{$row->id}}"
                            />
                        @endforeach
                    </x-dropdown>

                    <x-text-box label="Doctor Request Link" value="{{ old('doctor_request_link') }}" placeHolder="Doctor Request Link" name="doctor_request_link" type="text"/>
                </x-field-container>

                <x-field-container>
                    <x-text-box label="Date" value="{{ old('schedule_date') }}" placeHolder="Date" name="schedule_date" type="date"/>
                    <x-text-box label="Start Time" value="{{ old('schedule_stime') }}" placeHolder="Start Time" type="time" name="schedule_stime"/>
                    <x-text-box label="End Time" value="{{ old('schedule_etime') }}" placeHolder="End Time" type="time" name="schedule_etime"/>
                </x-field-container>
                
                <x-field-container>
                    <x-text-area 
                        label="Description"
                        name="description"
                        value="{!! old('description') !!}"
                        id="description"
                    />
                </x-field-container>

                <x-field-container>
                    <x-text-area 
                        label="Remarks"
                        name="remarks"
                        value="{!! old('remarks') !!}"
                        id="remarks"
                    />
                </x-field-container>
                
                <x-reg-submit-button 
                    label="Submit"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection

@section('modal')
<x-modal-container id="modal" additionalClass="hidden">
    <div class="mb-3 flex justify-end items-center">
        <button class="py-1 px-2 text-xl" id="btn-close">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>
    <div class="w-full overflow-x-auto">
        <table id="data-table" class="w-full" style="width:100%">
            <thead class="w-full">
                <tr class="w-full">
                    <th>First name</th>
                    <th>Middle name</th>
                    <th>Last name</th>
                    <th>Birthday</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="w-full" id="table-body">
                @foreach ($patients as $row)
                    <tr class="hover:bg-gray-200">
                        <td>{{$row->firstname}}</td>
                        <td>{{$row->middlename}}</td>
                        <td>{{$row->lastname}}</td>
                        <td>{{ date("m/d/Y",strtotime($row->birthday)) }}</td>
                        <td class="flex gap-1 flex-col">
                            <button 
                                class="bg-black py-1 px-2 text-white rounded font-bold btn-add" 
                                data-id="{{$row->id}}"
                                data-patient="{{$row->id}} : {{$row->lastname}}, {{$row->firstname}} {{$row->middlename}}"
                            >Add</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>First name</th>
                    <th>Middle name</th>
                    <th>Last name</th>
                    <th>Birthday</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>
    </div>
</x-modal-container>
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

    <script>

        $(document).ready(function() {

            $("#search-patient").click(function() {
                $("#modal").removeClass("hidden");
            });

            $("#btn-close").click(function() {
                $("#modal").addClass("hidden");
            });

            $("#table-body").on("click", ".btn-add", function() {
                let pid = $(this).data("id");
                let patient = $(this).data("patient");
            
                if(confirm("Are you sure you want to add this Patient?")) {
                    $('#pid').val(pid);
                    $('#patient').val(patient);
                    $("#modal").addClass("hidden");
                }


            });

        });
    </script>
@endsection
