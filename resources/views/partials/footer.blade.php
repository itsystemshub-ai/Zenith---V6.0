<footer>
    <div class="top-footer" style="padding: 60px 0; background-color: #f2f2f2; color: #333;">
        <div class="container">
            
            <!-- Brands Slider Section -->
            <!-- Brands Slider Section -->
             <div class="text-center mb-4">
                <h3 style="font-weight: 700; color: #333;">Nuestras Marcas</h3>
             </div>
             <div class="slider-container" style="overflow: hidden;">
                 <section class="customer-logos slider" style="padding: 20px 0;">
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_ford_W_w=640&ssl=1.png') }}" alt="Ford"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_chevrolet_W_w=640&ssl=1.png') }}" alt="Chevrolet"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_toyota_W_w=640&ssl=1.png') }}" alt="Toyota"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_jeep_W_w=640&ssl=1.png') }}" alt="Jeep"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_hyundai_W_w=640&ssl=1.png') }}" alt="Hyundai"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_fiat_W_w=640&ssl=1.png') }}" alt="Fiat"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_chery_W_w=640&ssl=1.png') }}" alt="Chery"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_honda_W_w=640&ssl=1.png') }}" alt="Honda"></div>
                    <div class="slide"><img src="{{ asset('assets/wp-content/uploads/2022/08/logos_nissan_W_w=640&ssl=1.png') }}" alt="Nissan"></div>
                </section>
             </div>
            <hr style="opacity: 0.1; margin: 30px 0;">

            <div class="row">
                <!-- Column 1: Categories -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <h4 class="widget-title" style="font-weight: 700; margin-bottom: 20px;">Categorías de Productos</h4>
                    <ul class="footer-links" style="list-style: none; padding: 0;">
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/radiadores/" style="color: #555; text-decoration: none;">Radiadores</a></li>
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/tanque-rad-entrada/" style="color: #555; text-decoration: none;">Tanques de Entrada</a></li>
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/tanque-rad-salida/" style="color: #555; text-decoration: none;">Tanques de Salida</a></li>
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/tomas-de-agua/" style="color: #555; text-decoration: none;">Tomas de Agua</a></li>
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/tapas-de-radiador/" style="color: #555; text-decoration: none;">Tapas de Radiador</a></li>
                        <li class="mb-2"><a href="{{ url('/') }}/categoria-producto/electroventiladores/" style="color: #555; text-decoration: none;">Electroventiladores</a></li>
                    </ul>
                </div>

                <!-- Column 2: Content & Brands -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <h4 class="widget-title" style="font-weight: 700; margin-bottom: 20px;">Enlace Rápido</h4>
                    <ul class="footer-links" style="list-style: none; padding: 0; margin-bottom: 30px;">
                        <li class="mb-2"><a href="{{ route('home') }}" style="color: #555; text-decoration: none;">Inicio</a></li>
                        <li class="mb-2"><a href="{{ route('home') }}" style="color: #555; text-decoration: none;">Productos</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}" style="color: #555; text-decoration: none;">Contáctenos</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" style="color: #555; text-decoration: none;">Nosotros</a></li>
                        @auth
                            <li class="mb-2"><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #555; text-decoration: none;">Salir</a></li>
                        @else
                            <li class="mb-2"><a href="{{ route('login') }}" style="color: #555; text-decoration: none;">Ingresar</a></li>
                        @endauth
                    </ul>

                    <h4 class="widget-title" style="font-weight: 700; margin-bottom: 15px;">Marcas Populares</h4>
                    <div class="tagcloud" style="display: flex; flex-wrap: wrap; gap: 5px;">
                        @foreach(['Chevrolet', 'Ford', 'Toyota', 'Mitsuabishi', 'Jeep', 'Hyundai', 'Honda', 'Fiat', 'Kia', 'Mazda', 'Nissan', 'Renault'] as $brand)
                            <a href="{{ url('/') }}/?s={{ $brand }}" style="display: inline-block; padding: 5px 12px; background: #fff; color: #333; border: 1px solid #ddd; border-radius: 20px; font-size: 12px; text-decoration: none; transition: all 0.2s;">{{ $brand }}</a>
                        @endforeach
                    </div>
                </div>

                <!-- Column 3: Company Info -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <h4 class="widget-title" style="font-weight: 700; margin-bottom: 20px;">Contacto</h4>
                    <p style="margin-bottom: 5px;"><strong>Radiadores y Tanques de Venezuela, C.A.</strong></p>
                    <p style="margin-bottom: 5px; font-size: 14px;">RIF: J-50101341-1</p>
                    <p style="margin-bottom: 15px; font-size: 14px;">Valencia - Venezuela</p>
                    
                    <p style="margin-bottom: 5px;"><i class="fa fa-phone" style="color: #1d9e4a; width: 20px;"></i> (0241) 414.56.19</p>
                    <p style="margin-bottom: 15px;"><i class="fa fa-mobile" style="color: #1d9e4a; width: 20px;"></i> (0414) 143.51.14</p>
                    
                    <h5 style="font-weight: 700; margin-bottom: 10px; font-size: 14px;">Correos Electrónicos:</h5>
                    <ul style="list-style: none; padding: 0; font-size: 13px;">
                        <li class="mb-1"><a href="mailto:ventas@rytdv.com.ve" style="color: #555; text-decoration: none;">ventas@rytdv.com.ve</a></li>
                        <li class="mb-1"><a href="mailto:info@rytdv.com.ve" style="color: #555; text-decoration: none;">info@rytdv.com.ve</a></li>
                        <li class="mb-1"><a href="mailto:logistica@rytdv.com.ve" style="color: #555; text-decoration: none;">logistica@rytdv.com.ve</a></li>
                    </ul>
                </div>

                <!-- Column 4: Logo & Social -->
                <div class="col-md-3 col-sm-6 mb-4 text-center">
                    <div style="margin-bottom: 20px;">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('assets/wp-content/uploads/2022/07/cropped-logo-corporativo_800_resize=300%252C189&ssl=1.png') }}" alt="RYTDV Logo" style="max-width: 200px; height: auto;">
                        </a>
                    </div>
                    <div class="social-icons" style="margin-top: 20px;">
                        <a href="https://www.facebook.com/profile.php?id=61550056921038" target="_blank" style="display: inline-block; width: 35px; height: 35px; line-height: 35px; background: #3b5998; color: #fff; border-radius: 50%; margin: 0 5px;"><i class="fa fa-facebook"></i></a>
                        <a href="https://instagram.com/rytdvzla" target="_blank" style="display: inline-block; width: 35px; height: 35px; line-height: 35px; background: #e1306c; color: #fff; border-radius: 50%; margin: 0 5px;"><i class="fa fa-instagram"></i></a>
                        <a href="mailto:info@rytdv.com.ve" style="display: inline-block; width: 35px; height: 35px; line-height: 35px; background: #dd4b39; color: #fff; border-radius: 50%; margin: 0 5px;"><i class="fa fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-footer" style="background-color: #1d9e4a; padding: 15px 0; color: #fff; font-size: 13px;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    &copy; {{ date('Y') }} Radiadores y Tanques de Venezuela, C.A. - Todos los derechos reservados.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Diseñado por <a href="#" style="color: #fff; text-decoration: underline;">Themehunk</a>
                </div>
            </div>
        </div>
    </div>

</footer>

<!-- Slick Slider Scripts (Re-added cleanly) -->
<script src="{{ asset('assets/vendor/Jlnnh1spVTvz.com/H631hkJcuwes.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/vendor/PgBAX1Z8uBga.com/ajax/libs/slick-carousel/0J9hIlBkdVel.0/EOaFrtE8CyNl.js') }}"></script>
<style>
    .slick-slide { margin: 0 20px; }
    .slick-slide img { width: 100%; transition: opacity 0.3s; opacity: 0.7; }
    .slick-slide img:hover { opacity: 1; }
    .footer-links a:hover { color: #1d9e4a !important; padding-left: 5px; transition: all 0.2s; }
</style>
<script>
$(document).ready(function(){
    $('.customer-logos').slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        arrows: false,
        dots: false,
        pauseOnHover: false,
        responsive: [
            { breakpoint: 768, settings: { slidesToShow: 4 } },
            { breakpoint: 520, settings: { slidesToShow: 3 } }
        ]
    });
});
</script>
