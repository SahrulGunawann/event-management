<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNodeConfig extends \Google\Model
{
  
  public $labels;
  
  public $nodeIp;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNodeIp($nodeIp)
  {
    $this->nodeIp = $nodeIp;
  }
  
  public function getNodeIp()
  {
    return $this->nodeIp;
  }
}


class_alias(BareMetalNodeConfig::class, 'Google_Service_GKEOnPrem_BareMetalNodeConfig');
