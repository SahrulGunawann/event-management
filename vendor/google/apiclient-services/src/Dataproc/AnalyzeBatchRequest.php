<?php


namespace Google\Service\Dataproc;

class AnalyzeBatchRequest extends \Google\Model
{
  
  public $requestId;
  
  public $requestorId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRequestorId($requestorId)
  {
    $this->requestorId = $requestorId;
  }
  
  public function getRequestorId()
  {
    return $this->requestorId;
  }
}


class_alias(AnalyzeBatchRequest::class, 'Google_Service_Dataproc_AnalyzeBatchRequest');
