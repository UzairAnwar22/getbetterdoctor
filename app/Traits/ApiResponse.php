<?php

namespace App\Traits;

trait ApiResponse
{

    private static $status = [
        0 => 'UNKNOWN_ERROR',
        100 => 'CONTINUE',
        101 => 'SWITCHING_PROTOCOLS',
        102 => 'PROCESSING',
        103 => 'EARLY_HINTS',
        200 => 'SUCCESS',
        201 => 'CREATED',
        202 => 'ACCEPTED',
        203 => 'NON_AUTHORITATIVE_INFORMATION',
        204 => 'NO_CONTENT',
        205 => 'RESET_CONTENT',
        206 => 'PARTIAL_CONTENT',
        207 => 'MULTI_STATUS',
        208 => 'ALREADY_REPORTED',
        226 => 'IM_USED',
        300 => 'MULTIPLE_CHOICES',
        301 => 'MOVED_PERMANENTLY',
        302 => 'FOUND',
        303 => 'SEE_OTHER',
        304 => 'NOT_MODIFIED',
        305 => 'USE_PROXY',
        307 => 'TEMPORARY_REDIRECT',
        308 => 'PERMANENT_REDIRECT',
        400 => 'BAD_REQUEST',
        401 => 'UNAUTHORIZED',
        402 => 'PAYMENT_REQUIRED',
        403 => 'FORBIDDEN',
        404 => 'NOT_FOUND',
        405 => 'METHOD_NOT_ALLOWED',
        406 => 'NOT_ACCEPTABLE',
        407 => 'PROXY_AUTHENTICATION_REQUIRED',
        408 => 'REQUEST_TIMEOUT',
        409 => 'CONFLICT',
        410 => 'GONE',
        411 => 'LENGTH_REQUIRED',
        412 => 'PRECONDITION_FAILED',
        413 => 'PAYLOAD_TOO_LARGE',
        414 => 'URI_TOO_LONG',
        415 => 'UNSUPPORTED_MEDIA_TYPE',
        416 => 'REQUESTED_RANGE_NOT_SATISFIABLE',
        417 => 'EXPECTATION_FAILED',
        418 => 'I_AM_A_TEAPOT',
        421 => 'MISDIRECTED_REQUEST',
        422 => 'UNPROCESSABLE_ENTITY',
        423 => 'LOCKED',
        424 => 'FAILED_DEPENDENCY',
        425 => 'TOO_EARLY',
        426 => 'UPGRADE_REQUIRED',
        428 => 'PRECONDITION_REQUIRED',
        429 => 'TOO_MANY_REQUESTS',
        431 => 'REQUEST_HEADER_FIELDS_TOO_LARGE',
        451 => 'UNAVAILABLE_FOR_LEGAL_REASONS',
        500 => 'INTERNAL_SERVER_ERROR',
        501 => 'NOT_IMPLEMENTED',
        502 => 'BAD_GATEWAY',
        503 => 'SERVICE_UNAVAILABLE',
        504 => 'GATEWAY_TIMEOUT',
        505 => 'HTTP_VERSION_NOT_SUPPORTED',
        506 => 'VARIANT_ALSO_NEGOTIATES',
        507 => 'INSUFFICIENT_STORAGE',
        508 => 'LOOP_DETECTED',
        510 => 'NOT_EXTENDED',
        511 => 'NETWORK_AUTHENTICATION_REQUIRED',
    ];

