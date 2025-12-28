<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeFleetSpec extends \Google\Collection
{
  protected $collection_key = 'upstreamFleets';
  protected $gkeUpgradeOverridesType = ClusterUpgradeGKEUpgradeOverride::class;
  protected $gkeUpgradeOverridesDataType = 'array';
  protected $postConditionsType = ClusterUpgradePostConditions::class;
  protected $postConditionsDataType = '';
  
  public $upstreamFleets;

  
  public function setGkeUpgradeOverrides($gkeUpgradeOverrides)
  {
    $this->gkeUpgradeOverrides = $gkeUpgradeOverrides;
  }
  
  public function getGkeUpgradeOverrides()
  {
    return $this->gkeUpgradeOverrides;
  }
  
  public function setPostConditions(ClusterUpgradePostConditions $postConditions)
  {
    $this->postConditions = $postConditions;
  }
  
  public function getPostConditions()
  {
    return $this->postConditions;
  }
  
  public function setUpstreamFleets($upstreamFleets)
  {
    $this->upstreamFleets = $upstreamFleets;
  }
  
  public function getUpstreamFleets()
  {
    return $this->upstreamFleets;
  }
}


class_alias(ClusterUpgradeFleetSpec::class, 'Google_Service_GKEHub_ClusterUpgradeFleetSpec');
