<?php


namespace Google\Service\Container;

class ResourceLimit extends \Google\Model
{
  
  public $maximum;
  
  public $minimum;
  
  public $resourceType;

  
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  
  public function getMinimum()
  {
    return $this->minimum;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(ResourceLimit::class, 'Google_Service_Container_ResourceLimit');
