<?php


namespace Google\Service\Container;

class RegistryHeader extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(RegistryHeader::class, 'Google_Service_Container_RegistryHeader');
