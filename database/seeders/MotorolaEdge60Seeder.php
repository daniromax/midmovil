<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MotorolaEdge60Seeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'Motorola']);
        $modelo = 'Motorola Edge 60';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2025-04-24',
            'precio'                    => 429.00,
            'imagen'                    => 'smartphones/motorola-edge60/motorola-edge60-shamrock.png',
            'imagenes_colores'          => [
                'PANTONE Shamrock'      => 'smartphones/motorola-edge60/motorola-edge60-shamrock.png',
                'PANTONE Gibraltar Sea' => 'smartphones/motorola-edge60/motorola-edge60-gibraltar.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => null,

            // Diseño
            'dimensiones'               => '73 x 161 x 7.9 mm',
            'peso'                      => 179,
            'colores'                   => 'PANTONE Shamrock, PANTONE Gibraltar Sea',
            'materiales'                => 'Cristal (Frontal), Plástico (Trasero), Plástico (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 91.00,
            'certificado_resistencia'   => 'IP69',

            // Pantalla
            'tipo_pantalla'             => 'P OLED',
            'diagonal_pantalla'         => 6.7,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1220 x 2712 px',
            'ratio_aspecto'             => '20:9',
            'proteccion_pantalla'       => 'Corning Gorilla Glass 7i',
            'densidad_pixeles'          => 446,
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
            'cam_principal_apertura'    => 'f/1.8',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => '24 mm',
            'cam_principal_pixel'       => '1 µm',
            'cam_principal_sensor_size' => '1/1.56"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 50,
            'cam_uga_apertura'          => 'f/2.0',
            'cam_uga_focal'             => '12 mm',
            'cam_uga_pixel'             => '0.64 µm',
            'cam_tele_resolucion'       => 10,
            'cam_tele_apertura'         => 'f/2.0',
            'cam_tele_focal'            => '73 mm',
            'cam_tele_pixel'            => '1 µm',
            'video_resolucion'          => '4K',
            'video_fps'                 => 30,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => 240,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 50,
            'selfie_apertura'           => 'f/2.0',
            'selfie_angulo'             => null,
            'selfie_pixel'              => '0.64 µm',
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'MediaTek Dimensity 7300',
            'gpu'                       => 'ARM Mali-G615 MC2',
            'ram'                       => '12 GB',
            'almacenamiento'            => '512 GB',
            'tipo_almacenamiento'       => 'uMCP',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 5200,
            'bateria_tipo'              => 'Li-Po',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 68,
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
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B8 (900)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B17, B18, B19, B20, B25, B26, B28, B32, B34, B39, B40, B41, B42, B43, B48, B66',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n20, n26, n28, n38, n40, n41, n66, n75, n77, n78',
            'wifi'     => 'Wi-Fi 6 (802.11ax), 802.11a/b/g/n/ac, Banda Dual, Punto de Acceso Wi-Fi',
            'bluetooth'=> 'Bluetooth 5.4, BLE, A2DP',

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
            'beidou'  => false,

            // Otros
            'radio_fm'          => false,
            'uwb'               => false,
            'pago_movil'        => 'Google Pay',
            'desbloqueo_facial' => true,
        ]);
    }
}
