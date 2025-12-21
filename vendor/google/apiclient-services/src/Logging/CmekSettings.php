<?php


namespace Google\Service\Logging;

class CmekSettings extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $kmsKeyVersionName;
  
  public $name;
  
  public $serviceAccountId;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyVersionName($kmsKeyVersionName)
  {
    $this->kmsKeyVersionName = $kmsKeyVersionName;
  }
  
  public function getKmsKeyVersionName()
  {
    return $this->kmsKeyVersionName;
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


class_alias(CmekSettings::class, 'Google_Service_Logging_CmekSettings');
