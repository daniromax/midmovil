<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smartphones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('marca_id');
            $table->foreign('marca_id')->references('id')->on('marcas')->onDelete('cascade');
            $table->string('modelo');
            $table->date('fecha_lanzamiento')->nullable();
            $table->string('estado')->default('Disponible');
            $table->string('predecesor')->nullable();
            $table->decimal('precio', 8, 2)->nullable();
            $table->string('imagen')->nullable();

            // SOFTWARE
            $table->string('sistema_operativo')->nullable();
            $table->string('capa_personalizacion')->nullable();

            // DISEÑO
            $table->string('dimensiones')->nullable();
            $table->decimal('peso', 5, 1)->nullable();
            $table->text('colores')->nullable();
            $table->text('materiales')->nullable();
            $table->string('tipo_diseno')->nullable();
            $table->decimal('ratio_ocupacion_pantalla', 5, 2)->nullable();
            $table->string('certificado_resistencia')->nullable();

            // PANTALLA
            $table->string('tipo_pantalla')->nullable();
            $table->decimal('diagonal_pantalla', 3, 1)->nullable();
            $table->string('resolucion_categoria')->nullable();
            $table->string('resolucion_pixeles')->nullable();
            $table->string('ratio_aspecto')->nullable();
            $table->string('proteccion_pantalla')->nullable();
            $table->integer('densidad_pixeles')->nullable();
            $table->integer('ratio_refresco')->nullable();
            $table->integer('brillo')->nullable();
            $table->string('hdr_pantalla')->nullable();
            $table->boolean('pantalla_plegable')->default(false);

            // AUDIO
            $table->boolean('jack_audio')->default(false);
            $table->boolean('altavoces_estereo')->default(false);

            // CÁMARA TRASERA
            $table->integer('num_camaras_traseras')->nullable();
            $table->integer('cam_principal_resolucion')->nullable();
            $table->string('cam_principal_apertura')->nullable();
            $table->string('cam_principal_sensor')->nullable();
            $table->string('cam_principal_focal')->nullable();
            $table->string('cam_principal_pixel')->nullable();
            $table->string('cam_principal_sensor_size')->nullable();
            $table->boolean('cam_principal_ois')->default(false);
            $table->integer('cam_uga_resolucion')->nullable();
            $table->string('cam_uga_apertura')->nullable();
            $table->string('cam_uga_focal')->nullable();
            $table->string('cam_uga_pixel')->nullable();
            $table->integer('cam_tele_resolucion')->nullable();
            $table->string('cam_tele_apertura')->nullable();
            $table->string('cam_tele_focal')->nullable();
            $table->string('cam_tele_pixel')->nullable();
            $table->string('video_resolucion')->nullable();
            $table->integer('video_fps')->nullable();
            $table->string('video_slow_resolucion')->nullable();
            $table->integer('video_slow_fps')->nullable();
            $table->string('flash')->nullable();
            $table->text('caracteristicas_camara')->nullable();

            // CÁMARA SELFIE
            $table->integer('selfie_resolucion')->nullable();
            $table->string('selfie_apertura')->nullable();
            $table->string('selfie_angulo')->nullable();
            $table->string('selfie_pixel')->nullable();
            $table->string('selfie_video_resolucion')->nullable();

            // HARDWARE
            $table->string('procesador')->nullable();
            $table->string('gpu')->nullable();
            $table->string('ram')->nullable();
            $table->string('almacenamiento')->nullable();
            $table->string('tipo_almacenamiento')->nullable();
            $table->boolean('ampliable_sd')->default(false);

            // BATERÍA
            $table->integer('bateria_capacidad')->nullable();
            $table->string('bateria_tipo')->nullable();
            $table->boolean('bateria_extraible')->default(false);
            $table->integer('carga_rapida_vatios')->nullable();
            $table->boolean('carga_inalambrica')->default(false);
            $table->boolean('carga_reversible')->default(false);

            // SENSORES
            $table->boolean('sensor_huella')->default(false);
            $table->string('sensor_huella_tipo')->nullable();
            $table->boolean('sensor_proximidad')->default(false);
            $table->boolean('sensor_luz')->default(false);
            $table->boolean('acelerometro')->default(false);
            $table->boolean('brujula')->default(false);
            $table->boolean('giroscopio')->default(false);
            $table->boolean('barometro')->default(false);
            $table->boolean('nfc')->default(false);

            // REDES
            $table->string('redes_2g')->nullable();
            $table->string('redes_3g')->nullable();
            $table->string('redes_4g')->nullable();
            $table->string('redes_5g')->nullable();
            $table->string('wifi')->nullable();
            $table->string('bluetooth')->nullable();

            // CONECTIVIDAD
            $table->string('sim_tipo')->nullable();
            $table->boolean('dual_sim')->default(false);
            $table->boolean('usb_tipo_c')->default(false);
            $table->boolean('usb_otg')->default(false);

            // NAVEGACIÓN
            $table->boolean('gps')->default(false);
            $table->boolean('agps')->default(false);
            $table->boolean('glonass')->default(false);
            $table->boolean('galileo')->default(false);
            $table->boolean('beidou')->default(false);

            // OTROS
            $table->boolean('radio_fm')->default(false);
            $table->boolean('uwb')->default(false);
            $table->string('pago_movil')->nullable();
            $table->boolean('desbloqueo_facial')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartphones');
    }
};
