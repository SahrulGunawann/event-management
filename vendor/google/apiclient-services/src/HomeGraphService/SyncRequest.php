<?php


namespace Google\Service\HomeGraphService;

class SyncRequest extends \Google\Model
{
  
  public $agentUserId;
  
  public $requestId;

  
  public function setAgentUserId($agentUserId)
  {
    $this->agentUserId = $agentUserId;
  }
  
  public function getAgentUserId()
  {
    return $this->agentUserId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(SyncRequest::class, 'Google_Service_HomeGraphService_SyncRequest');
