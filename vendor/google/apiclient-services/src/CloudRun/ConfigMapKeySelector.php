<?php


namespace Google\Service\CloudRun;

class ConfigMapKeySelector extends \Google\Model
{
  
  public $key;
  protected $localObjectReferenceType = LocalObjectReference::class;
  protected $localObjectReferenceDataType = '';
  
  public $name;
  
  public $optional;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setLocalObjectReference(LocalObjectReference $localObjectReference)
  {
    $this->localObjectReference = $localObjectReference;
  }
  
  public function getLocalObjectReference()
  {
    return $this->localObjectReference;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptional($optional)
  {
    $this->optional = $optional;
  }
  
  public function getOptional()
  {
    return $this->optional;
  }
}


class_alias(ConfigMapKeySelector::class, 'Google_Service_CloudRun_ConfigMapKeySelector');
