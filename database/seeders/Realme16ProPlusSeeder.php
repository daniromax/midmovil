<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class Realme16ProPlusSeeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'Realme']);
        $modelo = 'realme 16 Pro+ 5G';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2026-01-06',
            'precio'                    => 479.00,
            'imagen'                    => 'smartphones/realme-16proplus/realme-16proplus-gris.png',
            'imagenes_colores'          => [
                'Grey' => 'smartphones/realme-16proplus/realme-16proplus-gris.png',
                'Gold' => 'smartphones/realme-16proplus/realme-16proplus-dorado.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'realme UI 7.0',

            // Diseño
            'dimensiones'               => '76.3 x 162.5 x 8.5 mm',
            'peso'                      => 198,
            'colores'                   => 'Grey, Gold, Camelia Pink',
            'materiales'                => 'Plástico (Cuerpo completo), Cristal (Frontal)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 94.00, // Fuente indicaba 9400% (error tipográfico)
            'certificado_resistencia'   => 'IP69',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.8,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1280 x 2800 px',
            'ratio_aspecto'             => '20:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 453,
            'ratio_refresco'            => 144,
            'brillo'                    => 1800,
            'hdr_pantalla'              => 'HDR10+',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 3,
            'cam_principal_resolucion'  => 200,
            'cam_principal_apertura'    => 'f/1.8',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => null,
            'cam_principal_pixel'       => null,
            'cam_principal_sensor_size' => null,
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 8,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => null,
            'cam_uga_pixel'             => null,
            'cam_tele_resolucion'       => 50,
            'cam_tele_apertura'         => 'f/2.8',
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 60,
            'video_slow_resolucion'     => 'HD',
            'video_slow_fps'            => 240,
            'flash'                     => 'Dual LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie (Omnivision OV50D40 Light Hunter 400)
            'selfie_resolucion'         => 50,
            'selfie_apertura'           => 'f/2.4',
            'selfie_angulo'             => '87°',
            'selfie_pixel'              => '0.61 µm',
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Qualcomm Snapdragon 7 Gen 4',
            'gpu'                       => 'Adreno 722',
            'ram'                       => '8-12 GB',
            'almacenamiento'            => '128-512 GB',
            'tipo_almacenamiento'       => 'UFS 3.1',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 7000,
            'bateria_tipo'              => 'Li-Ion-Po',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 80,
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
            'redes_2g' => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B6 (800), B8 (900), B19 (800)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B17, B18, B19, B20, B26, B28, B32, B38, B40, B41, B42, B43, B48, B66',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n20, n26, n28, n38, n40, n41, n66, n77, n78',
            'wifi'     => 'Wi-Fi 6 (802.11ax), 802.11a/b/g/n/ac, Banda Dual, Wi-Fi Direct, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth'=> 'Bluetooth 5.4, BLE, APTx, APTx HD, LDAC, AAC, SBC',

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
