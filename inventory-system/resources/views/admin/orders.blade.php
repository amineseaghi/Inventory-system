<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    {{-- Bootstrap 5 CSS (ila kan déja m-chargi f layout dyalek tqder t-haydou) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .product-card-img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            padding: 12px;
            background-color: #ffffff;
        }
        .product-card {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            overflow: hidden;
            background-color: #ffffff;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <div class="container-fluid mt-2">
                    <div class="row g-4 align-items-start">
                        <!-- Left side: Order / Balance -->
                        <div class="col-md-5">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-primary text-white py-2">
                                    <h5 class="mb-0 fw-normal">Order Summary</h5>
                                </div>
                                <div class="card-body p-3">
                                    <table class="table table-bordered table-sm align-middle mb-3">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $grand_total = 0;
                                            @endphp
                                            @foreach($orders as $order)
                                            <tr>
                                                <td>{{$order->product_name}}</td>
                                                <td style="width: 130px;">
                                                    <form action="{{route('admin.updatequantity',$order->id)}}" method="POST">
                                                        @csrf
                                                        <input type="number" name="product_quantity" class="form-control form-control-sm" value="{{$order->product_quantity}}" min="1">
                                                        <input class="btn btn-primary" type="submit" name="submit" value="update" >
                                                    </form>
                                                </td>
                                                <td>{{$order->product_price}}</td>
                                                @php
                                                    $total_price=$order->product_quantity*$order->product_price;
                                                    $grand_total+=$total_price;
                                                @endphp
                                                <td>
                                                    {{$total_price}}
                                                </td>
                                                <td><a href="{{route('admin.removeorder', $order->id)}}" class="btn btn-danger">Remove</a></td>

                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                                        <span class="fs-6 text-dark">Total Balance:</span>
                                        <span class="fs-6 text-success fw-medium">
                                            {{$grand_total}}
                                        </span>
                                    </div>

                                    <button type="button" class="btn btn-primary w-100" onclick="window.print()">
                                        Print Order
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right side: Product Cards -->
                        <div class="col-md-7">
                            <div class="row row-cols-1 row-cols-sm-2 g-3">
                                @foreach ($products as $product)
                                    <div class="col">
                                        <div class="product-card shadow-sm">
                                            <a href="{{route('admin.postorder', $product->id)}}" class="d-block text-center">
                                                <img src="{{asset('db_img/'. $product->product_image)}}"
                                                     class="product-card-img"
                                                     alt="{{$product->product_image}}"
                                                     style="cursor: pointer;">
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

