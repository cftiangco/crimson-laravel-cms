@extends('layout.main')
 
@section('title', '- Utilities')

@section('location')
  <x-page-label label="Dashboard / Utilities" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Manage Utilities">
            
            <x-admin-container>

                <div class="grid grid-cols-2 gap-x-1 gap-y-2 md:gap-x-10 md:gap-y-5">
                    @if(Session::get('user')['user_role_id'] == 1)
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
                        icon="fa-solid fa-file-circle-check"
                        label="Procedures"
                        description="This will list all of procedures"
                        link="/dashboard/utilities/procedures/list"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Procedure"
                        description="Add a new Procedure here"
                        link="/dashboard/utilities/procedures/create"
                    />

                    <x-option-item 
                        icon="fa-solid fa-file-circle-check"
                        label="Specializations"
                        description="This will list all of specializations"
                        link="/dashboard/utilities/specializations/list"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Specialization"
                        description="Add a new Specialization here"
                        link="/dashboard/utilities/specializations/create"
                    />
                    @endif

                    <x-option-item 
                        icon="fa-solid fa-file-circle-check"
                        label="Slots"
                        description="This will list all slots"
                        link="/dashboard/utilities/slots/list"
                    />

                    @if(Session::get('user')['user_role_id'] == 1)
                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Slot"
                        description="Add a new Slot here"
                        link="/dashboard/utilities/slots/create"
                    />
                    @endif

                </div>
                
            </x-admin-container>
            
        </x-option-container>

    </x-main-container>
@endsection