<div id="pageBanner" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">

        <div class="carousel-item active">

            <img src="{{ asset('img/carousel-1.jpg') }}"
                 class="d-block w-100"
                 style="height:500px;object-fit:cover;"
                 alt="{{ $title }}">

            <div class="carousel-caption d-flex align-items-center justify-content-center">

                <div>

                    <h1 class="display-3 fw-bold text-white">
                        {{ $title }}
                    </h1>

                    <p class="fs-4 text-white">
                        {{ $subtitle }}
                    </p>

                </div>

            </div>

        </div>

        <div class="carousel-item">

            <img src="{{ asset('img/carousel-2.jpg') }}"
                 class="d-block w-100"
                 style="height:500px;object-fit:cover;"
                 alt="{{ $title }}">

            <div class="carousel-caption d-flex align-items-center justify-content-center">

                <div>

                    <h1 class="display-3 fw-bold text-white">
                        {{ $title }}
                    </h1>

                    <p class="fs-4 text-white">
                        {{ $subtitle }}
                    </p>

                </div>

            </div>

        </div>

    </div>

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#pageBanner"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#pageBanner"
            data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>

</div>










