<?php


namespace Google\Service\Compute;

class DistributionPolicy extends \Google\Collection
{
  
  public const TARGET_SHAPE_ANY = 'ANY';
  
  public const TARGET_SHAPE_ANY_SINGLE_ZONE = 'ANY_SINGLE_ZONE';
  
  public const TARGET_SHAPE_BALANCED = 'BALANCED';
  
  public const TARGET_SHAPE_EVEN = 'EVEN';
  protected $collection_key = 'zones';
  
  public $targetShape;
  protected $zonesType = DistributionPolicyZoneConfiguration::class;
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


class_alias(DistributionPolicy::class, 'Google_Service_Compute_DistributionPolicy');
