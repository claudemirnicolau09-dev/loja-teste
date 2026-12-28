<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class OlaController extends Controller
{
public function ola($nome)
{
return view('ola', ['nome' => $nome]);
}
}
