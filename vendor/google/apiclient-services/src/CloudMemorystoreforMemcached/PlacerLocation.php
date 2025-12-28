<?php


namespace Google\Service\CloudMemorystoreforMemcached;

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


class_alias(PlacerLocation::class, 'Google_Service_CloudMemorystoreforMemcached_PlacerLocation');
