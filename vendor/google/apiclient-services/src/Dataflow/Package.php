<?php


namespace Google\Service\Dataflow;

class Package extends \Google\Model
{
  
  public $location;
  
  public $name;

  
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
}


class_alias(Package::class, 'Google_Service_Dataflow_Package');
