<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{route('admin.postupdatesupplier', $supplier->id)}}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="exampleInputEmail1">Supplier Name</label>
                            <input type="text" class="form-control" name="supplier_name" value={{$supplier->supplier_name}}>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Supplier Contact</label>
                            <input type="text" class="form-control" id="exampleInputPassword1" name="supplier_contact" value={{$supplier->supplier_contact}}>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Supplier</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
