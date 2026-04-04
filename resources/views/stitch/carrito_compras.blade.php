@extends('layouts.public')

@section('title', 'Carrito de Compras')

@push('styles')
<style>
    :root {
        --primary: #4a6400;
        --on-primary: #deff95;
        --primary-container: #cbfc5c;
        --on-primary-container: #465f00;
        --surface-container-lowest: #ffffff;
        --surface-container-low: #f0f0f3;
        --surface-container: #e7e8eb;
        --surface-container-high: #e1e2e6;
        --surface-container-highest: #dbdde0;
        --on-surface: #2d2f31;
        --on-surface-variant: #5a5c5e;
        --outline-variant: #acadaf;
        --tertiary-container: #f0f4fd;
        --on-tertiary-container: #575c63;
    }
    .bg-primary { background-color: var(--primary); }
    .text-primary { color: var(--primary); }
    .bg-primary-container { background-color: var(--primary-container); }
    .text-on-primary-container { color: var(--on-primary-container); }
    .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
    .bg-surface-container-low { background-color: var(--surface-container-low); }
    .bg-surface-container-high { background-color: var(--surface-container-high); }
    .text-on-surface { color: var(--on-surface); }
    .text-on-surface-variant { color: var(--on-surface-variant); }
    .border-outline-variant { border-color: var(--outline-variant); }
    .bg-tertiary-container { background-color: var(--tertiary-container); }
    .text-on-tertiary-container { color: var(--on-tertiary-container); }
</style>
@endpush

