<?php

namespace App\Http\Controllers\Legislla;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OficioController extends Controller
{
    public function index()
    {
        return view('legislla.oficios.index');
    }

    public function create() {}
    public function store(Request $request) {}
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
