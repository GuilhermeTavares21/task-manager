<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class TaskNotFoundException extends Exception
{
    protected $message = 'Tarefa não encontrada';
    protected $code = Response::HTTP_NOT_FOUND;

    public function render($request)
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], $this->getCode());
    }
}