    /**
     * Success response method.
     *
     * @param  string $data (default: null)
     * @param  string $message
     * @param  int $code
     * @return \Illuminate\Http\Response
     */
    public static function success($data = null, $message = null, $code = 200)
    {
        $status = $code;
        $statusMessage = 'StatusCodeSuccess';
        $version = '';
        $uri = request()->url();
        preg_match('/v\d+/', $uri, $matches);
        if (!empty($matches)) {
            $version = $matches[0];
        }
        $domain = parse_url($uri, PHP_URL_HOST);
        $protocol = parse_url($uri, PHP_URL_SCHEME); // Extract protocol (http or https)
        $route = request()->path();
        $otherVariables = request()->except(['_token', '_method']);

        $response = [
            'name' => $statusMessage,
            'status' => true,
            'statusCode' => $status,
            'message' => $message,
            'success' => [
                'code' => self::$status[$status],
                'message' => $message,
            ],
            // 'options' => [
            //     'uri' => request()->url(),
            //     'method' => request()->method(),
            //     'domain' => $protocol . '://' . $domain,
            //     'route' =>$route,
            //     'qs' => request()->query(),
            //     'headers' => array_keys(request()->header()),
            //     'reqBody' => request()->all(),
            //     'otherVariables' => $otherVariables,
            //     'json' => true,
            // ],
            // 'metadata' => [
            //     'timestamp' => now(),
            //     'version' => $version,
            //     'ip' => request()->ip(),
            //     'user_agent' => request()->userAgent(),
            // ],
            'results' => [
                'json' => self::camelCaseKeysRecursive(self::json_decode_recursive($data))
            ]
        ];

        return response()->json($response, $status);
    }

    /**
     * Error response method.
     * @param  string $data (default: null)
     * @param  string $message
     * @param  int $code
     * @return \Illuminate\Http\Response
     */
    public static function error($data = null, $message = null, $code = 400)
    {
        $status = $code;
        $statusMessage = 'StatusCodeError';

        $response = [
            'name' => $statusMessage,
            'status' => true,
            'statusCode' => $status,
            'message' => $message,
            'error' => [
                'code' => isset(self::$status[$status]) ? self::$status[$status] : self::$status[500],
                'message' => $message,
            ],
            // 'options' => [
            //     'method' => request()->method(),
            //     'uri' => request()->url(),
            //     'qs' => request()->query(),
            //     'headers' => array_keys(request()->header()),
            //     'reqBody' => request()->all(),
            //     'timestamp' => now(),
            //     'json' => true
            // ],
            'results' => [
                'json' => self::camelCaseKeysRecursive(self::json_decode_recursive($data))
            ]
        ];

        return response()->json($response, $status);
    }

    /**
     * Error response method.
     *
     * @param \Exception $e
     * @param string $message
     * @param int $code
     * @param array $data
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public static function exception(\Exception $e, $message = "", $code = 500, $data = [])
    {
        $message = $message ?: "An internal server error occurred! Please contact support.";

        $request = request();
        $route = $request->path();
        $method = $request->method();

        // Check if the exception is an HTTP exception with a response
        $statusCode = $code;
        $body = [];
        if (method_exists($e, 'getResponse') && optional($e)->getResponse() !== null) {
            $statusCode = optional($e)->getResponse()->getStatusCode();
            $body = json_decode(optional($e)->getResponse()->getBody(), true);
        }

        $status = $code;
        $statusMessage = 'StatusCodeException';

        $response = [
            'name' => $statusMessage,
            'status' => true,
            'statusCode' => $status,
            'message' => $message,
            'error' => [
                'code' => isset(self::$status[$status]) ? self::$status[$status] : self::$status[500],
                'message' => $message,
            ],
            // 'exception' => [
            //     'code' => isset(self::$status[$status]) ? self::$status[$status] : self::$status[500],
            //     'message' => $message,
            //     'details' => $e->getMessage(),
            //     'response' => $body,
            //     // 'suggestion' => self::getSuggestion($e),
            //     'trace' => $e->getTrace()
            // ],
            // 'options' => [
            //     'method' => request()->method(),
            //     'uri' => request()->url(),
            //     'qs' => request()->query(),
            //     'headers' => array_keys(request()->header()),
            //     'reqBody' => request()->all(),
            //     'timestamp' => now(),
            //     'json' => true
            // ],
            'results' => [
                'json' => self::camelCaseKeysRecursive(self::json_decode_recursive($data))
            ]
        ];

        return response()->json($response, $status);
    }

    /**
     * Count the number of items in the array or object or json string or string
     * @param  array $data
     * @return int
     */
    private static function count($data)
    {
        if (is_array($data)) {

            $data = array_filter($data);
            return count($data);
        } else if (is_object($data)) {

            $data = json_decode(json_encode($data), true);
            $data = array_filter($data);
            return count((array) $data);
        } else if (self::is_json($data)) {

            $data = json_decode($data, true);
            $data = array_filter($data);
            return count($data);
        } else {
            return 0;
        }
    }

