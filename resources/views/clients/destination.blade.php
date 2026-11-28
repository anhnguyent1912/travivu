@include('clients.block.header_2')
@include('clients.block.banner_2')

<section class="popular-destinations-area pt-100 pb-90 rel z-1">
    <div class="container">
        <div class="section-title text-center mb-40">
            <h2>Khám phá các điểm đến</h2>
            @if ($destinations->isNotEmpty())
                <ul class="destinations-nav mt-30">
                    <li data-filter="*" class="active">Tất cả</li>
                    <li data-filter=".mien-bac">Miền Bắc</li>
                    <li data-filter=".mien-trung">Miền Trung</li>
                    <li data-filter=".mien-nam">Miền Nam</li>
                </ul>
            @endif
        </div>

        <div class="row destinations-active">
            @forelse ($destinations as $place)
                @php
                    $regions = explode(',', $place->domains ?? '');
                    $photo = $place->photo
                        ? asset('clients/assets/images/image-tour/' . $place->photo)
                        : asset('clients/assets/images/destinations/destination1.jpg');
                @endphp

                <div @class([
                    'item col-12 col-sm-6 col-lg-4 col-xl-3',
                    'mien-bac' => in_array('b', $regions, true),
                    'mien-trung' => in_array('t', $regions, true),
                    'mien-nam' => in_array('n', $regions, true),
                ])>
                    <a href="{{ route('Tour', ['destination' => $place->destination]) }}"
                       class="destination-item style-two d-block">
                        <div class="image d-block">
                            <img src="{{ $photo }}" alt="" class="w-100">
                        </div>
                        <div class="content">
                            <h6>{{ $place->destination }}</h6>
                            <span class="more" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                        </div>
                    </a>
                </div>
            @empty
                <p class="item col-12 text-center">Chưa có điểm đến để hiển thị.</p>
            @endforelse
        </div>
    </div>
</section>
@include('clients.block.footer')
