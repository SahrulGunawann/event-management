<?php


namespace Google\Service\IAMCredentials;

class WorkforcePoolAllowedLocations extends \Google\Collection
{
  protected $collection_key = 'locations';
  
  public $encodedLocations;
  
  public $locations;

  
  public function setEncodedLocations($encodedLocations)
  {
    $this->encodedLocations = $encodedLocations;
  }
  
  public function getEncodedLocations()
  {
    return $this->encodedLocations;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
}


class_alias(WorkforcePoolAllowedLocations::class, 'Google_Service_IAMCredentials_WorkforcePoolAllowedLocations');
