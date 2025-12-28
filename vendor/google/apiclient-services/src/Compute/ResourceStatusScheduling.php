<?php


namespace Google\Service\Compute;

class ResourceStatusScheduling extends \Google\Model
{
  
  public $availabilityDomain;

  
  public function setAvailabilityDomain($availabilityDomain)
  {
    $this->availabilityDomain = $availabilityDomain;
  }
  
  public function getAvailabilityDomain()
  {
    return $this->availabilityDomain;
  }
}


class_alias(ResourceStatusScheduling::class, 'Google_Service_Compute_ResourceStatusScheduling');
