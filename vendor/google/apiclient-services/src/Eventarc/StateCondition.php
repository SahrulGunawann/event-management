<?php


namespace Google\Service\Eventarc;

class StateCondition extends \Google\Model
{
  
  public const CODE_OK = 'OK';
  
  public const CODE_CANCELLED = 'CANCELLED';
  
  public const CODE_UNKNOWN = 'UNKNOWN';
  
  public const CODE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const CODE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const CODE_NOT_FOUND = 'NOT_FOUND';
  
  public const CODE_ALREADY_EXISTS = 'ALREADY_EXISTS';
  
  public const CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const CODE_UNAUTHENTICATED = 'UNAUTHENTICATED';
  
  public const CODE_RESOURCE_EXHAUSTED = 'RESOURCE_EXHAUSTED';
  
  public const CODE_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const CODE_ABORTED = 'ABORTED';
  
  public const CODE_OUT_OF_RANGE = 'OUT_OF_RANGE';
  
  public const CODE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const CODE_INTERNAL = 'INTERNAL';
  
  public const CODE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const CODE_DATA_LOSS = 'DATA_LOSS';
  
  public $code;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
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


class_alias(StateCondition::class, 'Google_Service_Eventarc_StateCondition');
