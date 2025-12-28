<?php


namespace Google\Service\Compute;

class NetworkRoutingConfig extends \Google\Model
{
  public const BGP_BEST_PATH_SELECTION_MODE_LEGACY = 'LEGACY';
  public const BGP_BEST_PATH_SELECTION_MODE_STANDARD = 'STANDARD';
  public const BGP_INTER_REGION_COST_ADD_COST_TO_MED = 'ADD_COST_TO_MED';
  public const BGP_INTER_REGION_COST_DEFAULT = 'DEFAULT';
  public const EFFECTIVE_BGP_INTER_REGION_COST_ADD_COST_TO_MED = 'ADD_COST_TO_MED';
  public const EFFECTIVE_BGP_INTER_REGION_COST_DEFAULT = 'DEFAULT';
  public const ROUTING_MODE_GLOBAL = 'GLOBAL';
  public const ROUTING_MODE_REGIONAL = 'REGIONAL';
  
  public $bgpAlwaysCompareMed;
  
  public $bgpBestPathSelectionMode;
  
  public $bgpInterRegionCost;
  
  public $effectiveBgpAlwaysCompareMed;
  
  public $effectiveBgpInterRegionCost;
  
  public $routingMode;

  
  public function setBgpAlwaysCompareMed($bgpAlwaysCompareMed)
  {
    $this->bgpAlwaysCompareMed = $bgpAlwaysCompareMed;
  }
  
  public function getBgpAlwaysCompareMed()
  {
    return $this->bgpAlwaysCompareMed;
  }
  
  public function setBgpBestPathSelectionMode($bgpBestPathSelectionMode)
  {
    $this->bgpBestPathSelectionMode = $bgpBestPathSelectionMode;
  }
  
  public function getBgpBestPathSelectionMode()
  {
    return $this->bgpBestPathSelectionMode;
  }
  
  public function setBgpInterRegionCost($bgpInterRegionCost)
  {
    $this->bgpInterRegionCost = $bgpInterRegionCost;
  }
  
  public function getBgpInterRegionCost()
  {
    return $this->bgpInterRegionCost;
  }
  
  public function setEffectiveBgpAlwaysCompareMed($effectiveBgpAlwaysCompareMed)
  {
    $this->effectiveBgpAlwaysCompareMed = $effectiveBgpAlwaysCompareMed;
  }
  
  public function getEffectiveBgpAlwaysCompareMed()
  {
    return $this->effectiveBgpAlwaysCompareMed;
  }
  
  public function setEffectiveBgpInterRegionCost($effectiveBgpInterRegionCost)
  {
    $this->effectiveBgpInterRegionCost = $effectiveBgpInterRegionCost;
  }
  
  public function getEffectiveBgpInterRegionCost()
  {
    return $this->effectiveBgpInterRegionCost;
  }
  
  public function setRoutingMode($routingMode)
  {
    $this->routingMode = $routingMode;
  }
  
  public function getRoutingMode()
  {
    return $this->routingMode;
  }
}


class_alias(NetworkRoutingConfig::class, 'Google_Service_Compute_NetworkRoutingConfig');
