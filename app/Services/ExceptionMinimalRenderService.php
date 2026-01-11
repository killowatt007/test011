<?php

namespace App\Services;

use App\Exceptions\BaseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExceptionMinimalRenderService
{
    public function run(\Throwable $e, Request $request): Response | JsonResponse
    {
        $status = 500;

        if ($e instanceof BaseException) {
            $code = $e->getCode();
            $msg = $e->getEnum()->labelRu();
        } else {
            $code = 500;
            $msg = 'Ошибка обработки запроса';
        }

        $data = [
            'msg' => $msg,
            'code' => $code
        ];

        if ($request->ajax() || $request->wantsJson()) {
            $result = response()->json($data, $status);
        } else {
            $result = response()->view('error', $data, $status);
        }

        return $result;
    }
}
