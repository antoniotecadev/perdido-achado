<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(UserRequest $request)
    {
        DB::beginTransaction();
        try{
            $user = User::create($request->validated());
            auth()->login($user);

            $client = new Client();
            $client->id_usuario = $user->id;
            $client->save();
            DB::commit();
            return redirect('/')->with('success', $user->nome . ' registado com sucesso.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect('/register')->with('error', $request->nome . ' não registado. ' . $e->getMessage());
        }
    }

    public function profile()
    {
        // $user = DB::table('usuario as us')
        // ->leftJoin('cliente as ct', 'us.id', '=', 'ct.id_usuario')
        // ->where('us.id', Auth::id())
        // ->select('us.nome')
        // ->get();
        return view('user', ['user' => User::find(Auth::id()), 'provincias' => DB::table('provincias')->get()]);
    }

    public function alterUser1(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:50|min:10', 
            'telefone' => ['required', 'min:9', 'regex:/(9)[0-9]{8}/', 'max:9'],
            'email' => 'required|email',
        ]);
        $user = User::find(Auth::id());
        $user->fill($request->all());
        $user->save();
        return redirect('/user')->with('success', 'Dados alterados (Nome, Telefone, Email)');
    }
    public function alterUser2(Request $request)
    {
        $request->validate([
            'facebook' => 'required', 
            'provincia' => 'required',
        ]);
        $user = User::find(Auth::id());
        $user->fill($request->all());
        $user->save();
        return redirect('/user')->with('success', 'Dados alterados (Facebook, Provincia)');
    }

    public function alterUser3(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8', 
            'password_confirmation' => 'required|same:password',
        ]);
        $user = User::find(Auth::id());
        $user->fill($request->all());
        $user->save();
        return redirect('/user')->with('success', 'Dados alterados (Palavra passe)');
    }
}
