<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VivoV505GSeeder extends Seeder
{
    public function run(): void
    {
        $marca  = \App\Models\Marca::firstOrCreate(['nombre' => 'Vivo']);
        $modelo = 'vivo V50 5G';

        \App\Models\Smartphone::create([
            'marca_id'                  => $marca->id,
            'modelo'                    => $modelo,
            'slug'                      => Str::slug($modelo),
            'fecha_lanzamiento'         => '2025-02-17',
            'precio'                    => 459.00,
            'imagen'                    => 'smartphones/vivo-v50-5g/vivo-v50-5g-black.png',
            'imagenes_colores'          => [
                'Negro'  => 'smartphones/vivo-v50-5g/vivo-v50-5g-black.png',
                'Morado' => 'smartphones/vivo-v50-5g/vivo-v50-5g-purple.png',
            ],

            // Software
            'sistema_operativo'         => 'Android 15',
            'capa_personalizacion'      => 'Funtouch OS 15',

            // Diseño
            'dimensiones'               => '76.7 x 163.3 x 7.4 mm',
            'peso'                      => 189,
            'colores'                   => 'Negro, Morado',
            'materiales'                => 'Cristal (Frontal), Cristal (Trasero), Aluminio (Marcos)',
            'tipo_diseno'               => 'Cámara en pantalla',
            'ratio_ocupacion_pantalla'  => 89.00,
            'certificado_resistencia'   => 'IP69',

            // Pantalla
            'tipo_pantalla'             => 'AMOLED',
            'diagonal_pantalla'         => 6.8,
            'resolucion_categoria'      => 'Full HD+',
            'resolucion_pixeles'        => '1080 x 2392 px',
            'ratio_aspecto'             => null,
            'proteccion_pantalla'       => 'Protección de cristal propietaria',
            'densidad_pixeles'          => 399,
            'ratio_refresco'            => 120,
            'brillo'                    => 4500,
            'hdr_pantalla'              => 'HDR10+',
            'pantalla_plegable'         => false,

            // Audio
            'jack_audio'                => false,
            'altavoces_estereo'         => true,

            // Cámara trasera
            'num_camaras_traseras'      => 2,
            'cam_principal_resolucion'  => 50,
            'cam_principal_apertura'    => 'f/1.9',
            'cam_principal_sensor'      => null,
            'cam_principal_focal'       => '23 mm',
            'cam_principal_pixel'       => '1 µm',
            'cam_principal_sensor_size' => '1/1.55"',
            'cam_principal_ois'         => true,
            'cam_uga_resolucion'        => 50,
            'cam_uga_apertura'          => 'f/2.0',
            'cam_uga_focal'             => '15 mm',
            'cam_uga_pixel'             => '0.64 µm',
            'cam_tele_resolucion'       => null,
            'cam_tele_apertura'         => null,
            'cam_tele_focal'            => null,
            'cam_tele_pixel'            => null,
            'video_resolucion'          => '4K',
            'video_fps'                 => 30,
            'video_slow_resolucion'     => 'FHD',
            'video_slow_fps'            => null,
            'flash'                     => 'LED',
            'caracteristicas_camara'    => 'HDR, OIS, EIS, Autofocus, Autofocus Continuo, Autofocus por Detección de Fase, Enfoque manual',

            // Selfie
            'selfie_resolucion'         => 50,
            'selfie_apertura'           => 'f/2.0',
            'selfie_angulo'             => '92°',
            'selfie_pixel'              => '0.64 µm',
            'selfie_video_resolucion'   => '4K',

            // Hardware
            'procesador'                => 'Qualcomm Snapdragon 7 Gen 3',
            'gpu'                       => 'Qualcomm Adreno 720',
            'ram'                       => '12 GB',
            'almacenamiento'            => '512 GB',
            'tipo_almacenamiento'       => 'UFS 2.2',
            'ampliable_sd'              => false,

            // Batería
            'bateria_capacidad'         => 6000,
            'bateria_tipo'              => 'Si/C',
            'bateria_extraible'         => false,
            'carga_rapida_vatios'       => 90,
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

            // Redes (datos recibidos)
            'redes_2g' => 'B5 (GSM-850), B8 (E-GSM-900), B2 (PCS-1900), B3 (DCS-1800)',
            'redes_3g' => 'B1 (2100), B2 (1900), B4 (1700), B5 (850), B6 (800), B8 (900)',
            'redes_4g' => 'B1, B2, B3, B4, B5, B7, B8, B12, B13, B17, B18, B19, B20, B25, B26, B28, B32, B38, B39, B40, B41, B42, B66',
            'redes_5g' => 'n1, n2, n3, n5, n7, n8, n20, n26, n28, n38, n40, n41, n66, n75, n77, n78',

            // Conectividad
            'wifi'              => 'Wi-Fi 5 (802.11ac), Banda Dual, Punto de Acceso',
            'bluetooth'         => 'Bluetooth 5.4, LE, A2DP',
            'sim_tipo'          => 'Nano SIM, eSIM',
            'dual_sim'          => true,
            'usb_tipo_c'        => true,
            'usb_otg'           => true,

            // Navegación
            'gps'               => true,
            'agps'              => true,
            'glonass'           => true,
            'galileo'           => true,
            'beidou'            => true,

            // Otros
            'radio_fm'          => false,
            'uwb'               => false,
            'pago_movil'        => 'Google Pay',
            'desbloqueo_facial' => true,
        ]);
    }
}
