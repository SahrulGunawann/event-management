<?php


namespace Google\Service\GKEOnPrem;

class BareMetalDrainingMachine extends \Google\Model
{
  
  public $nodeIp;
  
  public $podCount;

  
  public function setNodeIp($nodeIp)
  {
    $this->nodeIp = $nodeIp;
  }
  
  public function getNodeIp()
  {
    return $this->nodeIp;
  }
  
  public function setPodCount($podCount)
  {
    $this->podCount = $podCount;
  }
  
  public function getPodCount()
  {
    return $this->podCount;
  }
}


class_alias(BareMetalDrainingMachine::class, 'Google_Service_GKEOnPrem_BareMetalDrainingMachine');
