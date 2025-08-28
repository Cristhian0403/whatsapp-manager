<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function apiResponse($status, $message, $errors = null) {
        $payload = array_filter([
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
        ], fn($v) => !is_null($v));

        return response()->json($payload);
    }
}
