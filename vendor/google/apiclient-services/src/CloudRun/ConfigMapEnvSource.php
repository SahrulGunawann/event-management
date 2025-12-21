<?php


namespace Google\Service\CloudRun;

class ConfigMapEnvSource extends \Google\Model
{
  protected $localObjectReferenceType = LocalObjectReference::class;
  protected $localObjectReferenceDataType = '';
  
  public $name;
  
  public $optional;

  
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


class_alias(ConfigMapEnvSource::class, 'Google_Service_CloudRun_ConfigMapEnvSource');
