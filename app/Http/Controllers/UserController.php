<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $paginado = $request->input('paginado', 10);

        $usuarios = User::where('created_by', auth()->id())->with('rol')->simplePaginate($paginado);

        return view('Usuario.usuario', compact('usuarios', 'paginado'));
    }

    public function create()
    {
        $rolesPermitidos = [];

        if (auth()->user()->rol_id == 1) {
  
    $rolesPermitidos = Rol::where('id', 2)->get();
} elseif (auth()->user()->rol_id == 2) {
    
    $rolesPermitidos = Rol::whereIn('id', [3, 4])->get();
}

        return view('Usuario.registrar', ['roles' => $rolesPermitidos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp,avif|max:5120',
            'user' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|max:255',
            'rol_id' => 'required|exists:roles,id',
        ]);

        $usuario = new User();

        
        if ($imagen = $request->file('image')) {
            $ruta = 'image/';
            $archivo = date('YmdHis') . "." . $imagen->getClientOriginalExtension();
            $imagen->move(public_path($ruta), $archivo);
            $usuario->image = $ruta . $archivo;
        } else {
            $usuario->image = 'default/usuario.png';
        }

        $usuario->user = $request->input('user');
        $usuario->email = $request->input('email');
        $usuario->password = Hash::make($request->input('password'));
        $usuario->rol_id = $request->input('rol_id');
        $usuario->created_by = auth()->id(); 
        $usuario->save();

        return redirect('usuario')->with('si_registrar', 'Registro guardado!');
    }

    public function show($id)
    {
        $usuario = User::with('rol')->findOrFail($id);
        return view('Usuario.mostrar', ['usuario' => $usuario, 'roles' => Rol::all()]);
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('Usuario.editar', ['usuario' => $usuario, 'roles' => Rol::all()]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp,avif|max:5120',
            'user' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'rol_id' => 'required|exists:roles,id'
        ]);

        $usuario = User::findOrFail($id);

        if ($imagen = $request->file('image')) {
            $ruta = 'image/';
            $archivo = date('YmdHis') . "." . $imagen->getClientOriginalExtension();
            $imagen->move(public_path($ruta), $archivo);
            $usuario->image = $ruta . $archivo;
        }

        $usuario->user = $request->input('user');
        $usuario->email = $request->input('email');
        $usuario->rol_id = $request->input('rol_id');
        $usuario->save();

        return redirect('usuario')->with('si_editar', 'Registro modificado!');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect('usuario')->with('si_eliminar', 'Eliminado');
    }




public function loginApi(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'user' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('user', $request->user)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales incorrectas.'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso',
            'user' => [
                'id' => $user->id,
                'user' => $user->user,
                'email' => $user->email,
                'rol_id' => $user->rol_id,
                'image' => $user->image,
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error en el servidor.',
            'error' => $e->getMessage()
        ], 500);
    }
}






}
