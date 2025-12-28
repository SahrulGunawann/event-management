<?php


namespace Google\Service\Container;

class StatusCondition extends \Google\Model
{
  
  public const CANONICAL_CODE_OK = 'OK';
  
  public const CANONICAL_CODE_CANCELLED = 'CANCELLED';
  
  public const CANONICAL_CODE_UNKNOWN = 'UNKNOWN';
  
  public const CANONICAL_CODE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const CANONICAL_CODE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const CANONICAL_CODE_NOT_FOUND = 'NOT_FOUND';
  
  public const CANONICAL_CODE_ALREADY_EXISTS = 'ALREADY_EXISTS';
  
  public const CANONICAL_CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const CANONICAL_CODE_UNAUTHENTICATED = 'UNAUTHENTICATED';
  
  public const CANONICAL_CODE_RESOURCE_EXHAUSTED = 'RESOURCE_EXHAUSTED';
  
  public const CANONICAL_CODE_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const CANONICAL_CODE_ABORTED = 'ABORTED';
  
  public const CANONICAL_CODE_OUT_OF_RANGE = 'OUT_OF_RANGE';
  
  public const CANONICAL_CODE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const CANONICAL_CODE_INTERNAL = 'INTERNAL';
  
  public const CANONICAL_CODE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const CANONICAL_CODE_DATA_LOSS = 'DATA_LOSS';
  
  public const CODE_UNKNOWN = 'UNKNOWN';
  
  public const CODE_GCE_STOCKOUT = 'GCE_STOCKOUT';
  
  public const CODE_GKE_SERVICE_ACCOUNT_DELETED = 'GKE_SERVICE_ACCOUNT_DELETED';
  
  public const CODE_GCE_QUOTA_EXCEEDED = 'GCE_QUOTA_EXCEEDED';
  
  public const CODE_SET_BY_OPERATOR = 'SET_BY_OPERATOR';
  
  public const CODE_CLOUD_KMS_KEY_ERROR = 'CLOUD_KMS_KEY_ERROR';
  
  public const CODE_CA_EXPIRING = 'CA_EXPIRING';
  
  public const CODE_NODE_SERVICE_ACCOUNT_MISSING_PERMISSIONS = 'NODE_SERVICE_ACCOUNT_MISSING_PERMISSIONS';
  
  public const CODE_CLOUD_KMS_KEY_DESTROYED = 'CLOUD_KMS_KEY_DESTROYED';
  
  public $canonicalCode;
  
  public $code;
  
  public $message;

  
  public function setCanonicalCode($canonicalCode)
  {
    $this->canonicalCode = $canonicalCode;
  }
  
  public function getCanonicalCode()
  {
    return $this->canonicalCode;
  }
  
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


class_alias(StatusCondition::class, 'Google_Service_Container_StatusCondition');
