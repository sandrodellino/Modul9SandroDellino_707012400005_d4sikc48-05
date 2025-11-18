<?php

namespace App\Http\Controllers;

use App\Models\Sensor; // Ganti dari App\Models\Post menjadi App\Models\Sensor
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Get all locations
     */
    public function index()
    {
        // Ganti Post::all() menjadi Sensor::all()
        return Sensor::all(); 
    }

    /**
     * Create a new location
     */
    public function store(Request $request)
    {
        // Validasi input (sudah sesuai dengan kolom 'sensors' table)
        $validatedData = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat'      => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
        ]);

        // Simpan data ke database. Ganti Post::create() menjadi Sensor::create()
        return Sensor::create($validatedData);
    }

    /**
     * Get single location by ID
     */
    public function show($id)
    {
        // Ganti Post::findOrFail() menjadi Sensor::findOrFail()
        return Sensor::findOrFail($id); 
    }

    /**
     * Update location by ID
     */
    public function update(Request $request, $id)
    {
        // Ganti Post::findOrFail() menjadi Sensor::findOrFail()
        $sensor = Sensor::findOrFail($id); // Ubah nama variabel dari $post menjadi $sensor

        // Validasi input (sudah sesuai)
        $validatedData = $request->validate([
            'nama_lokasi' => 'sometimes|string|max:255',
            'alamat'      => 'sometimes|string',
            'latitude'    => 'sometimes|numeric',
            'longitude'   => 'sometimes|numeric',
        ]);

        // Update data
        $sensor->update($validatedData);

        return $sensor; // Return $sensor
    }

    /**
     * Delete location by ID
     */
    public function destroy($id)
    {
        // Ganti Post::destroy($id) menjadi Sensor::destroy($id)
        return Sensor::destroy($id);
    }
}