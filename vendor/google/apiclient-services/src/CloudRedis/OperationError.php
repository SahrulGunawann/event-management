<?php


namespace Google\Service\CloudRedis;

class OperationError extends \Google\Model
{
  
  public const ERROR_TYPE_OPERATION_ERROR_TYPE_UNSPECIFIED = 'OPERATION_ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_KMS_KEY_ERROR = 'KMS_KEY_ERROR';
  
  public const ERROR_TYPE_DATABASE_ERROR = 'DATABASE_ERROR';
  
  public const ERROR_TYPE_STOCKOUT_ERROR = 'STOCKOUT_ERROR';
  
  public const ERROR_TYPE_CANCELLATION_ERROR = 'CANCELLATION_ERROR';
  
  public const ERROR_TYPE_SQLSERVER_ERROR = 'SQLSERVER_ERROR';
  
  public const ERROR_TYPE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public $code;
  
  public $errorType;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(OperationError::class, 'Google_Service_CloudRedis_OperationError');
