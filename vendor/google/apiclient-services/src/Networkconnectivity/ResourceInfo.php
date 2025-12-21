<?php


namespace Google\Service\Networkconnectivity;

class ResourceInfo extends \Google\Model
{
  public $resourceContainer;
  public $resourceLocation;
  public $resourceName;

  public function setResourceContainer($resourceContainer)
  {
    $this->resourceContainer = $resourceContainer;
  }
  public function getResourceContainer()
  {
    return $this->resourceContainer;
  }
  public function setResourceLocation($resourceLocation)
  {
    $this->resourceLocation = $resourceLocation;
  }
  public function getResourceLocation()
  {
    return $this->resourceLocation;
  }
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(ResourceInfo::class, 'Google_Service_Networkconnectivity_ResourceInfo');
