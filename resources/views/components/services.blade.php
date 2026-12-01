<section class="section bg-white" id="services">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Our Services
            </h2>

            <p class="section-subtitle mx-auto">
                Kami menyediakan berbagai layanan cleaning service profesional untuk kebutuhan rumah maupun bisnis Anda.
            </p>

        </div>

        <div class="row g-4">

            @php
                $services = [
                    ['icon'=>'bi-house-door','title'=>'Home Cleaning','price'=>'Mulai Rp150.000'],
                    ['icon'=>'bi-building','title'=>'Office Cleaning','price'=>'Mulai Rp300.000'],
                    ['icon'=>'bi-lamp','title'=>'Sofa Cleaning','price'=>'Mulai Rp100.000'],
                    ['icon'=>'bi-window','title'=>'Window Cleaning','price'=>'Mulai Rp80.000'],
                    ['icon'=>'bi-bricks','title'=>'Deep Cleaning','price'=>'Mulai Rp500.000'],
                    ['icon'=>'bi-box-seam','title'=>'Move In / Out','price'=>'Mulai Rp400.000'],
                ];
            @endphp

            @foreach($services as $service)

            <div class="col-lg-4 col-md-6" data-aos="zoom-in">

                <div class="card-clean p-4 h-100 text-center">

                    <i class="bi {{ $service['icon'] }} display-3 text-success"></i>

                    <h4 class="mt-4">

                        {{ $service['title'] }}

                    </h4>

                    <p class="text-secondary">

                        Layanan profesional dengan petugas berpengalaman dan peralatan modern.

                    </p>

                    <h5 class="text-success">

                        {{ $service['price'] }}

                    </h5>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>