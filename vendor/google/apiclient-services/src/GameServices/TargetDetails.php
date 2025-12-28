<?php


namespace Google\Service\GameServices;

class TargetDetails extends \Google\Collection
{
  protected $collection_key = 'fleetDetails';
  protected $fleetDetailsType = TargetFleetDetails::class;
  protected $fleetDetailsDataType = 'array';
  
  public $gameServerClusterName;
  
  public $gameServerDeploymentName;

  
  public function setFleetDetails($fleetDetails)
  {
    $this->fleetDetails = $fleetDetails;
  }
  
  public function getFleetDetails()
  {
    return $this->fleetDetails;
  }
  
  public function setGameServerClusterName($gameServerClusterName)
  {
    $this->gameServerClusterName = $gameServerClusterName;
  }
  
  public function getGameServerClusterName()
  {
    return $this->gameServerClusterName;
  }
  
  public function setGameServerDeploymentName($gameServerDeploymentName)
  {
    $this->gameServerDeploymentName = $gameServerDeploymentName;
  }
  
  public function getGameServerDeploymentName()
  {
    return $this->gameServerDeploymentName;
  }
}


class_alias(TargetDetails::class, 'Google_Service_GameServices_TargetDetails');