@section('content')
<main class="pt-24 pb-20 px-8 max-w-7xl mx-auto font-['Inter']">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Lado Izquierdo: Artículos del Carrito -->
        <div class="flex-grow space-y-6">
            <div class="flex items-baseline justify-between">
                <h1 class="text-4xl font-black tracking-tighter uppercase text-on-surface font-['Manrope']">Configuración del Pedido</h1>
                <span class="text-on-surface-variant font-bold uppercase tracking-widest text-sm">3 Artículos Seleccionados</span>
            </div>
            
            <div class="bg-surface-container-lowest overflow-hidden shadow-sm">
                <!-- Encabezado de la Tabla -->
                <div class="grid grid-cols-12 gap-4 px-6 py-4 bg-surface-container-high border-b border-outline-variant/15">
                    <div class="col-span-6"><span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Especificaciones Técnicas</span></div>
                    <div class="col-span-2 text-center"><span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Precio Unitario</span></div>
                    <div class="col-span-2 text-center"><span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Cantidad</span></div>
                    <div class="col-span-2 text-right"><span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Total</span></div>
                </div>

                <!-- Artículo 1 -->
                <div class="grid grid-cols-12 gap-4 px-6 py-8 items-center hover:bg-surface-container-low transition-colors duration-200">
                    <div class="col-span-6 flex gap-6">
                        <div class="w-24 h-24 bg-surface-container-high flex-shrink-0 flex items-center justify-center">
                            <img class="w-full h-full object-cover mix-blend-multiply" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkYmSw7Q0kYew0zqoqABYG2QDETnT-0IbhkVjojiD-gRHDOckTWftaIDPqiXZh3YzAu7ahm5QJnFf-8mPkczCRmAUgGKtapPMlL6_o5NwG9xuYCTIlDvJwp2Whp4s3B4Or4s5jTC2dcD1bCc6Wuw1FwBxeGYy0lorWXgRfLBhE8HRV4zimRakLatEWDasYKLUUmvLT8rwpeT58V3rTmQ_fbpa-nmq84g_1Sg6rBejsKUl_3sPxbXvj2p3Wht_0lCPFiGBK8ZxDWg" alt="Rotor de freno">
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs font-bold text-primary uppercase mb-1">Repuesto Original OEM</span>
                            <h3 class="text-xl font-bold tracking-tight text-on-surface font-['Manrope']">Rotor de Disco Ventilado de Precisión</h3>
                            <p class="text-sm text-on-surface-variant font-mono mt-1">SKU: CIM-8829-ROT-HD</p>
                            <div class="mt-2 flex gap-2">
                                <span class="px-2 py-0.5 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase tracking-tighter">En Stock</span>
                                <span class="px-2 py-0.5 bg-surface-container text-on-surface-variant text-[10px] font-bold uppercase tracking-tighter">Certificado B2B</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-center font-bold text-on-surface">$245.00</div>
                    <div class="col-span-2">
                        <div class="flex items-center justify-center">
                            <div class="flex border border-outline-variant/30 rounded-sm bg-surface-container-low">
                                <button class="px-3 py-1 hover:bg-surface-container-high">-</button>
                                <input class="w-12 text-center border-none bg-transparent font-bold text-sm focus:ring-0" type="text" value="04"/>
                                <button class="px-3 py-1 hover:bg-surface-container-high">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-right font-black text-xl text-on-surface">$980.00</div>
                </div>

                <!-- Artículo 2 -->
                <div class="grid grid-cols-12 gap-4 px-6 py-8 items-center bg-surface-container-low/40 hover:bg-surface-container-low transition-colors duration-200">
                    <div class="col-span-6 flex gap-6">
                        <div class="w-24 h-24 bg-surface-container-high flex-shrink-0 flex items-center justify-center">
                            <img class="w-full h-full object-cover mix-blend-multiply" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKtcklE1uE5Z9yH13gRzfg43hCIxpwhMgPzcwSjF0D7V6TY_7zrskW3vmoUvDMrJI3LWTS6osQzHmumhaEcYatxvHctSD79hW0PPRFLzQBHkDQCJVfrUletYm1wnc-ZWuoA8Pxe3I7ZTLcVsZU4rv0Xrnvd0sAuWFFguqMM3GTi3l63GLpiHgdlNIrvl9-TQEe6xsuyEsBg4XP9VsNvUbNmv5xItEiEAO9zDCKi9bgV20U7ANysKsjbc8jPOS8UTHKsRE349-d8A" alt="Inyector de combustible">
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs font-bold text-primary uppercase mb-1">Repuesto para Flotas</span>
                            <h3 class="text-xl font-bold tracking-tight text-on-surface font-['Manrope']">Juego de Inyectores de Alta Presión</h3>
                            <p class="text-sm text-on-surface-variant font-mono mt-1">SKU: CIM-1104-INJ-PRO</p>
                            <div class="mt-2 flex gap-2">
                                <span class="px-2 py-0.5 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase tracking-tighter">Precio por Volumen</span>
                                <span class="px-2 py-0.5 bg-surface-container text-on-surface-variant text-[10px] font-bold uppercase tracking-tighter">Stock Limitado</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-center font-bold text-on-surface">$1,250.00</div>
                    <div class="col-span-2">
                        <div class="flex items-center justify-center">
                            <div class="flex border border-outline-variant/30 rounded-sm bg-surface-container-low">
                                <button class="px-3 py-1 hover:bg-surface-container-high">-</button>
                                <input class="w-12 text-center border-none bg-transparent font-bold text-sm focus:ring-0" type="text" value="01"/>
                                <button class="px-3 py-1 hover:bg-surface-container-high">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-right font-black text-xl text-on-surface">$1,250.00</div>
                </div>

                <!-- Artículo 3 -->
                <div class="grid grid-cols-12 gap-4 px-6 py-8 items-center hover:bg-surface-container-low transition-colors duration-200">
                    <div class="col-span-6 flex gap-6">
                        <div class="w-24 h-24 bg-surface-container-high flex-shrink-0 flex items-center justify-center">
                            <img class="w-full h-full object-cover mix-blend-multiply" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnK7tQk-5OEnmMbvVKiadBz3_-bwFpZRcZX139dtOGVtrhwXmgpsDjOftav8J-hnAsggI-2ybpYzCzTwvJxy4yTqpkBDyYg5ZUKu8VM4pXOzjTJOml1QBElKL1k5zGjziQrp1PVyEzupo_exqxmeiM-8ormHDvNZ1dG1shb8YCnDJeEjXx5R6pU0sZ9Td01SPIrZa8S-Kf8g6ZDuVDK_NUJEICFhCkAGOU2y5x5tXyZNKEG5Up9kFnYcA-im8_I3-hocM74RMksw" alt="Filtro hidráulico">
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs font-bold text-primary uppercase mb-1">Esencial para Mantenimiento</span>
                            <h3 class="text-xl font-bold tracking-tight text-on-surface font-['Manrope']">Filtro Hidráulico para Flota Industrial</h3>
                            <p class="text-sm text-on-surface-variant font-mono mt-1">SKU: CIM-7720-FIL-X</p>
                            <div class="mt-2 flex gap-2">
                                <span class="px-2 py-0.5 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold uppercase tracking-tighter">En Stock</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-center font-bold text-on-surface">$45.00</div>
                    <div class="col-span-2">
                        <div class="flex items-center justify-center">
                            <div class="flex border border-outline-variant/30 rounded-sm bg-surface-container-low">
                                <button class="px-3 py-1 hover:bg-surface-container-high">-</button>
                                <input class="w-12 text-center border-none bg-transparent font-bold text-sm focus:ring-0" type="text" value="12"/>
                                <button class="px-3 py-1 hover:bg-surface-container-high">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 text-right font-black text-xl text-on-surface">$540.00</div>
                </div>
            </div>

            <!-- Productos Recomendados -->
            <section class="mt-16">
                <h2 class="text-2xl font-extrabold tracking-tight uppercase mb-8 border-b-4 border-primary-container inline-block font-['Manrope']">Frecuentemente Comprados Juntos</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-surface-container-lowest p-6 flex flex-col gap-4 group">
                        <div class="aspect-square bg-surface-container-low overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGM2NwcS_5VqcYyO2Vs17w_vNTVxUQxONh4loDBgUZ9kNej3vKg0rwr8_s9eeSd2Bmp8c87Oge3pYLB6h1CnKTHzicShOBj-3Uh_iS0t6D2xYJ_XqZdJSysBJkQC8gwvojvReZ7aO9XTqIpwpqAnxWPvI3TSRxosxAuSIBTsojnK_BbOzWzk0CvJnUlTjrmkt2i-G0Uzm5XPJ1VJwEMmXbpK9eDdcdaL2KXgsm13MeueQIJ8BfWPCp6wbAtaZmQcUBHGq4eUslpg" alt="Kit de sellos">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Juegos de Empacaduras</span>
                            <h4 class="font-bold text-lg mt-1 leading-tight font-['Manrope']">Kit de Reconstrucción de Sellos Maestro</h4>
                            <div class="flex justify-between items-center mt-4">
                                <span class="font-black text-primary">$89.90</span>
                                <button class="material-symbols-outlined text-sm bg-primary text-on-primary p-2">add</button>
                            </div>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest p-6 flex flex-col gap-4 group">
                        <div class="aspect-square bg-surface-container-low overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDlu5rpCV-dw7hCv_QY7M4smEVfla5c9V34_e49JGC3zNi0ZmfpREuvNVfICpjPSY561uBdbGGgUNWRm7qgViUaDSvNmdGnqZ8MkYCg5RkIBBSu1U8OiezBPCKaD7WOU4mi2fXUXveddN8MwbY8a0gqQYKN42lY7OYBbR1HMrNzQScbaBIxyBUGLW970txU0xULANicj1GXt_Z1IwlFIyW7LB9kbZtDIIAEEHOXIV4h4JzJHwTgnWl2iraKFW8W3JwP42RFxctYrg" alt="Bujías">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Ignición</span>
                            <h4 class="font-bold text-lg mt-1 leading-tight font-['Manrope']">Serie de Encendido con Núcleo de Iridio</h4>
                            <div class="flex justify-between items-center mt-4">
                                <span class="font-black text-primary">$15.50</span>
                                <button class="material-symbols-outlined text-sm bg-primary text-on-primary p-2">add</button>
                            </div>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest p-6 flex flex-col gap-4 group">
                        <div class="aspect-square bg-surface-container-low overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDTlnlAQBGuZww-QgcunDH93AsDO4cK170rkT7V5YF5mp0vJhFAh5h6GipU35hRs1g89-9DRkll2xjdkG74amhGROVPH91x0bXVNlA8hhJc6kKOxEvO6toqWXmcbVPRkE2L8YAiNr1W4NQpDybbGQkLwW4QU7K3yPRaLjzTD5AB_mCP-mipe02VJOBhtnjUf0imlLgSnFrSBK3P12LoyPJCnZZaHz6MnNWWyvYQtS77ZjwRVvjc956R-hFctYIOaI0vHQXbLZmp8g" alt="Sensor">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Electrónica</span>
                            <h4 class="font-bold text-lg mt-1 leading-tight font-['Manrope']">Sensor de Flujo de Precisión O2</h4>
                            <div class="flex justify-between items-center mt-4">
                                <span class="font-black text-primary">$112.00</span>
                                <button class="material-symbols-outlined text-sm bg-primary text-on-primary p-2">add</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Lado Derecho: Resumen del Pedido -->
        <div class="w-full lg:w-96">
            <div class="sticky top-28 space-y-6">
                <div class="bg-zinc-900 text-white p-8 shadow-xl">
                    <h2 class="text-xl font-black uppercase tracking-tighter mb-8 border-l-4 border-primary pl-4 font-['Manrope']">Resumen del Pedido</h2>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Subtotal</span>
                            <span class="font-mono font-bold">$2,770.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-400">IVA (16%)</span>
                            <span class="font-mono font-bold">$443.20</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-zinc-800">
                            <div class="flex flex-col">
                                <span class="text-zinc-400">Envío (Carga LTL)</span>
                                <span class="text-[10px] text-lime-400 uppercase tracking-widest mt-1">Descuento de Flota B2B Aplicado</span>
                            </div>
                            <span class="font-mono font-bold">$65.00</span>
                        </div>
                        <div class="pt-8 flex flex-col gap-2">
                            <div class="flex justify-between items-baseline">
                                <span class="text-sm font-bold uppercase tracking-widest">Total a Pagar</span>
                                <span class="text-3xl font-black text-[#A2D033] tracking-tighter font-['Manrope']">$3,278.20</span>
                            </div>
                            <p class="text-[10px] text-zinc-500 italic">Términos Net 30 disponibles para distribuidores autorizados.</p>
                        </div>
                    </div>
                    <button class="w-full mt-10 bg-[#A2D033] hover:bg-[#bded4f] text-zinc-950 font-black uppercase tracking-tighter py-5 flex items-center justify-center gap-3 transition-all active:scale-[0.98] font-['Manrope']">
                        Proceder al Pago
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <div class="mt-6 flex flex-col gap-3">
                        <div class="flex items-center gap-3 p-3 bg-zinc-800/50">
                            <span class="material-symbols-outlined text-[#A2D033] text-lg">local_shipping</span>
                            <span class="text-xs text-zinc-300">Llegada Est.: <span class="text-white font-bold">24 Oct - 26 Oct</span></span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-zinc-800/50">
                            <span class="material-symbols-outlined text-[#A2D033] text-lg">verified</span>
                            <span class="text-xs text-zinc-300">Garantía de Calidad OEM Certificada</span>
                        </div>
                    </div>
                </div>

                <!-- Estado del Inventario -->
                <div class="bg-primary-container p-6 border-l-8 border-primary">
                    <div class="flex gap-4">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">inventory</span>
                        <div>
                            <h4 class="font-bold text-primary text-sm uppercase tracking-tight font-['Manrope']">Logística de Almacén</h4>
                            <p class="text-on-primary-container text-xs mt-1 leading-relaxed">
                                Su pedido se enviará desde el <span class="font-bold">Centro Regional de Monterrey</span>. El 100% de los artículos están listos para el despacho.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
