<?php


namespace Google\Service\DeploymentManager;

class SetAutoscalerLinkOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'zonalIgmIds';
  
  public $zonalIgmIds;
  
  public $zoneToIgmIds;

  
  public function setZonalIgmIds($zonalIgmIds)
  {
    $this->zonalIgmIds = $zonalIgmIds;
  }
  
  public function getZonalIgmIds()
  {
    return $this->zonalIgmIds;
  }
  
  public function setZoneToIgmIds($zoneToIgmIds)
  {
    $this->zoneToIgmIds = $zoneToIgmIds;
  }
  
  public function getZoneToIgmIds()
  {
    return $this->zoneToIgmIds;
  }
}


class_alias(SetAutoscalerLinkOperationMetadata::class, 'Google_Service_DeploymentManager_SetAutoscalerLinkOperationMetadata');
