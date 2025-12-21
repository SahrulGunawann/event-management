<?php


namespace Google\Service\FirebaseDataConnect;

class GraphqlErrorExtensions extends \Google\Collection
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
  
  public const WARNING_LEVEL_WARNING_LEVEL_UNKNOWN = 'WARNING_LEVEL_UNKNOWN';
  
  public const WARNING_LEVEL_LOG_ONLY = 'LOG_ONLY';
  
  public const WARNING_LEVEL_INTERACTIVE_ACK = 'INTERACTIVE_ACK';
  
  public const WARNING_LEVEL_REQUIRE_ACK = 'REQUIRE_ACK';
  
  public const WARNING_LEVEL_REQUIRE_FORCE = 'REQUIRE_FORCE';
  protected $collection_key = 'workarounds';
  
  public $code;
  
  public $debugDetails;
  
  public $file;
  
  public $warningLevel;
  protected $workaroundsType = Workaround::class;
  protected $workaroundsDataType = 'array';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDebugDetails($debugDetails)
  {
    $this->debugDetails = $debugDetails;
  }
  
  public function getDebugDetails()
  {
    return $this->debugDetails;
  }
  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setWarningLevel($warningLevel)
  {
    $this->warningLevel = $warningLevel;
  }
  
  public function getWarningLevel()
  {
    return $this->warningLevel;
  }
  
  public function setWorkarounds($workarounds)
  {
    $this->workarounds = $workarounds;
  }
  
  public function getWorkarounds()
  {
    return $this->workarounds;
  }
}


class_alias(GraphqlErrorExtensions::class, 'Google_Service_FirebaseDataConnect_GraphqlErrorExtensions');
