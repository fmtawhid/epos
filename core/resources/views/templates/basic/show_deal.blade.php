@extends($activeTemplate . 'layouts.master')

@section('content')
<div class="py-60">
    <div class="container">
        
        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/deals">Deals</a></li>
                <li class="breadcrumb-item active">{{ $deal->category->name ?? 'Deal' }}</li>
            </ol>
        </nav>

        <div class="row g-4">

            <!-- ================= LEFT COLUMN (Product Info) ================= -->
            <div class="col-lg-8">

                {{-- MAIN FEATURE IMAGE --}}
                <div class="deal-images mb-4">
                    <div class="position-relative bg-light rounded overflow-hidden" style="height: 450px;">
                        <img src="{{ $deal->feature_image ? asset($deal->feature_image) : asset('assets/images/default.png') }}" 
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover;"
                            alt="{{ $deal->title }}"
                            id="mainImage">

                    </div>
                </div>

                {{-- GALLERY IMAGES --}}
                @if($deal->gallery ?? false)
                    <div class="gallery-thumbs d-flex gap-2 mb-4 flex-wrap">
                        @foreach($deal->gallery as $img)
                            <img src="{{ getImage($img) }}" 
                                 class="img-thumbnail cursor-pointer"
                                 width="80"
                                 height="80"
                                 style="object-fit: cover; cursor: pointer; transition: 0.3s;"
                                 onclick="document.getElementById('mainImage').src='{{ getImage($img) }}'"
                                 alt="Gallery">
                        @endforeach
                    </div>
                @endif

                {{-- DEAL TITLE & RATING --}}
                <div class="mb-3">
                    <h2 class="mb-2">{{ __($deal->title) }}</h2>
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div>
                            <span class="badge bg-success">{{ ucfirst($deal->stock_status) }}</span>
                        </div>
                    </div>
                </div>

                {{-- SHORT DESCRIPTION --}}
                @if($deal->short_description)
                    <p class="text-muted fs-6 mb-3">{{ $deal->short_description }}</p>
                @endif

                {{-- PRICING SECTION --}}
                <div class="border-top border-bottom py-3 mb-4">
                    <div class="row g-3">
                        <div class="col-auto">
                            <div>
                                <span class="text-muted small">Price</span>
                                <h3 class="text-success mb-0">৳{{ number_format($deal->deal_price, 2) }}</h3>
                            </div>
                        </div>
                        @if($deal->regular_price && $deal->regular_price > $deal->deal_price)
                            <div class="col-auto">
                                <div>
                                    <span class="text-muted small">Regular</span>
                                    <p class="mb-0"><del>৳{{ number_format($deal->regular_price, 2) }}</del></p>
                                </div>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-danger fs-6">
                                    {{ round(100 - ($deal->deal_price / $deal->regular_price * 100)) }}% OFF
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- KEY DETAILS --}}
                <div class="mb-4">
                    <h5 class="mb-3">@lang('Key Details')</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted">@lang('Category')</small>
                                <p class="mb-0 fw-bold">{{ $deal->category->name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted">@lang('Minimum Required')</small>
                                <p class="mb-0 fw-bold">{{ $deal->min_required ?? 'N/A' }} units</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted">@lang('Max Capacity')</small>
                                <p class="mb-0 fw-bold">{{ $deal->max_capacity ?? 'Unlimited' }}</p>
                            </div>
                        </div>
                        @if($deal->purchase_limit_per_user)
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">@lang('Per User Limit')</small>
                                    <p class="mb-0 fw-bold">{{ $deal->purchase_limit_per_user }} units</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- FULL DESCRIPTION --}}
                @if($deal->description)
                    <div class="mb-4">
                        <h5 class="mb-3">@lang('Description')</h5>
                        <div class="text-muted">
                            {!! nl2br(e($deal->description)) !!}
                        </div>
                    </div>
                @endif


                {{-- DELIVERY NOTE --}}
                @if($deal->delivery_note)
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading mb-2">📦 @lang('Delivery Note')</h6>
                        <p class="mb-0">{{ $deal->delivery_note }}</p>
                    </div>
                @endif

                

            </div>

            <!-- ================= RIGHT SIDEBAR ================= -->
            <div class="col-lg-4">

                {{-- JOIN DEAL CARD --}}
                <div class="card shadow-sm mb-4" style="top: 20px;">
                    <div class="card-body">

                        {{-- COUNTDOWN TIMER --}}
                        <div class="mb-4">
                            <h6 class="mb-2">@lang('Deal Countdown')</h6>
                            <div id="countdown" class="fs-5 fw-bold text-primary"></div>
                        </div>

                        {{-- PROGRESS BAR --}}
                        @php
                            $joined   = $deal->orders->sum('quantity') ?? 0;
                            $max      = $deal->max_capacity ?? 100;
                            $progress = min(100, round(($joined / $max) * 100));
                        @endphp
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small">@lang('Joined')</span>
                                <span class="small fw-bold">{{ $joined }}/{{ $max }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $progress }}%;"></div>
                            </div>
                        </div>

                        {{-- JOIN BUTTON --}}
                        <button class="btn btn-success w-100 mb-3" data-bs-toggle="modal" data-bs-target="#joinDealModal">
                            <i class="fas fa-shopping-cart me-2"></i>@lang('Join This Deal')
                        </button>

                    </div>
                </div>

                {{-- DELIVERY OPTIONS CARD --}}
                @if($deal->deliveryOptions && $deal->deliveryOptions->count())
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3">🚚 @lang('Delivery Options')</h6>
                            <div class="d-flex flex-column gap-2">
                                @foreach($deal->deliveryOptions as $delivery)
                                    <div class="p-3 rounded border-2" 
                                         style="border-color: #6a11cb; background: linear-gradient(135deg, rgba(106,17,203,0.1), rgba(37,117,252,0.1));">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong>{{ $delivery->label }}</strong>
                                            <span class="badge bg-primary">৳{{ number_format($delivery->charge_per_item, 2) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- PRICING TIERS --}}
                @if($deal->pricingTiers && $deal->pricingTiers->count())
                    <div class="mb-4 card">
                        <div class="card-body">
                            <h5 class="mb-3">@lang('Quantity-Based Pricing')</h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>@lang('Quantity')</th>
                                            <th>@lang('Price per Item')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deal->pricingTiers as $tier)
                                            <tr>
                                                <td>{{ $tier->min_quantity }} - {{ $tier->max_quantity ?? '∞' }} units</td>
                                                <td><strong class="text-success">৳{{ number_format($tier->price_per_item, 2) }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- RECENT PARTICIPANTS CARD --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">👥 @lang('Recent Participants')</h6>
                        <ul class="list-unstyled mb-0 small">
                            @forelse($deal->orders->take(5) as $order)
                                <li class="mb-2 pb-2 border-bottom">
                                    <strong>{{ Str::mask($order->name, '*', 1, -1) }}</strong>
                                    <br>
                                    <span class="text-muted text-xs">{{ $order->created_at->format('M d, Y') }}</span>
                                </li>
                            @empty
                                <p class="text-muted text-center py-3">@lang('No participants yet')</p>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- SHARE CARD --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title mb-3">📤 @lang('Share This Deal')</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" 
                               target="_blank" class="btn btn-sm btn-info flex-grow-1">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <button class="btn btn-sm btn-secondary flex-grow-1" 
                                onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!')">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        {{-- ========== RELATED PRODUCTS ========== --}}
        @if(isset($relatedDeals) && $relatedDeals->count())
    <div class="my-5">
        <div class="container">
            <h4 class="mb-4">@lang('Related Products')</h4>

            <div class="row g-4">
                @foreach($relatedDeals as $deal)
                    @php
                        $totalOrders = $deal->orders()->sum('quantity');
                        $progressPercent = $deal->max_capacity ? min(100, ($totalOrders / $deal->max_capacity) * 100) : 0;
                        $discountPercent = $deal->regular_price ? round(100 - ($deal->deal_price / $deal->regular_price * 100)) : 0;
                    @endphp

                    <div class="col-sm-4 col-md-3 col-lg-3">
                        <div class="deal-card position-relative border rounded shadow-sm overflow-hidden p-2">

                            {{-- Discount Badge --}}
                            @if($discountPercent)
                                <div class="discount-badge">-{{ $discountPercent }}%</div>
                            @endif

                            {{-- Product Thumb --}}
                            <div class="text-center product-thumb">
                                <a href="{{ route('multi_express.deal.show', $deal->id) }}">
                                    <img class="lazyload" 
                                        data-src="{{ $deal->feature_image ? getImage($deal->feature_image) : asset('assets/images/default.png') }}" 
                                        alt="{{ $deal->title }}" style="height:140px; object-fit:cover;">

                                </a>
                            </div>
                            

                            {{-- Product Content --}}
                            <div class="product-content mt-2">
                                <h6 class="title mb-1" style="font-size:14px;">
                                    <a href="{{ route('multi_express.deal.show', $deal->id) }}">
                                        {{ \Illuminate\Support\Str::limit($deal->title, 45) }}
                                    </a>
                                </h6>

                                {{-- Price --}}
                                <div class="price mb-1 text-success fw-bold">
                                    ৳{{ number_format($deal->deal_price, 2) }}
                                    @if($deal->regular_price && $deal->regular_price > $deal->deal_price)
                                        <del class="text-muted">৳{{ number_format($deal->regular_price, 2) }}</del>
                                    @endif
                                </div>

                                {{-- Progress Bar --}}
                                @if($deal->max_capacity)
                                    <div class="progress mb-1" style="height:8px; border-radius:4px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progressPercent }}%"></div>
                                    </div>
                                    <small>{{ $totalOrders }} / {{ $deal->max_capacity }} Sold</small>
                                @endif

                                {{-- View Deal Button --}}
                                <div class="mt-2">
                                    <a href="{{ route('multi_express.deal.show', $deal->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                        @lang('View')
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
        </div>
    </div>

    @push('style')
    <style>
        .discount-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #ff4d4f;
            color: #fff;
            padding: 3px 8px;
            font-size: 12px;
            border-radius: 5px;
            font-weight: bold;
            z-index: 10;
        }
        .deal-card:hover {
            transform: translateY(-3px);
            transition: all 0.3s ease;
        }
        .progress {
            background-color: #e9ecef;
        }
        .price {
            font-size: 14px;
            font-weight: 500;
        }
    </style>
    @endpush

    @push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.product-thumb').forEach(function (thumb) {
                thumb.addEventListener('click', function (e) {
                    if (!e.target.closest('button') && !e.target.closest('li')) {
                        let link = thumb.querySelector('a');
                        if (link) window.location.href = link.href;
                    }
                });
            });
        });
    </script>
    @endpush
