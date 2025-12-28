<?php


namespace Google\Service\Logging;

class AppHubApplication extends \Google\Model
{
  
  public $container;
  
  public $id;
  
  public $location;

  
  public function setContainer($container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(AppHubApplication::class, 'Google_Service_Logging_AppHubApplication');
