<?php


namespace Google\Service\CloudRedis;

class ZoneDistributionConfig extends \Google\Model
{
  
  public const MODE_ZONE_DISTRIBUTION_MODE_UNSPECIFIED = 'ZONE_DISTRIBUTION_MODE_UNSPECIFIED';
  
  public const MODE_MULTI_ZONE = 'MULTI_ZONE';
  
  public const MODE_SINGLE_ZONE = 'SINGLE_ZONE';
  
  public $mode;
  
  public $zone;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ZoneDistributionConfig::class, 'Google_Service_CloudRedis_ZoneDistributionConfig');
