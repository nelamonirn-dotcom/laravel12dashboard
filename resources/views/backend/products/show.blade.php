@extends('backend.layouts.app')

@section('main')
<main class="app-main">

    {{-- Page header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Product Details</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Products</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $product['name'] }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- Page content --}}
    <div class="app-content">
        <div class="container-fluid">

            <style>
                .product-card { border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(20, 30, 70, .08); overflow: hidden; }
                .product-img-wrap { background: #f6f7fb; display: flex; align-items: center; justify-content: center; padding: 32px; height: 100%; }
                .product-img-wrap img { max-width: 100%; max-height: 380px; object-fit: contain; }
                .product-price { font-size: 1.9rem; font-weight: 700; color: #4f46e5; }
                .product-label { font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #6b7280; }
            </style>

            <div class="card product-card">
                <div class="row g-0">

                    {{-- Image --}}
                    <div class="col-lg-5">
                        <div class="product-img-wrap">
                            <img src="{{ asset($product['featured_photo']) }}" alt="{{ $product['name'] }}">
                        </div>
                    </div>

                    {{-- Details --}}
                    <div class="col-lg-7">
                        <div class="card-body p-4 p-lg-5">

                            <span class="product-label">Product</span>
                            <h2 class="fw-bold mb-3">{{ $product['name'] }}</h2>

                            <div class="product-price mb-3">${{ number_format($product['price'], 2) }}</div>

                            @if ($product['Quantity'] > 0)
                                <span class="badge text-bg-success mb-4">In stock: {{ $product['Quantity'] }}</span>
                            @else
                                <span class="badge text-bg-danger mb-4">Out of stock</span>
                            @endif

                            <div class="mb-4">
                                <div class="product-label mb-1">Description</div>
                                <p class="mb-0 text-secondary">{{ $product['Description'] }}</p>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">&larr; Back</a>
                                {{-- Change these routes to match yours --}}
                                <a href="#" class="btn btn-primary">Edit Product</a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
@endsection