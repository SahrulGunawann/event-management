<?php


namespace Google\Service\NetAppFiles;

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


class_alias(PlacerLocation::class, 'Google_Service_NetAppFiles_PlacerLocation');
