<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Smartphone extends Model
{
    protected $fillable = [
        'marca_id',
        'modelo',
        'slug',
        'fecha_lanzamiento',
        'estado',
        'predecesor',
        'precio',
        'imagen',
        'imagenes_colores',
        // SOFTWARE
        'sistema_operativo',
        'capa_personalizacion',
        // DISEÑO
        'dimensiones',
        'peso',
        'colores',
        'materiales',
        'tipo_diseno',
        'ratio_ocupacion_pantalla',
        'certificado_resistencia',
        // PANTALLA
        'tipo_pantalla',
        'diagonal_pantalla',
        'resolucion_categoria',
        'resolucion_pixeles',
        'ratio_aspecto',
        'proteccion_pantalla',
        'densidad_pixeles',
        'ratio_refresco',
        'brillo',
        'hdr_pantalla',
        'pantalla_plegable',
        // AUDIO
        'jack_audio',
        'altavoces_estereo',
        // CÁMARA TRASERA
        'num_camaras_traseras',
        'cam_principal_resolucion',
        'cam_principal_apertura',
        'cam_principal_sensor',
        'cam_principal_focal',
        'cam_principal_pixel',
        'cam_principal_sensor_size',
        'cam_principal_ois',
        'cam_uga_resolucion',
        'cam_uga_apertura',
        'cam_uga_focal',
        'cam_uga_pixel',
        'cam_tele_resolucion',
        'cam_tele_apertura',
        'cam_tele_focal',
        'cam_tele_pixel',
        'video_resolucion',
        'video_fps',
        'video_slow_resolucion',
        'video_slow_fps',
        'flash',
        'caracteristicas_camara',
        // CÁMARA SELFIE
        'selfie_resolucion',
        'selfie_apertura',
        'selfie_angulo',
        'selfie_pixel',
        'selfie_video_resolucion',
        // HARDWARE
        'procesador',
        'gpu',
        'ram',
        'almacenamiento',
        'tipo_almacenamiento',
        'ampliable_sd',
        // BATERÍA
        'bateria_capacidad',
        'bateria_tipo',
        'bateria_extraible',
        'carga_rapida_vatios',
        'carga_inalambrica',
        'carga_reversible',
        // SENSORES
        'sensor_huella',
        'sensor_huella_tipo',
        'sensor_proximidad',
        'sensor_luz',
        'acelerometro',
        'brujula',
        'giroscopio',
        'barometro',
        'nfc',
        // REDES
        'redes_2g',
        'redes_3g',
        'redes_4g',
        'redes_5g',
        'wifi',
        'bluetooth',
        // CONECTIVIDAD
        'sim_tipo',
        'dual_sim',
        'usb_tipo_c',
        'usb_otg',
        // NAVEGACIÓN
        'gps',
        'agps',
        'glonass',
        'galileo',
        'beidou',
        // OTROS
        'radio_fm',
        'uwb',
        'pago_movil',
        'desbloqueo_facial',
    ];

    protected $casts = [
        'imagenes_colores'   => 'array',
        'pantalla_plegable'  => 'boolean',
        'jack_audio'         => 'boolean',
        'altavoces_estereo'  => 'boolean',
        'cam_principal_ois'  => 'boolean',
        'ampliable_sd'       => 'boolean',
        'bateria_extraible'  => 'boolean',
        'carga_inalambrica'  => 'boolean',
        'carga_reversible'   => 'boolean',
        'sensor_huella'      => 'boolean',
        'sensor_proximidad'  => 'boolean',
        'sensor_luz'         => 'boolean',
        'acelerometro'       => 'boolean',
        'brujula'            => 'boolean',
        'giroscopio'         => 'boolean',
        'barometro'          => 'boolean',
        'nfc'                => 'boolean',
        'dual_sim'           => 'boolean',
        'usb_tipo_c'         => 'boolean',
        'usb_otg'            => 'boolean',
        'gps'                => 'boolean',
        'agps'               => 'boolean',
        'glonass'            => 'boolean',
        'galileo'            => 'boolean',
        'beidou'             => 'boolean',
        'radio_fm'           => 'boolean',
        'uwb'                => 'boolean',
        'desbloqueo_facial'  => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function generarSlug(string $texto): string
    {
        return \Illuminate\Support\Str::slug($texto);
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    // inversa de la relación en User
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoritos', 'smartphone_id', 'user_id');
    }
}
