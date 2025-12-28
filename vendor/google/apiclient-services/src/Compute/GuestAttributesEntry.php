<?php


namespace Google\Service\Compute;

class GuestAttributesEntry extends \Google\Model
{
  
  public $key;
  
  public $namespace;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GuestAttributesEntry::class, 'Google_Service_Compute_GuestAttributesEntry');
