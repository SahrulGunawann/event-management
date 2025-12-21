<?php


namespace Google\Service\GameServices;

class DeployedClusterState extends \Google\Collection
{
  protected $collection_key = 'fleetDetails';
  
  public $cluster;
  protected $fleetDetailsType = DeployedFleetDetails::class;
  protected $fleetDetailsDataType = 'array';

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setFleetDetails($fleetDetails)
  {
    $this->fleetDetails = $fleetDetails;
  }
  
  public function getFleetDetails()
  {
    return $this->fleetDetails;
  }
}


class_alias(DeployedClusterState::class, 'Google_Service_GameServices_DeployedClusterState');
