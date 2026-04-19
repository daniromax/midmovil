<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Smartphone;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SmartphoneAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Smartphone::with('marca');
        if ($request->filled('buscar')) {
            $query->where('modelo', 'like', '%' . $request->buscar . '%');
        }
        $smartphones = $query->latest()->paginate(15)->withQueryString();
        return view('admin.smartphones.index', compact('smartphones'));
    }

    public function create()
    {
        $marcas = Marca::orderBy('nombre')->get();
        return view('admin.smartphones.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'modelo'   => 'required|string|max:255',
            'precio'   => 'nullable|numeric',
            'estado'   => 'required|string',
        ]);

        $data         = $request->except(['_token', 'imagen_file']);
        $data['slug'] = Str::slug($request->modelo);

        if ($request->hasFile('imagen_file')) {
            $marca    = Marca::find($request->marca_id);
            $carpeta  = 'smartphones/' . Str::slug($marca->nombre . '-' . $request->modelo);
            $ruta     = $request->file('imagen_file')->store($carpeta, 'public');
            $data['imagen'] = $ruta;
        }

        // los checkboxes no llegan en la request si no están marcados, hay que forzar el cast
        $booleanos = [
            'pantalla_plegable', 'jack_audio', 'altavoces_estereo',
            'cam_principal_ois', 'ampliable_sd', 'bateria_extraible',
            'carga_inalambrica', 'carga_reversible', 'sensor_huella',
            'sensor_proximidad', 'sensor_luz', 'acelerometro', 'brujula',
            'giroscopio', 'barometro', 'nfc', 'dual_sim', 'usb_tipo_c',
            'usb_otg', 'gps', 'agps', 'glonass', 'galileo', 'beidou',
            'radio_fm', 'uwb', 'desbloqueo_facial',
        ];
        foreach ($booleanos as $campo) {
            $data[$campo] = $request->boolean($campo);
        }

        Smartphone::create($data);
        return redirect()->route('admin.smartphones.index')
            ->with('success', 'Smartphone creado correctamente.');
    }

    public function edit(Smartphone $smartphone)
    {
        $marcas = Marca::orderBy('nombre')->get();
        return view('admin.smartphones.edit', compact('smartphone', 'marcas'));
    }

    public function update(Request $request, Smartphone $smartphone)
    {
        $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'modelo'   => 'required|string|max:255',
            'precio'   => 'nullable|numeric',
            'estado'   => 'required|string',
        ]);

        $data         = $request->except(['_token', '_method', 'imagen_file']);
        $data['slug'] = Str::slug($request->modelo);

        if ($request->hasFile('imagen_file')) {
            $marca    = Marca::find($request->marca_id);
            $carpeta  = 'smartphones/' . Str::slug($marca->nombre . '-' . $request->modelo);
            $ruta     = $request->file('imagen_file')->store($carpeta, 'public');
            $data['imagen'] = $ruta;
        }

        // igual que en store: checkboxes desmarcados no vienen en la request
        $booleanos = [
            'pantalla_plegable', 'jack_audio', 'altavoces_estereo',
            'cam_principal_ois', 'ampliable_sd', 'bateria_extraible',
            'carga_inalambrica', 'carga_reversible', 'sensor_huella',
            'sensor_proximidad', 'sensor_luz', 'acelerometro', 'brujula',
            'giroscopio', 'barometro', 'nfc', 'dual_sim', 'usb_tipo_c',
            'usb_otg', 'gps', 'agps', 'glonass', 'galileo', 'beidou',
            'radio_fm', 'uwb', 'desbloqueo_facial',
        ];
        foreach ($booleanos as $campo) {
            $data[$campo] = $request->boolean($campo);
        }

        $smartphone->update($data);
        return redirect()->route('admin.smartphones.index')
            ->with('success', 'Smartphone actualizado.');
    }

    public function destroy(Smartphone $smartphone)
    {
        $smartphone->delete();
        return redirect()->route('admin.smartphones.index')
            ->with('success', 'Smartphone eliminado.');
    }
}
