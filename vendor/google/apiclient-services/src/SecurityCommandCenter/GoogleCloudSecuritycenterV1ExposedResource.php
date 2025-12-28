<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1ExposedResource extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $displayName;
  
  public $methods;
  
  public $name;
  
  public $resource;
  
  public $resourceType;
  
  public $resourceValue;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResourceValue($resourceValue)
  {
    $this->resourceValue = $resourceValue;
  }
  
  public function getResourceValue()
  {
    return $this->resourceValue;
  }
}


class_alias(GoogleCloudSecuritycenterV1ExposedResource::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1ExposedResource');
