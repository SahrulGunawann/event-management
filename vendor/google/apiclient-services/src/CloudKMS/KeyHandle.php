<?php


namespace Google\Service\CloudKMS;

class KeyHandle extends \Google\Model
{
  
  public $kmsKey;
  
  public $name;
  
  public $resourceTypeSelector;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceTypeSelector($resourceTypeSelector)
  {
    $this->resourceTypeSelector = $resourceTypeSelector;
  }
  
  public function getResourceTypeSelector()
  {
    return $this->resourceTypeSelector;
  }
}


class_alias(KeyHandle::class, 'Google_Service_CloudKMS_KeyHandle');
