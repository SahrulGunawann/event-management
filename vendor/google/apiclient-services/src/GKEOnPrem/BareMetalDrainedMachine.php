<?php


namespace Google\Service\GKEOnPrem;

class BareMetalDrainedMachine extends \Google\Model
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


class_alias(BareMetalDrainedMachine::class, 'Google_Service_GKEOnPrem_BareMetalDrainedMachine');
