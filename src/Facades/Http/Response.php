<?php

namespace App\Facades\Http;

class Response
{
    const int HTTP_OK = 200;
    const int HTTP_NO_CONTENT = 204;
    const int HTTP_METHOD_NOT_ALLOWED = 405;
    const int HTTP_INTERNAL_SERVER_ERROR = 500;
    const string CONTENT_TYPE_JSON = 'Content-type: application/json;';

    /** @var array */
    protected $data;

    /** @var int  */
    protected $statusCode;

    /** @var array  */
    protected $headers;

    /**
     * @param array $data
     * @param int $statusCode
     * @param array $headers
     */
    public function __construct(array $data, int $statusCode = 200, array $headers = [])
    {
        $this->data = $data;
        $this->statusCode = $this->validateStatusCode($statusCode);
        $this->headers = $headers;
    }

    /**
     * @param int $code
     *
     * @return int
     */
    protected function validateStatusCode(int $code): int
    {
        if ($code < 100 || $code > 599) {
            throw new \InvalidArgumentException('Invalid status code');
        }

        return $code;
    }

    /**
     * @return string
     */
    public function toJson(): string
    {
        http_response_code($this->statusCode);

        foreach ($this->headers as $header) {
            header($header);
        }

        echo ($response = json_encode($this->data));
        return $response;
    }
}