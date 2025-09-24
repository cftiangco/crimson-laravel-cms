@extends('layout.main')
 
@section('title', '- Products')

@section('location')
  <x-page-label label="Dashboard / Shop" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Manage Shop">
            
            <x-admin-container>
                <div class="grid grid-cols-2 gap-x-1 gap-y-2 md:gap-x-10 md:gap-y-5">
                    <x-option-item 
                        icon="fa-solid fa-list"
                        label="Products"
                        description="This will list all Products"
                        link="/dashboard/shop/products/list"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Product"
                        description="Add a new Product here"
                        link="/dashboard/shop/products/create"
                    />
                    <x-option-item 
                        icon="fa-solid fa-list"
                        label="Categories"
                        description="This will list all Categories"
                        link="/dashboard/shop/categories/list"
                    />

                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Category"
                        description="Add a new Category here"
                        link="/dashboard/shop/categories/create"
                    />
                </div>
                
            </x-admin-container>
            
        </x-option-container>

    </x-main-container>
@endsection