@endif

    </div>
</div>

{{-- JOIN DEAL MODAL --}}
<div class="modal fade" id="joinDealModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('multi_express.deal.join', $deal->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold">{{ $deal->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- NAME & PHONE --}}
                        <div class="col-md-6">
                            <label class="form-label">@lang('Name') <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" 
                                value="{{ auth()->check() ? auth()->user()->name : '' }}" 
                                {{ auth()->check() ? 'readonly' : 'required' }}>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">@lang('Phone') <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" 
                                value="{{ auth()->check() ? auth()->user()->phone ?? '' : '' }}" 
                                {{ auth()->check() ? 'readonly' : 'required' }}>
                        </div>

                        {{-- ADDRESS --}}
                        <div class="col-12">
                            <label class="form-label">@lang('Address') <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="2" required></textarea>
                        </div>

                        {{-- PRICING TIERS --}}
                        @if($deal->pricingTiers?->count())
                            <div class="col-12">
                                <label class="form-label fw-bold mb-3">@lang('Select Quantity Tier') <span class="text-danger">*</span></label>
                                <div id="pricingOptions" class="pricing-options-wrapper">
                                    <div class="row g-3">
                                        @foreach($deal->pricingTiers as $i => $tier)
                                            <div class="col-md-4">
                                                <label class="pricing-option-label w-100">
                                                    <input class="form-check-input pricing-radio" type="radio" name="pricing"
                                                        value="{{ $tier->price_per_item }}"
                                                        data-min="{{ $tier->min_quantity }}"
                                                        data-max="{{ $tier->max_quantity }}"
                                                        id="tier{{ $tier->id }}"
                                                        {{ $i == 0 ? 'checked' : '' }}>
                                                    <div class="pricing-option-box">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold">{{ $tier->min_quantity }}-{{ $tier->max_quantity }} units</span>
                                                            <span class="badge bg-success fs-6">৳{{ number_format($tier->price_per_item, 2) }}</span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif


                        {{-- DELIVERY OPTIONS --}}
                        @if($deal->deliveryOptions?->count())
                        <div class="col-12">
                            <label class="form-label fw-bold mb-3">@lang('Delivery Option') <span class="text-danger">*</span></label>
                            <div id="deliveryOptions" class="delivery-options-wrapper">
                                <div class="row g-3">
                                    @foreach($deal->deliveryOptions as $option)
                                        <div class="col-md-4">
                                            <label class="delivery-option-label w-100">
                                                <input class="form-check-input delivery-radio" type="radio" name="delivery_option_id" 
                                                    value="{{ $option->id }}" data-charge="{{ $option->charge_per_item }}" 
                                                    id="deliv{{ $option->id }}" {{ $loop->first ? 'checked' : '' }}>
                                                <div class="delivery-option-box">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong class="d-block">{{ $option->label }}</strong>
                                                            <small class="text-muted">Delivery Charge</small>
                                                        </div>
                                                        <span class="badge bg-primary fs-6">৳{{ number_format($option->charge_per_item, 2) }}</span>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif


                        {{-- QUANTITY INPUT --}}
                        <div class="col-12">
                            <label class="form-label">@lang('Quantity') <span class="text-danger">*</span></label>
                            <!-- <input type="number" name="quantity" id="quantityInput" class="form-control form-control-lg" 
                                min="1" max="{{ $deal->max_capacity ?? 100 }}" value="1" required> -->
                            <input type="number" name="quantity" id="quantityInput" class="form-control form-control-lg"
                                min="1" 
                                max="{{ $deal->purchase_limit_per_user ?? ($deal->max_capacity ?? 100) }}" 
                                value="1" required>
                            <small class="text-muted">Maximum {{ $deal->purchase_limit_per_user }} units per user</small>

                        </div>

                        {{-- PRICE BREAKDOWN --}}
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Price per item:</span>
                                    <strong>৳<span id="pricePerItem">{{ number_format($deal->deal_price, 2) }}</span></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Quantity:</span>
                                    <strong><span id="quantityDisplay">1</span></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Delivery charge:</span>
                                    <strong>৳<span id="deliveryCharge">0.00</span></strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between fs-5">
                                    <strong>Total:</strong>
                                    <strong class="text-success">৳<span id="totalPrice">{{ number_format($deal->deal_price, 2) }}</span></strong>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle me-2"></i>@lang('Confirm & Join')
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantityInput');
    const quantityDisplay = document.getElementById('quantityDisplay');
    const pricingRadios = document.querySelectorAll('.pricing-radio');
    const deliveryRadios = document.querySelectorAll('.delivery-radio');
    const pricePerItemSpan = document.getElementById('pricePerItem');
    const deliveryChargeSpan = document.getElementById('deliveryCharge');
    const totalPriceSpan = document.getElementById('totalPrice');

    function updatePrice() {
        const quantity = parseInt(quantityInput.value) || 1;
        quantityDisplay.textContent = quantity;

        let pricePerItem = {{ $deal->deal_price }};
        const selectedPricing = document.querySelector('.pricing-radio:checked');
        if(selectedPricing){
            pricePerItem = parseFloat(selectedPricing.value);
        }

        let deliveryCharge = 0;
        const selectedDelivery = document.querySelector('.delivery-radio:checked');
        if(selectedDelivery){
            deliveryCharge = parseFloat(selectedDelivery.dataset.charge) || 0;
        }

        const totalPrice = (pricePerItem * quantity) + deliveryCharge;

        pricePerItemSpan.textContent = parseFloat(pricePerItem).toFixed(2);
        deliveryChargeSpan.textContent = parseFloat(deliveryCharge).toFixed(2);
        totalPriceSpan.textContent = parseFloat(totalPrice).toFixed(2);
    }
    quantityInput.addEventListener('input', function() {
        const maxLimit = {{ $deal->purchase_limit_per_user ?? 100 }};
        if(this.value > maxLimit){
            this.value = maxLimit;
        }
        updatePrice();
    });


    quantityInput.addEventListener('input', updatePrice);
    pricingRadios.forEach(radio => radio.addEventListener('change', updatePrice));
    deliveryRadios.forEach(radio => radio.addEventListener('change', updatePrice));

    {{-- COUNTDOWN --}}
    const countdownEl = document.getElementById('countdown');
    const start = new Date("{{ $deal->delivery_start_date }}").getTime();
    const end = new Date("{{ $deal->delivery_end_date }}").getTime();
    const now = Date.now();

    let target = now < start ? start : end;
    let label = now < start ? "Deal Starts In" : "Deal Ends In";

    const updateCountdown = () => {
        let dist = target - Date.now();
        if(dist <= 0) {
            countdownEl.innerHTML = "<span class='text-danger'>@lang('Deal Ended')</span>";
            return;
        }
        let d = Math.floor(dist / 86400000);
        let h = Math.floor((dist % 86400000) / 3600000);
        let m = Math.floor((dist % 3600000) / 60000);
        let s = Math.floor((dist % 60000) / 1000);
        countdownEl.innerHTML = `<small>${label}</small><br><strong>${d}d ${h}h ${m}m ${s}s</strong>`;
    };

    updateCountdown();
    setInterval(updateCountdown, 1000);
    updatePrice();
});
</script>
@endpush

