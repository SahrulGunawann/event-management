<?php


namespace Google\Service\CloudIdentity;

class EntityKey extends \Google\Model
{
  
  public $id;
  
  public $namespace;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
}


class_alias(EntityKey::class, 'Google_Service_CloudIdentity_EntityKey');
