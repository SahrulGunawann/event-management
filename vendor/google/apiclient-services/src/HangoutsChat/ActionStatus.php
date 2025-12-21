<?php


namespace Google\Service\HangoutsChat;

class ActionStatus extends \Google\Model
{
  
  public const STATUS_CODE_OK = 'OK';
  
  public const STATUS_CODE_CANCELLED = 'CANCELLED';
  
  public const STATUS_CODE_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_CODE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const STATUS_CODE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const STATUS_CODE_NOT_FOUND = 'NOT_FOUND';
  
  public const STATUS_CODE_ALREADY_EXISTS = 'ALREADY_EXISTS';
  
  public const STATUS_CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const STATUS_CODE_UNAUTHENTICATED = 'UNAUTHENTICATED';
  
  public const STATUS_CODE_RESOURCE_EXHAUSTED = 'RESOURCE_EXHAUSTED';
  
  public const STATUS_CODE_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const STATUS_CODE_ABORTED = 'ABORTED';
  
  public const STATUS_CODE_OUT_OF_RANGE = 'OUT_OF_RANGE';
  
  public const STATUS_CODE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const STATUS_CODE_INTERNAL = 'INTERNAL';
  
  public const STATUS_CODE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATUS_CODE_DATA_LOSS = 'DATA_LOSS';
  
  public $statusCode;
  
  public $userFacingMessage;

  
  public function setStatusCode($statusCode)
  {
    $this->statusCode = $statusCode;
  }
  
  public function getStatusCode()
  {
    return $this->statusCode;
  }
  
  public function setUserFacingMessage($userFacingMessage)
  {
    $this->userFacingMessage = $userFacingMessage;
  }
  
  public function getUserFacingMessage()
  {
    return $this->userFacingMessage;
  }
}


class_alias(ActionStatus::class, 'Google_Service_HangoutsChat_ActionStatus');
