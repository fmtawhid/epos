<!-- filepath: c:\laragon\www\epos\core\resources\views\admin\order\create.blade.php -->

@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h6 class="card-title">@lang('Create New Order')</h6>
                </div>

                <form method="POST" action="{{ route('admin.order.store') }}">
                    @csrf
                    <div class="card-body">
                        
                        {{-- User Selection --}}
                        <div class="form-group mb-3">
                            <label class="form-label">@lang('Customer')</label>
                            <select name="user_id" id="userSelect" class="form-control">
                                <option value="">@lang('Guest Order')</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" @if(old('user_id') == $user->id) selected @endif>
                                        {{ $user->username }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Guest Email --}}
                        <div class="form-group mb-3" id="guestEmailGroup" style="display: none;">
                            <label class="form-label">@lang('Guest Email')</label>
                            <input type="email" name="guest_email" class="form-control" placeholder="guest@example.com">
                            @error('guest_email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Products Table --}}
                        <div class="form-group mb-3">
                            <label class="form-label d-block mb-2">@lang('Products')</label>
                            <div class="table-responsive">
                                <table class="table table-sm" id="productsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 40%;">@lang('Product')</th>
                                            <th style="width: 15%;">@lang('Variant')</th>
                                            <th style="width: 15%;">@lang('Price')</th>
                                            <th style="width: 15%;">@lang('Quantity')</th>
                                            <th style="width: 10%;">@lang('Action')</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsContainer">
                                        {{-- প্রথম row যোগ করা থাকবে --}}
                                    </tbody>
                                </table>
                            </div>

                            <button type="button" class="btn btn-sm btn-outline--primary" id="addItemBtn">
                                <i class="las la-plus"></i> @lang('Add Product')
                            </button>

                            @error('items')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Total Summary --}}
                        <div class="row">
                            <div class="col-md-6 ms-auto">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>@lang('Subtotal'):</span>
                                            <span id="subtotal">0.00</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <strong>@lang('Total'):</strong>
                                            <strong id="total" class="text-primary">0.00</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn--primary w-100">
                            <i class="las la-check"></i> @lang('Create Order')
                        </button>
                        <a href="{{ route('admin.order.index') }}" class="btn btn--secondary w-100 mt-2">
                            @lang('Back')
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            'use strict';

            const products = {!! json_encode($products->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'variants' => $p->productVariants()->get(['id', 'name'])->toArray(),
            ])) !!};

            let itemCount = 0;

            // Guest user toggle
            $('#userSelect').on('change', function() {
                if (!$(this).val()) {
                    $('#guestEmailGroup').show();
                } else {
                    $('#guestEmailGroup').hide();
                }
            });

            // Add item row
            $('#addItemBtn').on('click', function() {
                addItemRow();
            });

            function addItemRow(data = {}) {
                itemCount++;
                const row = `
                    <tr class="item-row" data-index="${itemCount}">
                        <td>
                            <select name="items[${itemCount}][product_id]" class="form-control form-control-sm product-select" required>
                                <option value="">@lang('Select Product')</option>
                                ${products.map(p => `<option value="${p.id}" ${data.product_id == p.id ? 'selected' : ''}>${p.name}</option>`).join('')}
                            </select>
                        </td>
                        <td>
                            <select name="items[${itemCount}][variant_id]" class="form-control form-control-sm variant-select">
                                <option value="">@lang('No Variant')</option>
                            </select>
                        </td>
                        <td>
                            <!-- visible price text + hidden unit_price for form submit -->
                            <span class="price-text">0.00</span>
                            <input type="hidden" name="items[${itemCount}][unit_price]" class="unit-price-input" value="0">
                        </td>
                        <td>
                            <!-- make quantity input visible with fixed width -->
                            <input type="number" name="items[${itemCount}][quantity]" class="form-control form-control-sm quantity-input" value="${data.quantity || 1}" min="1" required style="width:100px;">
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger remove-item-btn">
                                <i class="las la-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                $('#itemsContainer').append(row);
                bindRowEvents();
                calculateTotal();
            }

            function bindRowEvents() {
                // Product change
                $('#itemsContainer').off('change', '.product-select').on('change', '.product-select', function() {
                    const row = $(this).closest('tr');
                    const productId = $(this).val();
                    const product = products.find(p => p.id == productId);
                    const variantSelect = row.find('.variant-select');

                    variantSelect.html('<option value="">@lang("No Variant")</option>');
                    if (product && product.variants.length) {
                        product.variants.forEach(v => {
                            variantSelect.append(`<option value="${v.id}">${v.name}</option>`);
                        });
                    }

                    updatePrice(row);
                });

                // Variant change
                $('#itemsContainer').off('change', '.variant-select').on('change', '.variant-select', function() {
                    updatePrice($(this).closest('tr'));
                });

                // Quantity change
                $('#itemsContainer').off('change', '.quantity-input').on('change', '.quantity-input', function() {
                    calculateTotal();
                });

                // Remove item
                $('#itemsContainer').off('click', '.remove-item-btn').on('click', '.remove-item-btn', function() {
                    $(this).closest('tr').remove();
                    calculateTotal();
                });
            }

            function updatePrice(row) {
                const productId = row.find('.product-select').val();
                const variantId = row.find('.variant-select').val();

                if (!productId) {
                    row.find('.price-text').html('0.00');
                    row.find('.unit-price-input').val(0);
                    calculateTotal();
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.product.getPrice") }}',
                    method: 'GET',
                    data: {
                        product_id: productId,
                        variant_id: variantId
                    },
                    success: function(res) {
                        const salePrice = parseFloat(res.sale_price ?? 0);
                        const regularPrice = parseFloat(res.regular_price ?? 0);

                        let priceHtml = '';
                        if (regularPrice && regularPrice > salePrice) {
                            priceHtml = `<del>${regularPrice.toFixed(2)}</del> <span class="text-danger">${salePrice.toFixed(2)}</span>`;
                        } else {
                            priceHtml = salePrice.toFixed(2);
                        }

                        row.find('.price-text').html(priceHtml);
                        row.find('.unit-price-input').val(salePrice); // submit sale_price
                        calculateTotal();
                    },
                    error: function() {
                        row.find('.price-text').html('0.00');
                        row.find('.unit-price-input').val(0);
                        calculateTotal();
                    }
                });
            }


            function calculateTotal() {
                let total = 0;
                $('#itemsContainer .item-row').each(function() {
                    const price = parseFloat($(this).find('.unit-price-input').val()) || 0;
                    const qty = parseInt($(this).find('.quantity-input').val()) || 0;
                    total += price * qty;
                });

                $('#subtotal').text(total.toFixed(2));
                $('#total').text(total.toFixed(2));
            }

            // প্রথম row যোগ করুন
            addItemRow();
        })(jQuery);
    </script>
@endpush