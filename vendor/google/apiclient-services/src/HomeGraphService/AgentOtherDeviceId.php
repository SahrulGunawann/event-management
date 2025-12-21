<?php


namespace Google\Service\HomeGraphService;

class AgentOtherDeviceId extends \Google\Model
{
  
  public $agentId;
  
  public $deviceId;

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
}


class_alias(AgentOtherDeviceId::class, 'Google_Service_HomeGraphService_AgentOtherDeviceId');
