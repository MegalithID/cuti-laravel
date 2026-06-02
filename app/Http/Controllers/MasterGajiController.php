<?php

namespace App\Http\Controllers;

use App\Models\MasterGaji;
use App\Models\User;
use Illuminate\Http\Request;

class MasterGajiController extends Controller
{
    public function edit($user_id){

    $user = User::findOrFail($user_id);

    $masterGaji = MasterGaji::firstOrCreate(
        ['user_id' => $user_id],
        [
            'gaji_pokok' => 0, 'tj_jabatan' => 0, 'tj_fungsional' => 0, 't_makan' => 0,
            'p_kes' => 0, 'p_tk' => 0, 'pph21' => 0, 'zakat' => 0
        ]
    );
    return view('gaji.index', compact('user', 'masterGaji'));

}

public function update(Request $request, $user_id)
{
    $request->validate([
            'gaji_pokok' => 'required|numeric|min:0',
            'tj_jabatan' => 'required|numeric|min:0',
            'tj_fungsional' => 'required|numeric|min:0',
            'p_kes' => 'required|numeric|min:0',
            'p_tk' => 'required|numeric|min:0',
            'pph21' => 'required|numeric|min:0',
            'zakat' => 'required|numeric|min:0',
    ]);

    $masterGaji = MasterGaji::where('user_id', $user_id)->first();
    $masterGaji->update($request->only([
        'gaji_pokok', 'tj_jabatan', 'tj_fungsional', 't_makan', 'p_kes', 'p_tk', 'pph21', 'zakat'
    ]));

    return redirect()->route('gaji.index')->with('success', "Master Gaji milik {$masterGaji->user->name} berhasil diperbarui.");
    
}
}