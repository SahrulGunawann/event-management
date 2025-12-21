<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictionResultError extends \Google\Model
{
  
  public const STATUS_OK = 'OK';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const STATUS_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const STATUS_NOT_FOUND = 'NOT_FOUND';
  
  public const STATUS_ALREADY_EXISTS = 'ALREADY_EXISTS';
  
  public const STATUS_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const STATUS_UNAUTHENTICATED = 'UNAUTHENTICATED';
  
  public const STATUS_RESOURCE_EXHAUSTED = 'RESOURCE_EXHAUSTED';
  
  public const STATUS_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const STATUS_ABORTED = 'ABORTED';
  
  public const STATUS_OUT_OF_RANGE = 'OUT_OF_RANGE';
  
  public const STATUS_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const STATUS_INTERNAL = 'INTERNAL';
  
  public const STATUS_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATUS_DATA_LOSS = 'DATA_LOSS';
  
  public $message;
  
  public $status;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictionResultError::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictionResultError');
