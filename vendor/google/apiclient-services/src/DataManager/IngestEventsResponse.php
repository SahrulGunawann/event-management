<?php


namespace Google\Service\DataManager;

class IngestEventsResponse extends \Google\Model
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


class_alias(IngestEventsResponse::class, 'Google_Service_DataManager_IngestEventsResponse');
