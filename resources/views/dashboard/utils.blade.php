@extends('layout.main')
 
@section('title', '- Utilities')

@section('location')
  <x-page-label label="Dashboard / Utilities" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Sample Modal" :actionButtonShow="true" actionButtonLabel="Option Container Modal" actionButtonId="search-patient">
            {{-- modal --}}
        </x-option-container>

        <x-option-container label="Forms">
            
            <x-admin-container>
    
                <x-form-container method="POST" action="/dashboard/users/create">
                @csrf

                <x-field-container>
                    <x-text-box label="First Name" value="{{ old('firstname') }}" placeHolder="First Name" name="firstname"/>
                    <x-text-box label="Middle Name" value="{{ old('middlename') }}" placeHolder="Middle Name" name="middlename"/>
                </x-field-container>

                <x-field-container>
                    <x-text-box label="Email" value="{{ old('email') }}" placeHolder="Email" name="email" type="email"/>
                   
                    <x-dropdown label="User role" name="user_role_id">
                        <x-dropdown-option label="Admin" value="1"/>
                        <x-dropdown-option label="User" value="2"/>
                    </x-dropdown>

                </x-field-container>

                <x-field-container>

                    <x-text-box label="Birthday" value="{{ old('birthday') }}" placeHolder="Birthday" name="birthday" type="date"/>
                    
                    <x-dropdown label="Gender" name="gender">
                        <x-dropdown-option label="Male" value="1"/>
                        <x-dropdown-option label="Female" value="2"/>
                    </x-dropdown>

                </x-field-container>

                <x-field-container>
                    <x-text-area 
                        label="Address"
                        name="address"
                        value="{{ old('address') }}"
                    />
                </x-field-container>

                <x-field-container>
                    <x-text-box label="Date" value="{{ old('schedule_date') }}" placeHolder="Date" name="schedule_date" type="date"/>
                    <x-text-box label="Start Time" value="{{ old('schedule_stime') }}" placeHolder="Start Time" type="time" name="schedule_stime"/>
                    <x-text-box label="End Time" value="{{ old('schedule_etime') }}" placeHolder="End Time" type="time" name="schedule_etime"/>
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
                
            </x-admin-container>
            
        </x-option-container>


        <x-option-container label="Utilities">
            
            <x-admin-container>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-1 gap-y-2 md:gap-x-10 md:gap-y-5">
                    <x-option-item 
                        icon="fa-solid fa-file-circle-check"
                        label="Types"
                        description="This will list all Types"
                        link="/dashboard/utilities/types/list"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Type"
                        description="Add a new Type here"
                        link="/dashboard/utilities/types/create"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Type"
                        description="Add a new Type here"
                        link="/dashboard/utilities/types/create"
                    />

                </div>
                
            </x-admin-container>

            <x-admin-container>
                <x-information 
                        label="Patient ID"
                        :value="123"
                 />
            </x-admin-container>
            
        </x-option-container>

        <x-option-container label="Alerts">

            <x-admin-container>
    
            </x-admin-container>
            
        </x-option-container>

         <x-option-container label="Utilities">

            <x-admin-container>
        
            </x-admin-container>
            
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
                @foreach ([] as $row)
                    <tr class="hover:bg-gray-200">
                        <td>Crimson</td>
                        <td>Franco</td>
                        <td>Tiangco</td>
                        <td>January 1, 2001</td>
                        <td class="flex gap-1 flex-col">
                            <button 
                                class="bg-black py-1 px-2 text-white rounded font-bold btn-add" 
                                data-id="1"
                                data-patient="Crimsonen tiangco"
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

        });
    </script>
@endsection
