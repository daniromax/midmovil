@php
    $s = $smartphone ?? null;
    $v = fn($campo) => old($campo, $s?->$campo);
    $b = fn($campo) => old($campo, $s?->$campo) ? 'checked' : '';
@endphp

{{-- Estilos comunes del formulario --}}
@push('styles')
<style>
.f-input {
    width:100%; background:#242424; border:1px solid #2e2e2e;
    color:#f0f0f0; border-radius:6px; padding:8px 12px;
    font-size:.9rem; box-sizing:border-box; font-family:'Inter',sans-serif;
}
.f-input:focus { border-color:#00c853; outline:none; box-shadow:0 0 0 2px rgba(0,200,83,.15); }
.f-label { display:block; color:#9e9e9e; font-size:.82rem; margin-bottom:4px; }
.f-section { background:#1a1a1a; border:1px solid #2e2e2e; border-radius:10px; margin-bottom:16px; overflow:hidden; }
.f-section-head { padding:12px 16px; cursor:pointer; display:flex; justify-content:space-between;
    align-items:center; font-weight:600; font-size:.9rem; color:#f0f0f0; user-select:none; }
.f-section-body { padding:16px; border-top:1px solid #2e2e2e; }
.f-row { display:grid; gap:12px; margin-bottom:12px; }
.f-row-2 { grid-template-columns:1fr 1fr; }
.f-row-3 { grid-template-columns:1fr 1fr 1fr; }
.f-check { display:flex; align-items:center; gap:8px; color:#9e9e9e; font-size:.88rem; accent-color:#00c853; }
</style>
@endpush

{{-- ── CAMPOS OBLIGATORIOS ────────────────────────────── --}}
<div class="f-section" style="border-color:#00c853;">
    <div class="f-section-head" style="color:#00c853;">Datos principales</div>
    <div class="f-section-body">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Marca <span style="color:#ef5350;">*</span></label>
                <select name="marca_id" class="f-input" required>
                    <option value="">— Seleccionar —</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->id }}"
                            {{ old('marca_id', $s?->marca_id) == $marca->id ? 'selected' : '' }}>
                            {{ $marca->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('marca_id') <div style="color:#ef5350;font-size:.78rem;margin-top:3px;">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="f-label">Estado <span style="color:#ef5350;">*</span></label>
                <select name="estado" class="f-input" required>
                    @foreach(['Disponible','Próximamente','Descatalogado'] as $est)
                        <option value="{{ $est }}" {{ old('estado', $s?->estado) === $est ? 'selected' : '' }}>
                            {{ $est }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">Modelo <span style="color:#ef5350;">*</span></label>
                <input type="text" name="modelo" class="f-input" required
                       value="{{ $v('modelo') }}" placeholder="Ej: Galaxy S25">
                @error('modelo') <div style="color:#ef5350;font-size:.78rem;margin-top:3px;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Precio (€)</label>
                <input type="number" name="precio" class="f-input" step="0.01" min="0"
                       value="{{ $v('precio') }}" placeholder="329.00">
            </div>
            <div>
                <label class="f-label">Predecesor</label>
                <input type="text" name="predecesor" class="f-input"
                       value="{{ $v('predecesor') }}" placeholder="Ej: Nothing Phone (3a)">
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">Imagen principal (subir archivo)</label>
                <input type="file" name="imagen_file" class="f-input" accept="image/*"
                       style="padding:6px 12px;cursor:pointer;">
                @if($s?->imagen)
                    <div style="margin-top:6px;font-size:.8rem;color:#9e9e9e;">
                        Actual: {{ $s->imagen }}
                    </div>
                @endif
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">O URL de imagen</label>
                <input type="text" name="imagen" class="f-input"
                       value="{{ $v('imagen') }}" placeholder="smartphones/marca/modelo.webp">
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">Fecha de lanzamiento</label>
                <input type="date" name="fecha_lanzamiento" class="f-input"
                       value="{{ $v('fecha_lanzamiento') }}">
            </div>
        </div>
    </div>
</div>

{{-- ── 1. SOFTWARE ─────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-software', this)">
        Software <span>▸</span>
    </div>
    <div id="sec-software" class="f-section-body" style="display:none;">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Sistema operativo</label>
                <input type="text" name="sistema_operativo" class="f-input"
                       value="{{ $v('sistema_operativo') }}" placeholder="Android 16">
            </div>
            <div>
                <label class="f-label">Capa de personalización</label>
                <input type="text" name="capa_personalizacion" class="f-input"
                       value="{{ $v('capa_personalizacion') }}" placeholder="Nothing OS 4.1">
            </div>
        </div>
    </div>
</div>

{{-- ── 2. DISEÑO ───────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-diseno', this)">
        Diseño <span>▸</span>
    </div>
    <div id="sec-diseno" class="f-section-body" style="display:none;">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Dimensiones</label>
                <input type="text" name="dimensiones" class="f-input"
                       value="{{ $v('dimensiones') }}" placeholder="77.5 x 163.9 x 8.5 mm">
            </div>
            <div>
                <label class="f-label">Peso (g)</label>
                <input type="number" name="peso" class="f-input" step="0.1"
                       value="{{ $v('peso') }}" placeholder="205">
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Tipo de diseño</label>
                <input type="text" name="tipo_diseno" class="f-input"
                       value="{{ $v('tipo_diseno') }}" placeholder="Cámara en pantalla">
            </div>
            <div>
                <label class="f-label">Certificado de resistencia</label>
                <input type="text" name="certificado_resistencia" class="f-input"
                       value="{{ $v('certificado_resistencia') }}" placeholder="IP64">
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">Colores</label>
                <textarea name="colores" class="f-input" rows="2"
                          placeholder="Negro, Blanco, Azul, Rosa">{{ $v('colores') }}</textarea>
            </div>
        </div>
        <div class="f-row">
            <div>
                <label class="f-label">Materiales</label>
                <textarea name="materiales" class="f-input" rows="2"
                          placeholder="Cristal (Trasero), Aluminio (Marcos)">{{ $v('materiales') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- ── 3. PANTALLA ─────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-pantalla', this)">
        Pantalla <span>▸</span>
    </div>
    <div id="sec-pantalla" class="f-section-body" style="display:none;">
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Tipo de pantalla</label>
                <input type="text" name="tipo_pantalla" class="f-input"
                       value="{{ $v('tipo_pantalla') }}" placeholder="AMOLED">
            </div>
            <div>
                <label class="f-label">Diagonal (")</label>
                <input type="number" name="diagonal_pantalla" class="f-input" step="0.1"
                       value="{{ $v('diagonal_pantalla') }}" placeholder="6.8">
            </div>
            <div>
                <label class="f-label">Categoría resolución</label>
                <input type="text" name="resolucion_categoria" class="f-input"
                       value="{{ $v('resolucion_categoria') }}" placeholder="1.5K">
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Resolución (px)</label>
                <input type="text" name="resolucion_pixeles" class="f-input"
                       value="{{ $v('resolucion_pixeles') }}" placeholder="1224 x 2720 px">
            </div>
            <div>
                <label class="f-label">Ratio de refresco (Hz)</label>
                <input type="number" name="ratio_refresco" class="f-input"
                       value="{{ $v('ratio_refresco') }}" placeholder="120">
            </div>
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Brillo (nits)</label>
                <input type="number" name="brillo" class="f-input"
                       value="{{ $v('brillo') }}" placeholder="4500">
            </div>
            <div>
                <label class="f-label">HDR</label>
                <input type="text" name="hdr_pantalla" class="f-input"
                       value="{{ $v('hdr_pantalla') }}" placeholder="HDR10+">
            </div>
            <div>
                <label class="f-label">Protección</label>
                <input type="text" name="proteccion_pantalla" class="f-input"
                       value="{{ $v('proteccion_pantalla') }}" placeholder="Gorilla Glass 7i">
            </div>
        </div>
        <div class="f-row">
            <label class="f-check">
                <input type="checkbox" name="pantalla_plegable" value="1" {{ $b('pantalla_plegable') }}>
                Pantalla plegable
            </label>
        </div>
    </div>
</div>

{{-- ── 4. AUDIO ─────────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-audio', this)">
        Audio <span>▸</span>
    </div>
    <div id="sec-audio" class="f-section-body" style="display:none;">
        <div class="f-row" style="grid-template-columns:auto auto;justify-content:start;gap:24px;">
            <label class="f-check">
                <input type="checkbox" name="jack_audio" value="1" {{ $b('jack_audio') }}>
                Conector Jack 3.5mm
            </label>
            <label class="f-check">
                <input type="checkbox" name="altavoces_estereo" value="1" {{ $b('altavoces_estereo') }}>
                Altavoces estéreo
            </label>
        </div>
    </div>
</div>

{{-- ── 5. CÁMARA TRASERA ───────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-camara', this)">
        Cámara trasera <span>▸</span>
    </div>
    <div id="sec-camara" class="f-section-body" style="display:none;">
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Nº cámaras</label>
                <input type="number" name="num_camaras_traseras" class="f-input"
                       value="{{ $v('num_camaras_traseras') }}" placeholder="3">
            </div>
            <div>
                <label class="f-label">Flash</label>
                <input type="text" name="flash" class="f-input"
                       value="{{ $v('flash') }}" placeholder="LED">
            </div>
            <div>
                <label class="f-label">Vídeo resolución</label>
                <input type="text" name="video_resolucion" class="f-input"
                       value="{{ $v('video_resolucion') }}" placeholder="4K">
            </div>
        </div>
        <div style="color:#00c853;font-size:.8rem;font-weight:600;margin-bottom:8px;">
            Principal
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Resolución (MP)</label>
                <input type="number" name="cam_principal_resolucion" class="f-input"
                       value="{{ $v('cam_principal_resolucion') }}" placeholder="50">
            </div>
            <div>
                <label class="f-label">Apertura</label>
                <input type="text" name="cam_principal_apertura" class="f-input"
                       value="{{ $v('cam_principal_apertura') }}" placeholder="f/1.9">
            </div>
            <div>
                <label class="f-label">Sensor</label>
                <input type="text" name="cam_principal_sensor" class="f-input"
                       value="{{ $v('cam_principal_sensor') }}" placeholder="Sony LYT-710">
            </div>
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Focal</label>
                <input type="text" name="cam_principal_focal" class="f-input"
                       value="{{ $v('cam_principal_focal') }}" placeholder="24 mm">
            </div>
            <div>
                <label class="f-label">Tamaño píxel</label>
                <input type="text" name="cam_principal_pixel" class="f-input"
                       value="{{ $v('cam_principal_pixel') }}" placeholder="1 µm">
            </div>
            <div style="display:flex;align-items:flex-end;padding-bottom:4px;">
                <label class="f-check">
                    <input type="checkbox" name="cam_principal_ois" value="1" {{ $b('cam_principal_ois') }}>
                    OIS
                </label>
            </div>
        </div>
        <div style="color:#9e9e9e;font-size:.8rem;font-weight:600;margin:8px 0;">
            Ultra gran angular
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Resolución (MP)</label>
                <input type="number" name="cam_uga_resolucion" class="f-input"
                       value="{{ $v('cam_uga_resolucion') }}" placeholder="8">
            </div>
            <div>
                <label class="f-label">Apertura</label>
                <input type="text" name="cam_uga_apertura" class="f-input"
                       value="{{ $v('cam_uga_apertura') }}" placeholder="f/2.2">
            </div>
            <div>
                <label class="f-label">Focal</label>
                <input type="text" name="cam_uga_focal" class="f-input"
                       value="{{ $v('cam_uga_focal') }}" placeholder="15 mm">
            </div>
        </div>
        <div style="color:#9e9e9e;font-size:.8rem;font-weight:600;margin:8px 0;">
            Teleobjetivo
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Resolución (MP)</label>
                <input type="number" name="cam_tele_resolucion" class="f-input"
                       value="{{ $v('cam_tele_resolucion') }}" placeholder="50">
            </div>
            <div>
                <label class="f-label">Apertura</label>
                <input type="text" name="cam_tele_apertura" class="f-input"
                       value="{{ $v('cam_tele_apertura') }}" placeholder="f/2.9">
            </div>
            <div>
                <label class="f-label">Focal</label>
                <input type="text" name="cam_tele_focal" class="f-input"
                       value="{{ $v('cam_tele_focal') }}" placeholder="80 mm">
            </div>
        </div>
        <div class="f-row f-row-2" style="margin-top:4px;">
            <div>
                <label class="f-label">Vídeo FPS</label>
                <input type="number" name="video_fps" class="f-input"
                       value="{{ $v('video_fps') }}" placeholder="30">
            </div>
            <div>
                <label class="f-label">Características cámara</label>
                <textarea name="caracteristicas_camara" class="f-input" rows="2"
                          placeholder="HDR, OIS, EIS, RAW...">{{ $v('caracteristicas_camara') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- ── 6. SELFIE ────────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-selfie', this)">
        Cámara selfie <span>▸</span>
    </div>
    <div id="sec-selfie" class="f-section-body" style="display:none;">
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Resolución (MP)</label>
                <input type="number" name="selfie_resolucion" class="f-input"
                       value="{{ $v('selfie_resolucion') }}" placeholder="32">
            </div>
            <div>
                <label class="f-label">Apertura</label>
                <input type="text" name="selfie_apertura" class="f-input"
                       value="{{ $v('selfie_apertura') }}" placeholder="f/2.2">
            </div>
            <div>
                <label class="f-label">Ángulo</label>
                <input type="text" name="selfie_angulo" class="f-input"
                       value="{{ $v('selfie_angulo') }}" placeholder="89°">
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Tamaño píxel</label>
                <input type="text" name="selfie_pixel" class="f-input"
                       value="{{ $v('selfie_pixel') }}" placeholder="0.7 µm">
            </div>
            <div>
                <label class="f-label">Vídeo resolución</label>
                <input type="text" name="selfie_video_resolucion" class="f-input"
                       value="{{ $v('selfie_video_resolucion') }}" placeholder="FHD">
            </div>
        </div>
    </div>
</div>

{{-- ── 7. HARDWARE ─────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-hardware', this)">
        Hardware <span>▸</span>
    </div>
    <div id="sec-hardware" class="f-section-body" style="display:none;">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Procesador</label>
                <input type="text" name="procesador" class="f-input"
                       value="{{ $v('procesador') }}" placeholder="Snapdragon 7s Gen 4">
            </div>
            <div>
                <label class="f-label">GPU</label>
                <input type="text" name="gpu" class="f-input"
                       value="{{ $v('gpu') }}" placeholder="Adreno 810">
            </div>
        </div>
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">RAM</label>
                <input type="text" name="ram" class="f-input"
                       value="{{ $v('ram') }}" placeholder="8-12 GB">
            </div>
            <div>
                <label class="f-label">Almacenamiento</label>
                <input type="text" name="almacenamiento" class="f-input"
                       value="{{ $v('almacenamiento') }}" placeholder="128-256 GB">
            </div>
            <div>
                <label class="f-label">Tipo almacenamiento</label>
                <input type="text" name="tipo_almacenamiento" class="f-input"
                       value="{{ $v('tipo_almacenamiento') }}" placeholder="UFS 3.1">
            </div>
        </div>
        <label class="f-check">
            <input type="checkbox" name="ampliable_sd" value="1" {{ $b('ampliable_sd') }}>
            Ampliable con microSD
        </label>
    </div>
</div>

{{-- ── 8. BATERÍA ───────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-bateria', this)">
        Batería <span>▸</span>
    </div>
    <div id="sec-bateria" class="f-section-body" style="display:none;">
        <div class="f-row f-row-3">
            <div>
                <label class="f-label">Capacidad (mAh)</label>
                <input type="number" name="bateria_capacidad" class="f-input"
                       value="{{ $v('bateria_capacidad') }}" placeholder="5080">
            </div>
            <div>
                <label class="f-label">Tipo</label>
                <input type="text" name="bateria_tipo" class="f-input"
                       value="{{ $v('bateria_tipo') }}" placeholder="Li-Ion-Po">
            </div>
            <div>
                <label class="f-label">Carga rápida (W)</label>
                <input type="number" name="carga_rapida_vatios" class="f-input"
                       value="{{ $v('carga_rapida_vatios') }}" placeholder="50">
            </div>
        </div>
        <div class="f-row" style="grid-template-columns:auto auto auto;justify-content:start;gap:24px;">
            <label class="f-check">
                <input type="checkbox" name="bateria_extraible" value="1" {{ $b('bateria_extraible') }}>
                Batería extraíble
            </label>
            <label class="f-check">
                <input type="checkbox" name="carga_inalambrica" value="1" {{ $b('carga_inalambrica') }}>
                Carga inalámbrica
            </label>
            <label class="f-check">
                <input type="checkbox" name="carga_reversible" value="1" {{ $b('carga_reversible') }}>
                Carga reversible
            </label>
        </div>
    </div>
</div>

{{-- ── 9. SENSORES ─────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-sensores', this)">
        Sensores <span>▸</span>
    </div>
    <div id="sec-sensores" class="f-section-body" style="display:none;">
        <div class="f-row" style="grid-template-columns:repeat(3,auto);justify-content:start;gap:16px 32px;">
            <label class="f-check">
                <input type="checkbox" name="sensor_huella" value="1" {{ $b('sensor_huella') }}>
                Huella dactilar
            </label>
            <label class="f-check">
                <input type="checkbox" name="sensor_proximidad" value="1" {{ $b('sensor_proximidad') }}>
                Proximidad
            </label>
            <label class="f-check">
                <input type="checkbox" name="sensor_luz" value="1" {{ $b('sensor_luz') }}>
                Sensor de luz
            </label>
            <label class="f-check">
                <input type="checkbox" name="acelerometro" value="1" {{ $b('acelerometro') }}>
                Acelerómetro
            </label>
            <label class="f-check">
                <input type="checkbox" name="brujula" value="1" {{ $b('brujula') }}>
                Brújula
            </label>
            <label class="f-check">
                <input type="checkbox" name="giroscopio" value="1" {{ $b('giroscopio') }}>
                Giróscopo
            </label>
            <label class="f-check">
                <input type="checkbox" name="barometro" value="1" {{ $b('barometro') }}>
                Barómetro
            </label>
            <label class="f-check">
                <input type="checkbox" name="nfc" value="1" {{ $b('nfc') }}>
                NFC
            </label>
        </div>
        <div class="f-row" style="margin-top:12px;max-width:300px;">
            <div>
                <label class="f-label">Tipo de huella</label>
                <input type="text" name="sensor_huella_tipo" class="f-input"
                       value="{{ $v('sensor_huella_tipo') }}" placeholder="Bajo pantalla">
            </div>
        </div>
    </div>
</div>

{{-- ── 10. CONECTIVIDAD ────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-conect', this)">
        Conectividad <span>▸</span>
    </div>
    <div id="sec-conect" class="f-section-body" style="display:none;">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Wi-Fi</label>
                <input type="text" name="wifi" class="f-input"
                       value="{{ $v('wifi') }}" placeholder="Wi-Fi 6 (802.11ax)">
            </div>
            <div>
                <label class="f-label">Bluetooth</label>
                <input type="text" name="bluetooth" class="f-input"
                       value="{{ $v('bluetooth') }}" placeholder="Bluetooth 5.4">
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">Tipo SIM</label>
                <input type="text" name="sim_tipo" class="f-input"
                       value="{{ $v('sim_tipo') }}" placeholder="Nano SIM">
            </div>
            <div>
                <label class="f-label">Pago móvil</label>
                <input type="text" name="pago_movil" class="f-input"
                       value="{{ $v('pago_movil') }}" placeholder="Google Pay">
            </div>
        </div>
        <div class="f-row" style="grid-template-columns:repeat(4,auto);justify-content:start;gap:16px 32px;margin-top:4px;">
            <label class="f-check"><input type="checkbox" name="dual_sim" value="1" {{ $b('dual_sim') }}> Dual SIM</label>
            <label class="f-check"><input type="checkbox" name="usb_tipo_c" value="1" {{ $b('usb_tipo_c') }}> USB Tipo-C</label>
            <label class="f-check"><input type="checkbox" name="usb_otg" value="1" {{ $b('usb_otg') }}> USB OTG</label>
            <label class="f-check"><input type="checkbox" name="desbloqueo_facial" value="1" {{ $b('desbloqueo_facial') }}> Desbloqueo facial</label>
            <label class="f-check"><input type="checkbox" name="gps" value="1" {{ $b('gps') }}> GPS</label>
            <label class="f-check"><input type="checkbox" name="agps" value="1" {{ $b('agps') }}> A-GPS</label>
            <label class="f-check"><input type="checkbox" name="glonass" value="1" {{ $b('glonass') }}> Glonass</label>
            <label class="f-check"><input type="checkbox" name="galileo" value="1" {{ $b('galileo') }}> Galileo</label>
            <label class="f-check"><input type="checkbox" name="beidou" value="1" {{ $b('beidou') }}> Beidou</label>
            <label class="f-check"><input type="checkbox" name="radio_fm" value="1" {{ $b('radio_fm') }}> Radio FM</label>
            <label class="f-check"><input type="checkbox" name="uwb" value="1" {{ $b('uwb') }}> UWB</label>
        </div>
    </div>
</div>

{{-- ── 11. REDES ───────────────────────────────────────── --}}
<div class="f-section">
    <div class="f-section-head" onclick="toggleSection('sec-redes', this)">
        Redes <span>▸</span>
    </div>
    <div id="sec-redes" class="f-section-body" style="display:none;">
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">2G</label>
                <textarea name="redes_2g" class="f-input" rows="2"
                          placeholder="B5 (GSM-850), B8 (E-GSM-900)...">{{ $v('redes_2g') }}</textarea>
            </div>
            <div>
                <label class="f-label">3G</label>
                <textarea name="redes_3g" class="f-input" rows="2"
                          placeholder="B1 (2100), B2 (1900)...">{{ $v('redes_3g') }}</textarea>
            </div>
        </div>
        <div class="f-row f-row-2">
            <div>
                <label class="f-label">4G</label>
                <textarea name="redes_4g" class="f-input" rows="2"
                          placeholder="B1, B2, B3, B4...">{{ $v('redes_4g') }}</textarea>
            </div>
            <div>
                <label class="f-label">5G</label>
                <textarea name="redes_5g" class="f-input" rows="2"
                          placeholder="n1, n2, n3...">{{ $v('redes_5g') }}</textarea>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleSection(id, btn) {
    const el  = document.getElementById(id);
    const arrow = btn.querySelector('span');
    if (el.style.display === 'none') {
        el.style.display = 'block';
        arrow.textContent = '▾';
    } else {
        el.style.display = 'none';
        arrow.textContent = '▸';
    }
}
</script>
@endpush
