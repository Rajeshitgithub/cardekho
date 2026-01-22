@extends('frontend.includes.layout')
@push('css')
@endpush
@section('content')
    <section class="hero-section">
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">

            <!-- Indicators -->
            <div class="carousel-indicators">
                @foreach ($bannerData as $key => $banner)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                        class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}">
                    </button>
                @endforeach
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                @foreach ($bannerData as $key => $banner)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}"
                        style="background-image: url('{{ asset('storage/' . $banner->banner) }}');">
                    </div>
                @endforeach
            </div>

        </div>

        <!-- Hero Content -->
        {{-- <div class="hero-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-md-6">
                        <div class="search-card">
                            <h2>Find your right car</h2>
                            <input type="text" class="form-select-custom" name="name" id="nameInput"
                                placeholder="Full Name *" required>
                            <div class="form-group">
                                <input type="tel" class="form-select-custom" name="phone" id="phoneInput"
                                    placeholder="Phone Number *" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-select-custom" name="email" id="emailInput"
                                    placeholder="Email Address *" required>
                            </div>
                            <div id="budgetFields">
                                <select class="form-select-custom" id="budgetSelect">
                                    <option value="">1 - 5 Lakh</option>
                                    <option value="5-10">5 - 10 Lakh</option>
                                    <option value="10-15">10 - 15 Lakh</option>
                                    <option value="15-20">15 - 20 Lakh</option>
                                    <option value="20+">20 Lakh+</option>
                                </select>

                                <select class="form-select-custom" id="bodyTypeSelect">
                                    <option value="">Hatchback</option>
                                    <option value="sedan">Sedan</option>
                                    <option value="suv">SUV</option>
                                    <option value="muv">MUV</option>
                                    <option value="luxury">Luxury</option>
                                </select>
                            </div>

                            <div id="brandFields" style="display: none;">
                                <select class="form-select-custom" id="brandSelect">
                                    <option value="">Select Brand</option>
                                    <option value="maruti">Maruti Suzuki</option>
                                    <option value="hyundai">Hyundai</option>
                                    <option value="tata">Tata</option>
                                    <option value="mahindra">Mahindra</option>
                                    <option value="toyota">Toyota</option>
                                    <option value="honda">Honda</option>
                                    <option value="skoda">Skoda</option>
                                </select>

                                <select class="form-select-custom" id="modelSelect">
                                    <option value="">Select Model</option>
                                </select>
                            </div>

                            <button type="submit" class="search-btn">submit</button>
                        </div>







                    </div>
                </div>
            </div>
        </div> --}}

        @if (session('success'))
            <div class="alert alert-success mb-2">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('hero.search.submit') }}" method="POST">
            @csrf

            <div class="hero-content mt-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5 col-md-6">
                            <div class="search-card">

                                <h2>Find your right car</h2>

                                <input type="text" class="form-select-custom" name="name" placeholder="Full Name *"
                                    required>

                                <input type="tel" class="form-select-custom" name="phone" placeholder="Phone Number *"
                                    required>

                                <input type="email" class="form-select-custom" name="email"
                                    placeholder="Email Address *" required>

                                <div id="budgetFields">
                                    <select class="form-select-custom" name="budget">
                                        <option value="">1 - 5 Lakh</option>
                                        <option value="5-10">5 - 10 Lakh</option>
                                        <option value="10-15">10 - 15 Lakh</option>
                                        <option value="15-20">15 - 20 Lakh</option>
                                        <option value="20+">20 Lakh+</option>
                                    </select>

                                    <select class="form-select-custom" name="body_type">
                                        <option value="">Hatchback</option>
                                        <option value="sedan">Sedan</option>
                                        <option value="suv">SUV</option>
                                        <option value="muv">MUV</option>
                                        <option value="luxury">Luxury</option>
                                    </select>
                                </div>

                                <div id="brandFields" style="display: none;">
                                    <select class="form-select-custom" name="brand">
                                        <option value="">Select Brand</option>
                                        <option value="maruti">Maruti Suzuki</option>
                                        <option value="hyundai">Hyundai</option>
                                        <option value="tata">Tata</option>
                                        <option value="mahindra">Mahindra</option>
                                        <option value="toyota">Toyota</option>
                                        <option value="honda">Honda</option>
                                        <option value="skoda">Skoda</option>
                                    </select>

                                    <select class="form-select-custom" name="model">
                                        <option value="">Select Model</option>
                                    </select>
                                </div>

                                <button type="submit" class="search-btn">Submit</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        </div>
    </section>

    <section class="py-4 bg-light">
    <div class="container">
        <h2 class="section-title mb-3">The most searched cars</h2>

        <!-- Tabs -->
        <ul class="nav nav-pills mb-4" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#suvTab">SUV</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#hatchbackTab">Hatchback</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#sedanTab">Sedan</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#muvTab">MUV</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#luxuryTab">Luxury</button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content">

            <!-- SUV -->
            <div class="tab-pane fade show active" id="suvTab">
                <div class="owl-carousel suv-carousel"
                     data-owl-options='{"items":4,"margin":20,"nav":true,"dots":true}'>
                    @foreach($suvData as $vehicle)
                        <div class="item ">
                            @include('frontend.includes.car-card', ['vehicle' => $vehicle])
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Hatchback -->
            <div class="tab-pane fade" id="hatchbackTab">
                <div class="owl-carousel hatchback-carousel "
                     data-owl-options='{"items":4}'>
                    @foreach($hatchback as $vehicle)
                        <div class="item ">
                            @include('frontend.includes.car-card', ['vehicle' => $vehicle])
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Sedan -->
            <div class="tab-pane fade" id="sedanTab">
                <div class="owl-carousel sedan-carousel"
                     data-owl-options='{"items":4}'>
                    @foreach($sedanVehicles as $vehicle)
                        <div class="item ">
                            @include('frontend.includes.car-card', ['vehicle' => $vehicle])
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- MUV -->
            <div class="tab-pane fade" id="muvTab">
                <div class="owl-carousel muv-carousel"
                     data-owl-options='{"items":4}'>
                    @foreach($muvVehicles as $vehicle)
                        <div class="item">
                            @include('frontend.includes.car-card', ['vehicle' => $vehicle])
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Luxury -->
            <div class="tab-pane fade" id="luxuryTab">
                <div class="owl-carousel  luxury-carousel"
                     data-owl-options='{"items":4}'>
                    @foreach($luxuryVehicles as $vehicle)
                        <div class="item">
                            @include('frontend.includes.car-card', ['vehicle' => $vehicle])
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Latest Cars Section -->
    <div class="latest-cars-section">
        <div class="container">
            <h2 class="latest-cars-title">Latest cars</h2>

            <div class="owl-carousel latest-cars-owl"
                data-owl-options='{"items":4,"margin":20,"nav":true,"dots":true}'>

                <!-- ITEM 1 -->
                @forelse ($latest as $item)
                    <div class="item">
                    <div class="latest-car-card">
                        <div class="latest-car-image-wrapper">

                            <img src="{{ asset('storage/'.$vehicle->image) }}"
                                alt="Skoda Kylaq">
                        </div>
                        <div class="latest-car-details">
                            <div class="latest-car-name">{{ $item->name }}</div>
                            <div class="latest-car-price">        ₹{{ $vehicle->min_price }} - {{ $vehicle->max_price }} Lakh</div>
                            <button class="btn-latest-offers">View details</button>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="item">
                    <div class="latest-car-card">
                        <div class="latest-car-image-wrapper">

                            <img src="https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=400&h=300&fit=crop"
                                alt="Skoda Kylaq">
                        </div>
                        <div class="latest-car-details">
                            <div class="latest-car-name">Skoda Kylaq</div>
                            <div class="latest-car-price">₹7.59 - 12.99 Lakh<sup>*</sup></div>
                            <button class="btn-latest-offers">View January Offers</button>
                        </div>
                    </div>
                </div>
                @endforelse

            </div>

            <a href="#" class="latest-view-all-link">View All Latest Cars</a>
        </div>
    </div>
@endsection

