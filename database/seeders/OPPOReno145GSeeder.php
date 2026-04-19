<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OPPOReno145GSeeder extends Seeder
{
    public function run(): void
    {
        $marca = \App\Models\Marca::firstOrCreate(['nombre' => 'OPPO']);

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => 'Reno14 5G',
            'slug'                      => 'oppo-reno14-5g',
            'fecha_lanzamiento'         => '2025-05-15',
            'estado'                    => 'Disponible',
            'predecesor'                => 'OPPO Reno13 5G',
            'precio'                    => 499.00,
            'imagen'                    => 'smartphones/oppo-reno14-5g/oppo-reno-14-5g-white.png',
            'imagenes_colores'          => [
                'Luminous Green' => 'smartphones/oppo-reno14-5g/oppo-reno-14-5g-green.png',
                'Opal White'     => 'smartphones/oppo-reno14-5g/oppo-reno-14-5g-white.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'ColorOS 15.0',

            // Diseño
            'dimensiones'               => '74.7 x 157.9 x 7.4 mm',
            'peso'                      => 187,
            'colores'                   => 'Luminous Green, Opal White',
            'materiales'                => 'Cristal (Frontal), Cristal (Trasero), Aluminio (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 90.00,
            'certificado_resistencia'   => 'IP68',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.6,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1256 x 2760 px',
            'ratio_aspecto'             => null,
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 460,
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
            'cam_principal_focal'       => '26 mm',
            'cam_principal_pixel'       => null,
            'cam_principal_sensor_size' => null,
            'cam_principal_ois'         => true,
            'cam_tele_resolucion'       => 50,
            'cam_tele_apertura'         => 'f/2.8',
            'cam_tele_focal'            => '80 mm',
            'cam_tele_pixel'            => null,
            'cam_uga_resolucion'        => 8,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => '15 mm',
            'cam_uga_pixel'             => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 60,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 120,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 50,
            'selfie_apertura'           => 'f/2.0',
            'selfie_angulo'             => '90°',
            'selfie_pixel'              => null,
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'MediaTek Dimensity 8350',
            'gpu'                       => 'ARM G615-MC6',
            'ram'                       => '12 GB',
            'almacenamiento'            => '256-512 GB',
            'tipo_almacenamiento'       => 'UFS 3.1',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 6000,
            'bateria_tipo'              => 'Li-Po',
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
            'redes_2g'  => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g'  => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B6 (800), B8 (900), B19 (800)',
            'redes_4g'  => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B17, B18, B19, B20, B26, B28, B32, B38, B39, B40, B41, B66',
            'redes_5g'  => 'n1, n2, n3, n5, n7, n8, n12, n20, n26, n28, n38, n40, n41, n66, n77, n78',
            'wifi'      => 'Wi-Fi 6E (802.11ax), 802.11a/b/g/n/ac, Banda Dual, Wi-Fi Direct, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth' => 'Bluetooth 5.4, BLE, APTx, APTx HD, A2DP, LDAC, AAC, SBC',

            // Conectividad
            'sim_tipo'   => 'Nano SIM, eSIM',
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