@push('style')
<style>
    .sticky-top {
        top: 20px;
    }
    .gallery-thumbs img:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }
    .form-check {
        transition: all 0.3s ease;
    }
    .form-check:hover {
        background-color: #f8f9fa;
    }
    .breadcrumb {
        background-color: #f8f9fa;
    }


    .sticky-top {
        top: 20px;
    }
    
    .gallery-thumbs img:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }
    
    .breadcrumb {
        background-color: #f8f9fa;
    }

    /* ===== PRICING OPTIONS STYLING ===== */
    .pricing-options-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .pricing-option-label {
        cursor: pointer;
        display: block;
        margin: 0;
    }

    .pricing-option-label input[type="radio"] {
        display: none;
    }

    .pricing-option-box {
        padding: 16px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background-color: #f9f9f9;
        transition: all 0.3s ease;
    }

    .pricing-option-label input[type="radio"]:checked + .pricing-option-box {
        border-color: #28a745;
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.05), rgba(40, 167, 69, 0.1));
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
        transform: scale(1.01);
    }

    .pricing-option-label:hover .pricing-option-box {
        border-color: #28a745;
        background-color: #f0f8f5;
    }

    /* ===== DELIVERY OPTIONS STYLING ===== */
    .delivery-options-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .delivery-option-label {
        cursor: pointer;
        display: block;
        margin: 0;
    }

    .delivery-option-label input[type="radio"] {
        display: none;
    }

    .delivery-option-box {
        padding: 16px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background-color: #f9f9f9;
        transition: all 0.3s ease;
    }

    .delivery-option-label input[type="radio"]:checked + .delivery-option-box {
        border-color: #0d6efd;
        background: linear-gradient(135deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.1));
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        transform: scale(1.01);
    }

    .delivery-option-label:hover .delivery-option-box {
        border-color: #0d6efd;
        background-color: #f0f4ff;
    }

    /* ===== CHECKMARK ICON ===== */
    .pricing-option-label input[type="radio"]:checked + .pricing-option-box::before,
    .delivery-option-label input[type="radio"]:checked + .delivery-option-box::before {
        content: "";
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 20px;
        font-weight: bold;
        color: #28a745;
    }

    .delivery-option-label input[type="radio"]:checked + .delivery-option-box::before {
        color: #0d6efd;
    }

    .pricing-option-box,
    .delivery-option-box {
        position: relative;
    }

</style>
@endpush

@endsection