    /**
     * Check if the string is a json string
     * @param  string $string
     * @return boolean
     */
    private static function is_json($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    /**
     * Check if the data is countable (array, object, or JSON string).
     *
     * @param mixed $data The data to check.
     * @return bool Returns true if the data is countable, otherwise false.
     */
    private static function isCountable($data)
    {
        return is_array($data) || is_object($data) || self::is_json($data);
    }

    /**
     * Recursively decode a JSON string or array.
     *
     * @param mixed $json The JSON string or array to decode.
     * @return mixed Returns the decoded data or the original JSON string if decoding fails.
     */
    private static function json_decode_recursive($json)
    {
        // If the input is already an array, convert it to a JSON string.
        if (is_array($json) || is_object($json)) {
            $json = json_encode($json);
        }

        // Attempt to decode the JSON string.
        $data = json_decode($json, true);

        // If decoding fails, return the original JSON string.
        if ($data === null) {
            return $json;
        }

        // If the decoded data is an array, recursively decode each element.
        if (is_array($data)) {
            foreach ($data as &$value) {
                $value = self::json_decode_recursive($value);
            }
        } elseif (is_object($data)) {
            // If the decoded data is an object, recursively encode each property.
            foreach ($data as $key => &$value) {
                $value = self::json_decode_recursive(json_encode($value));
            }
        }

        // Return the decoded data.
        return $data;
    }

    /**
     * Success Message
     *
     * @param $message
     *  @return \Illuminate\Http\Response
     */
    public function successMessage($message)
    {
        return self::success([], $message, 200);
    }

    /**
     * Error Message
     *
     * @param $message
     * @param $code default:400
     * @return \Illuminate\Http\Response
     */
    public function errorMessage($message, $code = 400)
    {
        return self::error([], $message, $code);

    }

    private static function getSuggestion(\Exception $e)
    {
        if ($e instanceof \Illuminate\Database\QueryException) {
            return 'Please check your database connection settings, ensure that your database server is running and accessible, and review your database queries for any errors.';
        } elseif ($e instanceof \Illuminate\Validation\ValidationException) {
            return 'Please check your request data for any validation errors and ensure that you are providing valid input according to the API documentation.';
        } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
            return 'The requested resource was not found on this server. Please verify the URL and try again.';
        } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
            return 'The request method used is not supported for this resource. Please verify the request method.';
        } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
            return 'An HTTP error occurred while processing the request. Please review the error message and try again.';
        } elseif ($e instanceof \Illuminate\Auth\AuthenticationException) {
            return 'User authentication failed. Please verify your credentials and try again.';
        } elseif ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return 'Access to the requested resource is not authorized. Please contact the administrator for assistance.';
        } else {
            return 'An unexpected error occurred. Please try again later or contact support for assistance.';
        }
    }


    private static function camelCaseKeysRecursive($array, $ucfirst = false) {
        if (!is_array($array)) {
            return $array;
        }

        $camelCaseArray = [];
        foreach ($array as $key => $value) {
            // Check if the key is already in camel case format
            if (!preg_match('/^(?:[a-z][a-zA-Z0-9]*)$/', $key)) {
                $camelCaseKey = lcfirst(str_replace(' ', '', ucwords(strtolower(str_replace(['_', '-'], ' ', $key)))));
                if ($ucfirst) {
                    $camelCaseKey = ucfirst($camelCaseKey);
                }
            } else {
                $camelCaseKey = $key; // Keep the original key if it's already in camel case
            }

            if (is_array($value)) {
                $camelCaseArray[$camelCaseKey] = self::camelCaseKeysRecursive($value, $ucfirst);
            } else {
                $camelCaseArray[$camelCaseKey] = $value;
            }
        }
        return $camelCaseArray;
    }

}
