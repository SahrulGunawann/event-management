<?php


namespace Google\Service\Compute;

class FutureResourcesSpecLocationPolicy extends \Google\Model
{
  protected $locationsType = FutureResourcesSpecLocationPolicyLocation::class;
  protected $locationsDataType = 'map';

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
}


class_alias(FutureResourcesSpecLocationPolicy::class, 'Google_Service_Compute_FutureResourcesSpecLocationPolicy');
