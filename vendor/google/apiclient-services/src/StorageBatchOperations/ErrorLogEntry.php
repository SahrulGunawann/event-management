<?php


namespace Google\Service\StorageBatchOperations;

class ErrorLogEntry extends \Google\Collection
{
  protected $collection_key = 'errorDetails';
  
  public $errorDetails;
  
  public $objectUri;

  
  public function setErrorDetails($errorDetails)
  {
    $this->errorDetails = $errorDetails;
  }
  
  public function getErrorDetails()
  {
    return $this->errorDetails;
  }
  
  public function setObjectUri($objectUri)
  {
    $this->objectUri = $objectUri;
  }
  
  public function getObjectUri()
  {
    return $this->objectUri;
  }
}


class_alias(ErrorLogEntry::class, 'Google_Service_StorageBatchOperations_ErrorLogEntry');
