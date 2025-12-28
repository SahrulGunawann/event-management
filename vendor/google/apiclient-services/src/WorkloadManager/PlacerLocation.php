<?php


namespace Google\Service\WorkloadManager;

class PlacerLocation extends \Google\Model
{
  
  public $placerConfig;

  
  public function setPlacerConfig($placerConfig)
  {
    $this->placerConfig = $placerConfig;
  }
  
  public function getPlacerConfig()
  {
    return $this->placerConfig;
  }
}


class_alias(PlacerLocation::class, 'Google_Service_WorkloadManager_PlacerLocation');
