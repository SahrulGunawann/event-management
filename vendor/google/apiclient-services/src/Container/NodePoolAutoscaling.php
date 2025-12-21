<?php


namespace Google\Service\Container;

class NodePoolAutoscaling extends \Google\Model
{
  
  public const LOCATION_POLICY_LOCATION_POLICY_UNSPECIFIED = 'LOCATION_POLICY_UNSPECIFIED';
  
  public const LOCATION_POLICY_BALANCED = 'BALANCED';
  
  public const LOCATION_POLICY_ANY = 'ANY';
  
  public $autoprovisioned;
  
  public $enabled;
  
  public $locationPolicy;
  
  public $maxNodeCount;
  
  public $minNodeCount;
  
  public $totalMaxNodeCount;
  
  public $totalMinNodeCount;

  
  public function setAutoprovisioned($autoprovisioned)
  {
    $this->autoprovisioned = $autoprovisioned;
  }
  
  public function getAutoprovisioned()
  {
    return $this->autoprovisioned;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLocationPolicy($locationPolicy)
  {
    $this->locationPolicy = $locationPolicy;
  }
  
  public function getLocationPolicy()
  {
    return $this->locationPolicy;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
  
  public function setTotalMaxNodeCount($totalMaxNodeCount)
  {
    $this->totalMaxNodeCount = $totalMaxNodeCount;
  }
  
  public function getTotalMaxNodeCount()
  {
    return $this->totalMaxNodeCount;
  }
  
  public function setTotalMinNodeCount($totalMinNodeCount)
  {
    $this->totalMinNodeCount = $totalMinNodeCount;
  }
  
  public function getTotalMinNodeCount()
  {
    return $this->totalMinNodeCount;
  }
}


class_alias(NodePoolAutoscaling::class, 'Google_Service_Container_NodePoolAutoscaling');
