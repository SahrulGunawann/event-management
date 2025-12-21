<?php


namespace Google\Service\YouTubeAnalytics;

class Errors extends \Google\Collection
{
  public const CODE_BAD_REQUEST = 'BAD_REQUEST';
  public const CODE_FORBIDDEN = 'FORBIDDEN';
  public const CODE_NOT_FOUND = 'NOT_FOUND';
  public const CODE_CONFLICT = 'CONFLICT';
  public const CODE_GONE = 'GONE';
  public const CODE_PRECONDITION_FAILED = 'PRECONDITION_FAILED';
  public const CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  public const CODE_SERVICE_UNAVAILABLE = 'SERVICE_UNAVAILABLE';
  protected $collection_key = 'error';
  
  public $code;
  protected $errorType = ErrorProto::class;
  protected $errorDataType = 'array';
  
  public $requestId;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(Errors::class, 'Google_Service_YouTubeAnalytics_Errors');
