<?php

namespace App\Exceptions;

use Exception;

class MethodNotAllowedException extends Exception
{
    /** @var int */
    protected $code = 405;

    /** @var string */
    protected $message = 'Method Not Allowed';
}