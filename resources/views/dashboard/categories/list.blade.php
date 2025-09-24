@extends('layout.main')
 
@section('title', '- Products')

@section('location')
  <x-page-label label="Dashboard / Products / List" />
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Products" :linkButtonShow="true" linkButtonLabel="Add Product" linkButtonLocation="/dashboard/products/shop/reate">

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
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $row)
                            <tr class="hover:bg-gray-200">
                                <td>{{ $row->firstname }}</td>
                                <td>{{ $row->middlename }}</td>
                                <td>{{ $row->lastname }}</td>
                                <td>{{ date("m/d/Y",strtotime($row->birthday)) }}</td>
                                <td>{{ $row->gender == 1 ? 'Male':'Female' }}</td>
                                <td>Active</td>
                                <td class="flex gap-1 flex-col">
                                    @if(Session::get('user')['user_role_id'] == 1)
                                        <x-action-link 
                                            link="/dashboard/patients/{{$row->slug}}/edit" 
                                            type="edit"/>
                                    @endif
                                    <x-action-link 
                                        link="/dashboard/patients/{{$row->slug}}/view" 
                                        type="view"/>
                               </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                        <th>Image</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
        </x-option-container>

    </x-main-container>
@endsection