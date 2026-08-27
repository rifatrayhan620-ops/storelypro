@extends('backend.layouts.app')

@section('content')
    @php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();
    @endphp

    <div class="aiz-titlebar text-left pb-5px">
        <div class="row align-items-center">
            <div class="col-auto">
                <h1 class="h3 fw-bold">{{ translate('In-House Wholesale Products') }}</h1>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header row align-items-center justify-content-between no-gutters">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" id="search" placeholder="{{ translate('Search products') }}" value="{{ request()->search }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" onclick="filterProducts()">{{ translate('Search') }}</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-right">
                <a href="{{ route('wholesale_product_create.admin') }}" class="btn btn-primary">
                    <i class="las la-plus"></i> {{ translate('Add New Wholesale Product') }}
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table aiz-table table-hover fs-14">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Product Name') }}</th>
                            <th>{{ translate('Price') }}</th>
                            <th>{{ translate('Stock') }}</th>
                            <th>{{ translate('Status') }}</th>
                            <th>{{ translate('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $key => $product)
                            <tr>
                                <td>{{ ($products->currentPage() - 1) * $products->perPage() + $key + 1 }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ format_price($product->unit_price) }}</td>
                                <td>{{ $product->current_stock }}</td>
                                <td>
                                    @if($product->published)
                                        <span class="badge badge-inline badge-success">{{ translate('Published') }}</span>
                                    @else
                                        <span class="badge badge-inline badge-danger">{{ translate('Unpublished') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('wholesale_product_edit.admin', $product->id) }}" class="btn btn-soft-info btn-icon btn-circle btn-sm">
                                        <i class="las la-edit"></i>
                                    </a>
                                    <a href="{{ route('wholesale_product_destroy.admin', $product->id) }}" class="btn btn-soft-danger btn-icon btn-circle btn-sm" onclick="return confirm('{{ translate('Are you sure you want to delete this product?') }}')">
                                        <i class="las la-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ translate('No products found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="aiz-pagination">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <script>
        function filterProducts() {
            var search = $('#search').val();
            window.location = '{{ route('wholesale_products.in_house') }}?search=' + search;
        }
    </script>
@endsection
