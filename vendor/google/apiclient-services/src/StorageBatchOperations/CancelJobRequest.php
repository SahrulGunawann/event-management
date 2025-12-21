<?php


namespace Google\Service\StorageBatchOperations;

class CancelJobRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(CancelJobRequest::class, 'Google_Service_StorageBatchOperations_CancelJobRequest');
