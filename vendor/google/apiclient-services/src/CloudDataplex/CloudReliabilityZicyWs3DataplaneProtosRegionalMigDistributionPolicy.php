<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosRegionalMigDistributionPolicy extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $targetShape;
  protected $zonesType = CloudReliabilityZicyWs3DataplaneProtosZoneConfiguration::class;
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


class_alias(CloudReliabilityZicyWs3DataplaneProtosRegionalMigDistributionPolicy::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosRegionalMigDistributionPolicy');
