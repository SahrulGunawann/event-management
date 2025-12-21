<?php


namespace Google\Service\CloudObservability;

class Settings extends \Google\Model
{
  
  public $defaultStorageLocation;
  
  public $kmsKeyName;
  
  public $name;
  
  public $serviceAccountId;

  
  public function setDefaultStorageLocation($defaultStorageLocation)
  {
    $this->defaultStorageLocation = $defaultStorageLocation;
  }
  
  public function getDefaultStorageLocation()
  {
    return $this->defaultStorageLocation;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccountId($serviceAccountId)
  {
    $this->serviceAccountId = $serviceAccountId;
  }
  
  public function getServiceAccountId()
  {
    return $this->serviceAccountId;
  }
}


class_alias(Settings::class, 'Google_Service_CloudObservability_Settings');
