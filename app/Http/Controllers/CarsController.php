<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarsRequest;
use Illuminate\Http\Request;
use App\Models\Cars;


class CarsController extends Controller
{
    public function index(){//Buscar todos os carros do banco
        return Cars::all();
    }

    public function show($id){
        return Cars::findOrFail($id);
    }

    public function store(StoreCarsRequest $request){
        $data = $request->validated();
        //dd($data);

        $car = new Cars();
        $car->id = $data['id'];
        $car->placa = $data['placa'];
        $car->modelo = $data['modelo'];
        $car->quilometragem = $data['quilometragem'];
        $car->descricao = $data['descricao'];
        $car->save();
        if($car->save()){
            return back()->with('success','Carro cadastrado com sucesso!!!');
        }
        return back()->with('error','Lamento, não foi possivel cadastrar carro!!!');
    }

    public function update(Request $request){
        dd($request->all());
    }

    public function destroy($id){
        return Cars::findOrFail($id)->delete();
    }

    public function create(){
        return view('register');
    }

    public function edit(){
        return view('edit');
    }
}
