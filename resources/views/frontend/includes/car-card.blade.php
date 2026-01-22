<div class="budget-card shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="car-card">
        <div class="car-image-wrapper">
            <img src="{{ asset('storage/'.$vehicle->image) }}"
                 alt="{{ $vehicle->name }}">
        </div>
        <div class="car-details">
            <div class="car-name">{{ $vehicle->name }}</div>
            <div class="car-price">
                ₹{{ $vehicle->min_price }} - {{ $vehicle->max_price }} Lakh
            </div>
            <button class="btn-view-offers">View January Offers</button>
        </div>
    </div>
</div>
