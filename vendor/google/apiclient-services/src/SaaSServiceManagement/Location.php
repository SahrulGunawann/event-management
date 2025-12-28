<?php


namespace Google\Service\SaaSServiceManagement;

class Location extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Location::class, 'Google_Service_SaaSServiceManagement_Location');
