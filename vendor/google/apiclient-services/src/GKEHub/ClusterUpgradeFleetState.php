<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeFleetState extends \Google\Collection
{
  protected $collection_key = 'downstreamFleets';
  
  public $downstreamFleets;
  protected $gkeStateType = ClusterUpgradeGKEUpgradeFeatureState::class;
  protected $gkeStateDataType = '';
  protected $ignoredType = ClusterUpgradeIgnoredMembership::class;
  protected $ignoredDataType = 'map';

  
  public function setDownstreamFleets($downstreamFleets)
  {
    $this->downstreamFleets = $downstreamFleets;
  }
  
  public function getDownstreamFleets()
  {
    return $this->downstreamFleets;
  }
  
  public function setGkeState(ClusterUpgradeGKEUpgradeFeatureState $gkeState)
  {
    $this->gkeState = $gkeState;
  }
  
  public function getGkeState()
  {
    return $this->gkeState;
  }
  
  public function setIgnored($ignored)
  {
    $this->ignored = $ignored;
  }
  
  public function getIgnored()
  {
    return $this->ignored;
  }
}


class_alias(ClusterUpgradeFleetState::class, 'Google_Service_GKEHub_ClusterUpgradeFleetState');
