<?php


namespace Google\Service\NetworkSecurity;

class MirroringEndpointGroupConnectedDeploymentGroup extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = MirroringLocation::class;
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


class_alias(MirroringEndpointGroupConnectedDeploymentGroup::class, 'Google_Service_NetworkSecurity_MirroringEndpointGroupConnectedDeploymentGroup');
