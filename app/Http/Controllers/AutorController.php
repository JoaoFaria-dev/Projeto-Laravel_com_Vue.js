<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class AutorController extends Controller
{
    public function registro(Request $request){

    sleep(1);

        //Validação
        $fields = $request ->validate([
            'avatar' => ['file', 'nullable', 'max:300'],
            'nome' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'senha' => ['required', 'confirmed']
        ]);


            if($request->hasFile('avatar')){
            $fields['avatar']=  FacadesStorage::disk('public')->put('avatars', $request->avatar);
            }


        //Registro
            $user = User::create([
                'avatar' => $fields['avatar'] ?? null,
                'nome'     => $fields['nome'],
                'email'    => $fields['email'],
                'senha'    => bcrypt($fields['senha'])
            ]);

        //Login
        Auth::login($user);

        return redirect()->route('dashBoard')->with('message', 'Bem vindo ao dashboard usando Lavarvel Inertia Vue');
    }

    public function login(Request $request){
        sleep(1);

        $fields = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        // Usando attempt e mapeando a senha
        if (Auth::attempt(['email' => $fields['email'], 'password' => $fields['senha']], $request->lembrar)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashBoard');
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request){

        sleep(1);

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('Página inicial');
    }

    public function destroy( User $user){
        $user->delete();
        return redirect()->back()->with('sucesso', 'Usuário deletado');
    }

    public function edit(User $user){
        return Inertia::render('Edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user){
        $fields = $request->validate([
            'nome' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'senha' => ['nullable'] // Senha opcional na edição
        ]);


        $user->nome = $fields['nome'];
        $user->email = $fields['email'];
        if ($request->filled('senha')) {
            $user->senha = bcrypt($request['senha']);
        }
        $user->save();

        return redirect()->route('Página inicial')->with('message', 'Perfil atualizado com sucesso!');
    }

   public function index(Request $request){
     return inertia('Página inicial', [
        'users' => User::when($request->search, function($query) use ($request){
            $query
            ->where('nome', 'like', '%'.$request->search.'%')
            ->orWhere('email','like', '%'.$request->search.'%');
        })->paginate(5)
        ->withQueryString()
        ->through(fn ($user) => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'created_at' => $user->created_at,

                'can_edit'   => Auth::user() ? Auth::user()->can('update', $user) : false,
                'can_delete' => Auth::user() ? Auth::user()->can('delete', User::class) :null,
                ]),

        'searchTerm' => $request->search,

        'can' => [
            'can_delete' => Auth::user() ? Auth::user()->can('delete', User::class) : false,
            'can_edit'   => Auth::check(),
        ]

    ]);
   }
}
