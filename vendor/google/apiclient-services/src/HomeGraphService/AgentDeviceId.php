<?php


namespace Google\Service\HomeGraphService;

class AgentDeviceId extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AgentDeviceId::class, 'Google_Service_HomeGraphService_AgentDeviceId');
