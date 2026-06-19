<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appartement;
use App\Models\AppartementImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppartementController extends Controller
{
    public function index()
    {
        $appartements = Appartement::with('images')->latest()->paginate(10);
        return view('admin.appartements.index', compact('appartements'));
    }

    public function create()
    {
        return view('admin.appartements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'ville'       => 'required|string|max:100',
            'capacite'    => 'required|integer|min:1',
            'description' => 'nullable|string',
            'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'statut'      => 'required|in:disponible,indisponible',
            'numero'      => 'required|integer|min:1',
        ]);

        $data = $request->only([
            'nom', 'ville', 'capacite', 'description', 'statut', 'numero','latitude', 'longitude'
        ]);

        $data['equipements'] = $request->input('equipements', []);

        $appartement = Appartement::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('appartements', 'public');
                $appartement->images()->create(['image' => $path]);
            }
        }

        return redirect()->route('admin.appartements.index')
            ->with('success', 'Appartement ajouté avec succès !');
    }

    public function edit(Appartement $appartement)
    {
        return view('admin.appartements.edit', compact('appartement'));
    }

    public function update(Request $request, Appartement $appartement)
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'ville'       => 'required|string|max:100',
            'capacite'    => 'required|integer|min:1',
            'description' => 'nullable|string',
            'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'statut'      => 'required|in:disponible,indisponible',
            'numero'      => 'required|integer|min:1',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',

        ]);

        $data = $request->only([
            'nom', 'ville', 'capacite', 'description', 'statut', 'numero','latitude', 'longitude'
        ]);

        $data['equipements'] = $request->input('equipements', []);

        $appartement->update($data);

        // ✅ Supprimer les images marquées
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                if (!empty($imageId)) {
                    $img = AppartementImage::find($imageId);
                    if ($img) {
                        Storage::disk('public')->delete($img->image);
                        $img->delete();
                    }
                }
            }
        }

        // ✅ Ajoute nouvelles images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('appartements', 'public');
                $appartement->images()->create(['image' => $path]);
            }
        }

        return redirect()->route('admin.appartements.index')
            ->with('success', 'Appartement modifié avec succès !');
    }

    public function destroy(Appartement $appartement)
    {
        foreach ($appartement->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        if ($appartement->image) {
            Storage::disk('public')->delete($appartement->image);
        }

        $appartement->delete();

        return redirect()->route('admin.appartements.index')
            ->with('success', 'Appartement supprimé avec succès !');
    }
}