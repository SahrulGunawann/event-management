<?php


namespace Google\Service\CloudWorkstations;

class GceInstanceHost extends \Google\Model
{
  
  public $id;
  
  public $name;
  
  public $zone;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(GceInstanceHost::class, 'Google_Service_CloudWorkstations_GceInstanceHost');
