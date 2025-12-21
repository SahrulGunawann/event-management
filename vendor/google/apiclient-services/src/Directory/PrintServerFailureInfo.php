<?php


namespace Google\Service\Directory;

class PrintServerFailureInfo extends \Google\Model
{
  
  public const ERROR_CODE_OK = 'OK';
  
  public const ERROR_CODE_CANCELLED = 'CANCELLED';
  
  public const ERROR_CODE_UNKNOWN = 'UNKNOWN';
  
  public const ERROR_CODE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const ERROR_CODE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const ERROR_CODE_NOT_FOUND = 'NOT_FOUND';
  
  public const ERROR_CODE_ALREADY_EXISTS = 'ALREADY_EXISTS';
  
  public const ERROR_CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const ERROR_CODE_UNAUTHENTICATED = 'UNAUTHENTICATED';
  
  public const ERROR_CODE_RESOURCE_EXHAUSTED = 'RESOURCE_EXHAUSTED';
  
  public const ERROR_CODE_FAILED_PRECONDITION = 'FAILED_PRECONDITION';
  
  public const ERROR_CODE_ABORTED = 'ABORTED';
  
  public const ERROR_CODE_OUT_OF_RANGE = 'OUT_OF_RANGE';
  
  public const ERROR_CODE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const ERROR_CODE_INTERNAL = 'INTERNAL';
  
  public const ERROR_CODE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const ERROR_CODE_DATA_LOSS = 'DATA_LOSS';
  
  public $errorCode;
  
  public $errorMessage;
  protected $printServerType = PrintServer::class;
  protected $printServerDataType = '';
  
  public $printServerId;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setPrintServer(PrintServer $printServer)
  {
    $this->printServer = $printServer;
  }
  
  public function getPrintServer()
  {
    return $this->printServer;
  }
  
  public function setPrintServerId($printServerId)
  {
    $this->printServerId = $printServerId;
  }
  
  public function getPrintServerId()
  {
    return $this->printServerId;
  }
}


class_alias(PrintServerFailureInfo::class, 'Google_Service_Directory_PrintServerFailureInfo');
