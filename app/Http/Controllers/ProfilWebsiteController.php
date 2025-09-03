<?php
namespace App\Http\Controllers;

use App\Models\ProfilWebsite;
use Illuminate\Http\Request;

class ProfilWebsiteController extends Controller
{
    public function index()
    {
        $profil = ProfilWebsite::first();
        return view('pengaturan.profil', compact('profil'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'deskripsi' => 'required',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $profil = ProfilWebsite::first();

        if (!$profil) {
            $profil = new ProfilWebsite();
        }

        $profil->fill($request->except('logo'));

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logo', 'public');
            $profil->logo = $logoPath;
        }

        $profil->save();

        return redirect()->back()->with('success', 'Profil website berhasil diperbarui.');
    }
}
