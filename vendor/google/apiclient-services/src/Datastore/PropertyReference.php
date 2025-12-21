<?php


namespace Google\Service\Datastore;

class PropertyReference extends \Google\Model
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


class_alias(PropertyReference::class, 'Google_Service_Datastore_PropertyReference');
