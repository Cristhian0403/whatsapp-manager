<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;


class whatsappController extends Controller
{
    public function sendMessage(Request $request){

        $validation = Validator::make($request->all(), [
            'token' => [
                'required',
                'string'
            ],
            'number' => [
                'required',
                'regex:/^\d{10,15}$/', // solo dígitos, entre 10 y 15 (indicativo + número)
            ],
            'text' => [
                'required',
                'string',
                'max:4096', // WhatsApp normalmente acepta hasta 4096 caracteres en un mensaje
            ],
        ]);

        if($validation->fails()){
            return $this->apiResponse(400,'Error en la validacion de los datos',$validation->errors());
        }
 
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'Authorization' => 'Bearer '.$request->token,
        ])
        ->post('https://gate.whapi.cloud/messages/text', [
            'to' => $request->number,
            'body' => $request->text,
        ]);

        if($response->status() == '200'){
            return $this->apiResponse($response->status(),'Mensaje Enviado con Exito');
        }else{
            $data = json_decode($response->body());
            return $this->apiResponse($response->status(),'Error al enviar el mensaje',$data->error);
        }
    }
}
