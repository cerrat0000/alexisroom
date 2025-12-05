<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApartmentRequest;
use App\Models\{Apartment, Owner};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApartmentController extends Controller
{
    public function index(Request $r) {
        $q = Apartment::with('owner');
        if ($r->filled('status'))   $q->where('status',$r->status);
        if ($r->filled('owner_id')) $q->where('owner_id',$r->owner_id);
        if ($r->filled('q')) {
            $s = $r->q;
            $q->where(fn($x)=>$x->where('title','like',"%$s%")->orWhere('address','like',"%$s%"));
        }
        $apartments = $q->orderBy('id','desc')->get();
        $owners = Owner::orderBy('name')->get();
        return view('admin.apartments.index', compact('apartments','owners'));
    }

    public function create() {
        return view('admin.apartments.form', [
            'apartment' => new Apartment(),
            'owners'    => Owner::orderBy('name')->get(),
        ]);
    }

    public function store(ApartmentRequest $req) {
        $data = $req->safe()->except('photos');
        $paths = [];
        if ($req->hasFile('photos')) {
            foreach ($req->file('photos') as $f) $paths[] = $f->store('apartments','public');
        }
        $data['photos'] = $paths;
        Apartment::create($data);
        return redirect()->route('admin.apartments.index')->with('ok','Departamento creado');
    }

    public function edit(Apartment $apartment) {
        return view('admin.apartments.form', [
            'apartment' => $apartment->loadMissing('owner'),
            'owners'    => Owner::orderBy('name')->get(),
        ]);
    }

    public function update(ApartmentRequest $req, Apartment $apartment) {
        $data = $req->safe()->except('photos');
        $current = $apartment->photos ?? [];
        if ($req->hasFile('photos')) {
            foreach ($req->file('photos') as $f) $current[] = $f->store('apartments','public');
        }
        $data['photos'] = $current;
        $apartment->update($data);
        return redirect()->route('admin.apartments.index')->with('ok','Departamento actualizado');
    }

    public function destroy(Apartment $apartment) {
        // Si quieres borrar archivos: foreach (($apartment->photos ?? []) as $p) Storage::disk('public')->delete($p);
        $apartment->delete();
        return back()->with('ok','Departamento eliminado');
    }
}
