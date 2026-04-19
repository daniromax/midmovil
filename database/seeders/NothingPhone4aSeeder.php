<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class NothingPhone4aSeeder extends Seeder
{
    public function run(): void
    {
        $marca = \App\Models\Marca::firstOrCreate(['nombre' => 'Nothing']);

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => 'Nothing Phone (4a)',
            'slug'                      => 'nothing-phone-4a',
            'fecha_lanzamiento'         => '2026-03-05',
            'estado'                    => 'Disponible',
            'predecesor'                => 'Nothing Phone (3a)',
            'precio'                    => 349.00,
            'imagen'                    => 'smartphones/nothing-phone-4a/Phone-4a-White.webp',
            'imagenes_colores'          => json_encode([
                'Negro' => 'smartphones/nothing-phone-4a/Phone-4a-Black.webp',
                'Blanco' => 'smartphones/nothing-phone-4a/Phone-4a-White.webp',
                'Azul'  => 'smartphones/nothing-phone-4a/Phone-4a-Blue.webp',
                'Rosa'  => 'smartphones/nothing-phone-4a/Phone-4a-Pink.webp',
            ]),

            // Software
            'sistema_operativo'         => 'Android 16',
            'capa_personalizacion'      => 'Nothing OS 4.1',

            // Diseño
            'dimensiones'               => '77.5 x 163.9 x 8.5 mm',
            'peso'                      => 205,
            'colores'                   => 'Negro, Blanco, Azul, Rosa',
            'materiales'                => 'Cristal (Trasero), Plástico (Marcos), Aluminio (Cuerpo completo)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 87.40,
            'certificado_resistencia'   => 'IP64',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.8,
            'resolucion_categoria'      => '1.5K',
            'resolucion_pixeles'        => '1224 x 2720 px',
            'ratio_aspecto'             => '20:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 440,
            'ratio_refresco'            => 120,
            'brillo'                    => 4500,
            'hdr_pantalla'              => 'HDR10+',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 3,
            'cam_principal_resolucion'  => 50,
            'cam_principal_apertura'    => 'f/1.9',
            'cam_principal_sensor'      => 'Sony LYT-710',
            'cam_principal_focal'       => '24 mm',
            'cam_principal_pixel'       => '1 µm',
            'cam_principal_sensor_size' => '1/0.64"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 8,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => '15 mm',
            'cam_uga_pixel'             => '1.12 µm',
            'cam_tele_resolucion'       => 50,
            'cam_tele_apertura'         => 'f/2.9',
            'cam_tele_focal'            => '80 mm',
            'cam_tele_pixel'            => '0.64 µm',
            'video_resolucion'          => '4K',
            'video_fps'                 => 30,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 120,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus por Detección de Fase, RAW',

            // Selfie
            'selfie_resolucion'         => 32,
            'selfie_apertura'           => 'f/2.2',
            'selfie_angulo'             => '89°',
            'selfie_pixel'              => '0.7 µm',
            'selfie_video_resolucion'   => 'FHD',

            // Hardware
            'procesador'                => 'Qualcomm Snapdragon 7s Gen 4',
            'gpu'                       => 'Adreno 810',
            'ram'                       => '8-12 GB',
            'almacenamiento'            => '128-256 GB',
            'tipo_almacenamiento'       => 'UFS 3.1',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 5080,
            'bateria_tipo'              => 'Li-Ion-Po',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 50,
            'carga_inalambrica'         => false,
            'carga_reversible'          => true,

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
            'redes_4g'  => 'B1, B2, B3, B4, B5, B7, B8, B12, B17, B18, B19, B20, B26, B28, B38, B40, B41, B42, B48, B66, B71',
            'redes_5g'  => 'n1, n2, n3, n5, n7, n8, n12, n20, n28, n38, n40, n41, n48, n66, n71, n77, n78',
            'wifi'      => 'Wi-Fi 6 (802.11ax), Banda Dual, Punto de Acceso, Wi-Fi Direct, MiMo',
            'bluetooth' => 'Bluetooth 5.4, LE, APTx, LDAC, AAC, SBC, A2DP',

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
            'pago_movil'        => 'Google Pay',
            'desbloqueo_facial' => false,
        ]);
    }
}
