<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SamsungGalaxyA565GSeeder extends Seeder
{
    public function run(): void
    {
        $marca = \App\Models\Marca::firstOrCreate(['nombre' => 'Samsung']);

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => 'Galaxy A56 5G',
            'slug'                      => 'samsung-galaxy-a56-5g',
            'fecha_lanzamiento'         => '2025-03-02',
            'estado'                    => 'Disponible',
            'predecesor'                => 'Samsung Galaxy A55',
            'precio'                    => 529.00,
            'imagen'                    => 'smartphones/samsung-galaxy-a56-5g/samsung-galaxy-a56-5g-negro.png',
            'imagenes_colores'          => [
                'Black' => 'smartphones/samsung-galaxy-a56-5g/samsung-galaxy-a56-5g-negro.png',
                'Green' => 'smartphones/samsung-galaxy-a56-5g/Samsung-galaxy-a56-5g-oliva.png',
                'Grey'  => 'smartphones/samsung-galaxy-a56-5g/Samsung-galaxy-a56-5g-gris.png',
                'Pink'  => 'smartphones/samsung-galaxy-a56-5g/Samsung-galaxy-a56-5g-rosa.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'One UI 7',

            // Diseño
            'dimensiones'               => '77.5 x 162.2 x 7.4 mm',
            'peso'                      => 198,
            'colores'                   => 'Black, Green, Grey, Pink',
            'materiales'                => 'Cristal (Frontal), Cristal (Trasero), Aluminio (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 87.00,
            'certificado_resistencia'   => 'IP67',

            // Pantalla
            'tipo_pantalla'             => 'Super AMOLED',
            'diagonal_pantalla'         => 6.7,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1080 x 2340 px',
            'ratio_aspecto'             => '19.5:9',
            'proteccion_pantalla'       => 'Corning Gorilla Victus+',
            'densidad_pixeles'          => 385,
            'ratio_refresco'            => 120,
            'brillo'                    => 1200,
            'hdr_pantalla'              => 'HDR10+',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 3,
            'cam_principal_resolucion'  => 50,
            'cam_principal_apertura'    => 'f/1.8',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => null,
            'cam_principal_pixel'       => '1 µm',
            'cam_principal_sensor_size' => '1/1.56"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 12,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => null,
            'cam_uga_pixel'             => '1.12 µm',
            'cam_tele_resolucion'       => 5,        // Macro
            'cam_tele_apertura'         => 'f/2.4',  // Macro
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 30,
            'video_slow_resolucion'     => 'HD',
            'video_slow_fps'            => 240,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 12,
            'selfie_apertura'           => 'f/2.2',
            'selfie_angulo'             => null,
            'selfie_pixel'              => null,
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Samsung Exynos 1580',
            'gpu'                       => 'Samsung Xclipse 540',
            'ram'                       => '8 GB',
            'almacenamiento'            => '128-256 GB',
            'tipo_almacenamiento'       => null,
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 5000,
            'bateria_tipo'              => 'Li-Po',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 45,
            'carga_inalambrica'         => false,
            'carga_reversible'          => false,

            // Sensores
            'sensor_huella'             => true,
            'sensor_huella_tipo'        => 'Bajo pantalla',
            'sensor_proximidad'         => true,
            'sensor_luz'                => true,
            'acelerometro'              => true,
            'brujula'                   => true,
            'giroscopio'                => true,
            'barometro'                 => false,
            'nfc'                       => true,

            // Redes
            'redes_2g'  => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g'  => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B8 (900)',
            'redes_4g'  => 'B1, B2, B3, B4, B5, B7, B8, B12, B17, B20, B25, B26, B28, B32, B38, B40, B41, B66',
            'redes_5g'  => 'n1, n3, n5, n7, n8, n20, n28, n38, n40, n41, n66, n77, n78',
            'wifi'      => 'Wi-Fi 6E (802.11ax), 802.11a/b/g/n/ac, Banda Dual, Wi-Fi Direct, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth' => 'Bluetooth 5.3, BLE, A2DP',

            // Conectividad
            'sim_tipo'   => 'Nano SIM',
            'dual_sim'   => true,
            'usb_tipo_c' => true,
            'usb_otg'    => true,

            // Navegación
            'gps'     => true,
            'agps'    => true,
            'glonass' => true,
            'galileo' => true,
            'beidou'  => true,

            // Otros
            'radio_fm'          => false,
            'uwb'               => false,
            'pago_movil'        => 'Samsung Pay',
            'desbloqueo_facial' => true,
        ]);
    }
}
