<?php


namespace Google\Service\Compute;

class DistributionPolicyZoneConfiguration extends \Google\Model
{
  
  public $zone;

  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(DistributionPolicyZoneConfiguration::class, 'Google_Service_Compute_DistributionPolicyZoneConfiguration');
