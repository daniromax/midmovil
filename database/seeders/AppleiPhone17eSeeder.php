<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AppleiPhone17eSeeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'Apple']);
        $modelo = 'Apple iPhone 17e';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2026-03-03',
            'precio'                    => 709.00,
            'imagen'                    => 'smartphones/apple-iphone-17e/apple-iphone-17e-negro.png',
            'imagenes_colores'          => [
                'Black'     => 'smartphones/apple-iphone-17e/apple-iphone-17e-negro.png',
                'White'     => 'smartphones/apple-iphone-17e/apple-iphone-17e-blanco.png',
                'Soft Pink' => 'smartphones/apple-iphone-17e/apple-iphone-17e-rosa.png',
            ],

            // Software
            'sistema_operativo'         => 'iOS 26',
            'capa_personalizacion'      => 'iOS 26',

            // Diseño
            'dimensiones'               => '71.5 x 146.7 x 7.8 mm',
            'peso'                      => 170,
            'colores'                   => 'Black, White, Soft Pink',
            'materiales'                => 'Aluminio (Marcos), Cristal (Frontal), Cristal (Trasero)',
            'tipo_diseno'               => 'Notch',
            'ratio_ocupacion_pantalla'  => null,
            'certificado_resistencia'   => 'IP68',

            // Pantalla
            'tipo_pantalla'             => 'OLED',
            'diagonal_pantalla'         => 6.1,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1170 x 2532 px',
            'ratio_aspecto'             => '19.5:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass Ceramic 2',
            'densidad_pixeles'          => 460,
            'ratio_refresco'            => 60,
            'brillo'                    => 1200,
            'hdr_pantalla'              => 'HDR10+, Dolby Vision',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera (1 cámara física; teleobjetivo = zoom óptico 2x desde el sensor principal)
            'num_camaras_traseras'      => 1,
            'cam_principal_resolucion'  => 48,
            'cam_principal_apertura'    => 'f/1.6',
            'cam_principal_sensor'      => 'Fusion',
            'cam_principal_focal'       => '26 mm',
            'cam_principal_pixel'       => null,
            'cam_principal_sensor_size' => null,
            'cam_principal_ois'         => true,
            'cam_tele_resolucion'       => 12,
            'cam_tele_apertura'         => 'f/1.6',
            'cam_tele_focal'            => '52 mm',
            'cam_tele_pixel'            => null,
            'cam_uga_resolucion'        => null,
            'cam_uga_apertura'          => null,
            'cam_uga_focal'             => null,
            'cam_uga_pixel'             => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 60,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 240,
            'flash'                     => 'Dual LED',
            'caracteristicas_camara'    => 'HDR, OIS, Autofocus por Detección de Fase, Grabación de sonido estéreo',

            // Selfie (TrueDepth)
            'selfie_resolucion'         => 12,
            'selfie_apertura'           => 'f/1.9',
            'selfie_angulo'             => null,
            'selfie_pixel'              => null,
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Apple A19',
            'gpu'                       => 'Apple GPU 4-core',
            'ram'                       => '8 GB',
            'almacenamiento'            => '256-512 GB',
            'tipo_almacenamiento'       => 'NVMe',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 3279,
            'bateria_tipo'              => 'Li-Ion',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 20,
            'carga_inalambrica'         => true,
            'carga_reversible'          => false,

            // Sensores
            'sensor_huella'             => false,
            'sensor_huella_tipo'        => null,
            'sensor_proximidad'         => true,
            'sensor_luz'                => true,
            'acelerometro'              => true,
            'brujula'                   => true,
            'giroscopio'                => true,
            'barometro'                 => true,
            'nfc'                       => true,

            // Redes
            'redes_2g' => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B8 (900)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B17, B18, B19, B20, B25, B26, B28, B30, B32, B34, B38, B39, B40, B41, B42, B48, B53, B66',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n12, n20, n25, n26, n28, n30, n38, n40, n41, n48, n53, n66, n70, n75, n77, n78, n79',
            'wifi'     => 'Wi-Fi 6 (802.11ax), Banda Dual, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth'=> 'Bluetooth 5.3',

            // Conectividad
            'sim_tipo'   => 'Nano SIM, eSIM',
            'dual_sim'   => true,
            'usb_tipo_c' => true,
            'usb_otg'    => false,

            // Navegación
            'gps'     => true,
            'agps'    => false,
            'glonass' => true,
            'galileo' => true,
            'beidou'  => true,

            // Otros
            'radio_fm'          => false,
            'uwb'               => false,
            'pago_movil'        => 'Apple Pay',
            'desbloqueo_facial' => true,
        ]);
    }
}
