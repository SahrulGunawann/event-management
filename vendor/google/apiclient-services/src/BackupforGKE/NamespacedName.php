<?php


namespace Google\Service\BackupforGKE;

class NamespacedName extends \Google\Model
{
  
  public $name;
  
  public $namespace;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(NamespacedName::class, 'Google_Service_BackupforGKE_NamespacedName');
