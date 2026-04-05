<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller as BaseRoutingController;

class BaseController extends BaseRoutingController
{
    /**
     * Send success response
     */
    public function sendResponse($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Send error response
     */
    public function sendError($message = 'Error', $errors = [], $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}
