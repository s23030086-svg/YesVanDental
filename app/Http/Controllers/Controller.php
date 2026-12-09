<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "YesVanDental API",
    description: "Documentación de la API REST de la Clínica de Especialidades Odontológicas YesVanDental."
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "token",
    in: "header",
    name: "Authorization"
)]
#[OA\Server(
    url: "https://yesvandental69.alwaysdata.net",
    description: "Servidor local de desarrollo"
)]

abstract class Controller
{
    //
}
