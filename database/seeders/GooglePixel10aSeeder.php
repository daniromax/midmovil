<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GooglePixel10aSeeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'Google']);
        $modelo = 'Google Pixel 10a';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2026-02-18',
            'precio'                    => 549.00,
            'imagen'                    => 'smartphones/google-pixel-10a/google-pixel-10a-obsidiana.png',
            'imagenes_colores'          => [
                'Obsidian' => 'smartphones/google-pixel-10a/google-pixel-10a-obsidiana.png',
                'Fog'      => 'smartphones/google-pixel-10a/google-pixel-10a-gris.png',
                'Berry'    => 'smartphones/google-pixel-10a/google-pixel-10a-frambuesa.png',
                'Lavender' => 'smartphones/google-pixel-10a/google-pixel-10a-lavanda.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 16',
            'capa_personalizacion'      => null,

            // Diseño
            'dimensiones'               => '73 x 153.9 x 9 mm',
            'peso'                      => 183,
            'colores'                   => 'Obsidian, Fog, Berry, Lavender',
            'materiales'                => 'Cristal (Frontal), Plástico (Trasero), Aluminio (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 85.00,
            'certificado_resistencia'   => 'IP68',

            // Pantalla
            'tipo_pantalla'             => 'P OLED',
            'diagonal_pantalla'         => 6.3,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1080 x 2424 px',
            'ratio_aspecto'             => '20:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 422,
            'ratio_refresco'            => 120,
            'brillo'                    => 3000,
            'hdr_pantalla'              => null,
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 2,
            'cam_principal_resolucion'  => 48,
            'cam_principal_apertura'    => 'f/1.7',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => '25 mm',
            'cam_principal_pixel'       => '0.8 µm',
            'cam_principal_sensor_size' => '1/2"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 13,
            'cam_uga_apertura'          => 'f/2.2',
            'cam_uga_focal'             => '12 mm',
            'cam_uga_pixel'             => '1.12 µm',
            'cam_tele_resolucion'       => null,
            'cam_tele_apertura'         => null,
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 60,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 240,
            'flash'                     => 'Dual LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 13,
            'selfie_apertura'           => 'f/2.2',
            'selfie_angulo'             => '96°',
            'selfie_pixel'              => '1.12 µm',
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Google Tensor G4',
            'gpu'                       => 'ARM Mali-G715 MP7',
            'ram'                       => '8 GB',
            'almacenamiento'            => '128-256 GB',
            'tipo_almacenamiento'       => 'UFS 3.1',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 5100,
            'bateria_tipo'              => 'Li-Po',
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
            'barometro'                 => true,
            'nfc'                       => true,

            // Redes
            'redes_2g' => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B8 (900)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B14, B17, B20, B25, B26, B28, B29, B30, B38, B41, B48, B66, B71',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n12, n14, n20, n25, n26, n28, n29, n30, n38, n41, n48, n66, n70, n71, n77, n78',
            'wifi'     => 'Wi-Fi 6E (802.11ax), 802.11a/b/g/n/ac, Triple Banda, Punto de Acceso Wi-Fi, Wi-Fi MiMo',
            'bluetooth'=> 'Bluetooth 6, BLE, A2DP',

            // Conectividad
            'sim_tipo'   => 'Nano SIM, eSIM',
            'dual_sim'   => true,
            'usb_tipo_c' => false,
            'usb_otg'    => false,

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
