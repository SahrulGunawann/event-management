<?php


namespace Google\Service\ServiceControl;

class ResourceInfo extends \Google\Model
{
  
  public $container;
  
  public $location;
  
  public $name;
  
  public $permission;
  
  public $type;

  
  public function setContainer($container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourceInfo::class, 'Google_Service_ServiceControl_ResourceInfo');
