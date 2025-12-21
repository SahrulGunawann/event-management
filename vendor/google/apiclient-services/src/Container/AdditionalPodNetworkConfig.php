<?php


namespace Google\Service\Container;

class AdditionalPodNetworkConfig extends \Google\Model
{
  protected $maxPodsPerNodeType = MaxPodsConstraint::class;
  protected $maxPodsPerNodeDataType = '';
  
  public $networkAttachment;
  
  public $secondaryPodRange;
  
  public $subnetwork;

  
  public function setMaxPodsPerNode(MaxPodsConstraint $maxPodsPerNode)
  {
    $this->maxPodsPerNode = $maxPodsPerNode;
  }
  
  public function getMaxPodsPerNode()
  {
    return $this->maxPodsPerNode;
  }
  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
  
  public function setSecondaryPodRange($secondaryPodRange)
  {
    $this->secondaryPodRange = $secondaryPodRange;
  }
  
  public function getSecondaryPodRange()
  {
    return $this->secondaryPodRange;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(AdditionalPodNetworkConfig::class, 'Google_Service_Container_AdditionalPodNetworkConfig');
