@extends('layout.main')
 
@section('title', '- Professors')

@section('location')
  <x-page-label label="Dashboard / Users / List" />
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Users" :linkButtonShow="true" linkButtonLabel="Add User" linkButtonLocation="/dashboard/users/create">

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
        
            <div class="w-full overflow-y-auto md:overflow-y-visible">
                <table id="data-table" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>First name</th>
                            <th>Middle name</th>
                            <th>Last name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $row)
                            <tr>
                                <td>{{$row->first_name}}</td>
                                <td>{{$row->middle_name}}</td>
                                <td>{{$row->last_name}}</td>
                                <td>{{$row->email}}</td>
                                <td>{{$row->role}}</td>
                                <td>{{$row->status}}</td>
                                <td class="flex gap-1 flex-col">
                                    <x-action-link 
                                        link="/dashboard/users/{{$row->id}}/edit" 
                                        type="edit"/>
                                    <x-action-link 
                                        link="/dashboard/users/{{$row->id}}/reset" 
                                        type="reset"/>
                               </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>First name</th>
                            <th>Middle name</th>
                            <th>Last name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
        </x-option-container>

    </x-main-container>
@endsection