<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OnePlusNord5Seeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'OnePlus']);
        $modelo = 'OnePlus Nord 5';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2025-07-08',
            'precio'                    => 489.00,
            'imagen'                    => 'smartphones/oneplus-nord-5/oneplus-nord-5-grey.png',
            'imagenes_colores'          => [
                'Phantom Grey' => 'smartphones/oneplus-nord-5/oneplus-nord-5-grey.png',
                'Marble Sands' => 'smartphones/oneplus-nord-5/oneplus-nord-5-sands.png',
                'Dry Ice'      => 'smartphones/oneplus-nord-5/oneplus-nord-5-hielo.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'OxygenOS 15',

            // Diseño
            'dimensiones'               => '77 x 163.4 x 8.1 mm',
            'peso'                      => 211,
            'colores'                   => 'Phantom Grey, Marble Sands, Dry Ice',
            'materiales'                => 'Cristal (Frontal), Cristal (Trasero), Plástico (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 90.00,
            'certificado_resistencia'   => 'IP65',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.8,
            'resolucion_categoria'      => '1.5K',
            'resolucion_pixeles'        => '1272 x 2800 px',
            'ratio_aspecto'             => '19.8:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 450,
            'ratio_refresco'            => 144,
            'brillo'                    => 800,
            'hdr_pantalla'              => 'HDR10+',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 2,
            'cam_principal_resolucion'  => 50,
            'cam_principal_apertura'    => 'f/1.8',
            'cam_principal_sensor'      => 'Sony LYT-700',
            'cam_principal_focal'       => '24 mm',
            'cam_principal_pixel'       => '1 µm',
            'cam_principal_sensor_size' => '1/1.56"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 8,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => '15 mm',
            'cam_uga_pixel'             => '1.12 µm',
            'cam_tele_resolucion'       => null,
            'cam_tele_apertura'         => null,
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 60,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 120,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie (Samsung ISOCELL JN5)
            'selfie_resolucion'         => 50,
            'selfie_apertura'           => 'f/2.0',
            'selfie_angulo'             => '90°',
            'selfie_pixel'              => '0.64 µm',
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Qualcomm Snapdragon 8s Gen 3',
            'gpu'                       => 'Qualcomm Adreno 735',
            'ram'                       => '8-12 GB',
            'almacenamiento'            => '256-512 GB',
            'tipo_almacenamiento'       => 'UFS 3.1',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 5200,
            'bateria_tipo'              => 'Si/C',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 80,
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
            'redes_2g' => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B6 (800), B8 (900), B19 (800)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B17, B18, B19, B20, B26, B28, B32, B38, B39, B40, B41, B42, B66',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n12, n20, n28, n38, n40, n41, n66, n75, n77, n78',
            'wifi'     => 'Wi-Fi 6 (802.11ax), 802.11a/b/g/n/ac, Banda Dual, Wi-Fi Direct, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth'=> 'Bluetooth 5.4, BLE, APTx, APTx HD, A2DP, LDAC, AAC, SBC',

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
            'desbloqueo_facial' => true,
        ]);
    }
}
