<?php

namespace App\Http\Controllers;
// Agregar el modelo Evento
use App\Models\Evento;
// Agregar la clase Request para manejar las peticiones
use Illuminate\Http\Request;
// Agregar la clase Validator para validar los datos de la petición
use Illuminate\Support\Facades\Validator;

class EventoController extends Controller
{
/* Mostrar una lista del recurso.
*/
public function index()
{
// Recuperar todos los recursos
$eventos = Evento::all();

// Retornar los recursos recuperados
$respuesta = [
'eventos' => $eventos,
'status' => 200,
];
return response()->json($respuesta);
}

/**
* Almacenar un recurso recién creado en el almacenamiento.
*/
public function store(Request $request)
{
// Validar que la petición contenga todos los datos necesarios
$validator = Validator::make($request->all(), [
'titulo' => 'required',
'descripcion' => 'required',
'fecha_inicio' => 'required|date',
'fecha_fin' => 'required|date',
'ubicacion' => 'required',
]);

// Si la petición no contiene todos los datos necesarios,
retornar un mensaje de error
if ($validator->fails()) {
$respuesta = [
'message' => 'Datos faltantes',
'status' => 400, // Petición inválida

];


