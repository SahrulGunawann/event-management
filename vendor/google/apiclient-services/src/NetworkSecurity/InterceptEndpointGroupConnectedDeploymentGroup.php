<?php


namespace Google\Service\NetworkSecurity;

class InterceptEndpointGroupConnectedDeploymentGroup extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = InterceptLocation::class;
  protected $locationsDataType = 'array';
  
  public $name;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(InterceptEndpointGroupConnectedDeploymentGroup::class, 'Google_Service_NetworkSecurity_InterceptEndpointGroupConnectedDeploymentGroup');
