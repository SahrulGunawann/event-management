<?php


namespace Google\Service\HomeGraphService;

class RequestSyncDevicesRequest extends \Google\Model
{
  
  public $agentUserId;
  
  public $async;

  
  public function setAgentUserId($agentUserId)
  {
    $this->agentUserId = $agentUserId;
  }
  
  public function getAgentUserId()
  {
    return $this->agentUserId;
  }
  
  public function setAsync($async)
  {
    $this->async = $async;
  }
  
  public function getAsync()
  {
    return $this->async;
  }
}


class_alias(RequestSyncDevicesRequest::class, 'Google_Service_HomeGraphService_RequestSyncDevicesRequest');
