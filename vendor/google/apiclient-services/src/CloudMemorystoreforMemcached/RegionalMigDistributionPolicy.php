<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class RegionalMigDistributionPolicy extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $targetShape;
  protected $zonesType = ZoneConfiguration::class;
  protected $zonesDataType = 'array';

  
  public function setTargetShape($targetShape)
  {
    $this->targetShape = $targetShape;
  }
  
  public function getTargetShape()
  {
    return $this->targetShape;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(RegionalMigDistributionPolicy::class, 'Google_Service_CloudMemorystoreforMemcached_RegionalMigDistributionPolicy');
