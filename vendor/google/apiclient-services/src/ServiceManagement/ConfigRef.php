<?php


namespace Google\Service\ServiceManagement;

class ConfigRef extends \Google\Model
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


class_alias(ConfigRef::class, 'Google_Service_ServiceManagement_ConfigRef');
