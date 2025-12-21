<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminDrainedMachine extends \Google\Model
{
  
  public $nodeIp;

  
  public function setNodeIp($nodeIp)
  {
    $this->nodeIp = $nodeIp;
  }
  
  public function getNodeIp()
  {
    return $this->nodeIp;
  }
}


class_alias(BareMetalAdminDrainedMachine::class, 'Google_Service_GKEOnPrem_BareMetalAdminDrainedMachine');
