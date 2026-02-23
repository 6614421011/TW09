<?php

namespace App\Http\Controllers;
use App\Models\mobilephone;
use App\Models\brand;
use Illuminate\Http\Request;

use function Symfony\Component\String\b;

class mobilephoneController extends Controller
{ public function index() {
        $mobilephones = mobilephone::all();
        return view('mobilephone.index', compact('mobilephones'));
    }

    public function create() {
        $brands = brand::all();
        return view('mobilephone.create', compact('brands'));
    }

    public function store(Request $request) {
        $request->validate([
            'mbp_model'   => 'required|string|max:200',
            'mbp_cpu'     => 'required|string|max:200',    
            'mbp_ram'     => 'required|integer|max:2100',
            'mbp_os'      => 'required|string|max:200',
            'mbp_brd_id'  => 'required|exists:brand,id',
        ]);

        mobilephone::create($request->only([
            'mbp_model','mbp_cpu','mbp_ram','mbp_os','mbp_brd_id'
        ]));

        return redirect()->route('mobilephone.index')->with('Done','The MobilePhone has been added');
    }

    public function edit(mobilephone $mobilephone) {
        $brands = brand::all();
        return view('mobilephone.edit', compact('mobilephone', 'brands'));
    }

    public function update(Request $request, mobilephone $mobilephone) {
        $request->validate([
            'mbp_model'   => 'required|string|max:200',
            'mbp_cpu'     => 'required|string|max:200',    
            'mbp_ram'     => 'required|integer|max:2100',
            'mbp_os'      => 'required|string|max:200',
            'mbp_brd_id'  => 'required|exists:brand,id',
        ]);

        $mobilephone->update($request->only([
            'mbp_model','mbp_cpu','mbp_ram','mbp_os','mbp_brd_id'
        ]));

        return redirect()->route('mobilephone.index')->with('Done','Mobilephone has been updated');
    }

    public function destroy(mobilephone $mobilephone) {
        $mobilephone->delete();
        return redirect()->route('mobilephone.index')->with('Done','Mobilephone has been deleted');
    }

    public function show(mobilephone $mobilephone) {
        return view('mobilephone.show', compact('mobilephone'));
    }
    //
}
