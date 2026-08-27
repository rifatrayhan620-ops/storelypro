@extends('backend.layouts.app')

@section('content')
    @php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();
    @endphp

    <div class="aiz-titlebar text-left pb-5px">
        <div class="row align-items-center">
            <div class="col-auto">
                <h1 class="h3 fw-bold">{{ translate('Create Wholesale Product') }}</h1>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('wholesale_product_store.admin') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group mb-3">
                    <label class="form-label">{{ translate('Product Name') }}</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">{{ translate('Price') }}</label>
                    <input type="number" name="unit_price" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">{{ translate('Stock') }}</label>
                    <input type="number" name="current_stock" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">{{ translate('Description') }}</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-check">
                        <input type="checkbox" name="published" class="form-check-input" checked>
                        <span class="form-check-label">{{ translate('Published') }}</span>
                    </label>
                </div>

                <div class="text-right">
                    <a href="{{ route('wholesale_products.all') }}" class="btn btn-secondary">{{ translate('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
