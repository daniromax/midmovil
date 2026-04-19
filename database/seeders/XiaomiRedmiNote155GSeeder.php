<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class XiaomiRedmiNote155GSeeder extends Seeder
{
    public function run(): void
    {
        $marca = \App\Models\Marca::firstOrCreate(['nombre' => 'Xiaomi']);

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => 'Redmi Note 15 5G',
            'slug'                      => 'xiaomi-redmi-note-15-5g',
            'fecha_lanzamiento'         => '2024-12-18',
            'estado'                    => 'Disponible',
            'predecesor'                => 'Xiaomi Redmi Note 14 5G',
            'precio'                    => 259.99,
            'imagen'                    => 'smartphones/xiaomi-redmi-note-15-5g/xiaomi-redmi-note-15-5g-morado.png',
            'imagenes_colores'          => [
                'Mist Purple'  => 'smartphones/xiaomi-redmi-note-15-5g/xiaomi-redmi-note-15-5g-morado.png',
                'Black'        => 'smartphones/xiaomi-redmi-note-15-5g/xiaomi-redmi-note-15-5g-negro.png',
                'Glacier Blue' => 'smartphones/xiaomi-redmi-note-15-5g/xiaomi-redmi-note-15-5g-azul.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'Xiaomi HyperOS 2',

            // Diseño
            'dimensiones'               => '75.4 x 164 x 7.4 mm',
            'peso'                      => 178,
            'colores'                   => 'Mist Purple, Black, Glacier Blue',
            'materiales'                => 'Cristal (Frontal), Plástico (Trasero), Plástico (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 90.00,
            'certificado_resistencia'   => 'IP65',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.8,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1080 x 2392 px',
            'ratio_aspecto'             => null,
            'proteccion_pantalla'       => null,
            'densidad_pixeles'          => 388,
            'ratio_refresco'            => 120,
            'brillo'                    => 3200,
            'hdr_pantalla'              => null,
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 2,
            'cam_principal_resolucion'  => 108,
            'cam_principal_apertura'    => 'f/1.7',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => '24 mm',
            'cam_principal_pixel'       => '0.64 µm',
            'cam_principal_sensor_size' => '1/1.67"',
            'cam_principal_ois'         => true,
            'cam_tele_resolucion'       => null,
            'cam_tele_apertura'         => null,
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'cam_uga_resolucion'        => 8,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => '16 mm',
            'cam_uga_pixel'             => '1.12 µm',
            'video_resolucion'          => '4K',
            'video_fps'                 => 30,
            'video_slow_resolucion'     => null,
            'video_slow_fps'            => null,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 20,
            'selfie_apertura'           => 'f/2.2',
            'selfie_angulo'             => null,
            'selfie_pixel'              => null,
            'selfie_video_resolucion'   => 'FHD',

            // Hardware
            'procesador'                => 'Qualcomm Snapdragon 6 Gen 3',
            'gpu'                       => 'Qualcomm Adreno 710',
            'ram'                       => '6-12 GB',
            'almacenamiento'            => '128-512 GB',
            'tipo_almacenamiento'       => 'UFS 2.2',
            'ampliable_sd'              => true,

            // Batería
            'bateria_capacidad'         => 5520,
            'bateria_tipo'              => 'Si/C',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 45,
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
            'redes_4g'  => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B17, B18, B19, B20, B26, B28, B32, B38, B40, B41, B42, B48, B66, B71',
            'redes_5g'  => 'n1, n2, n3, n5, n7, n8, n12, n20, n26, n28, n38, n40, n41, n48, n66, n71, n77, n78',
            'wifi'      => 'Wi-Fi 5 (802.11ac), 802.11a/b/g/n, Banda Dual, Wi-Fi Direct, Punto de Acceso Wi-Fi',
            'bluetooth' => 'Bluetooth 5.1, BLE, A2DP',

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
