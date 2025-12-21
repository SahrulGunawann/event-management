<?php


namespace Google\Service\Spanner;

class InstanceEncryptionConfig extends \Google\Collection
{
  protected $collection_key = 'kmsKeyNames';
  
  public $kmsKeyName;
  
  public $kmsKeyNames;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyNames($kmsKeyNames)
  {
    $this->kmsKeyNames = $kmsKeyNames;
  }
  
  public function getKmsKeyNames()
  {
    return $this->kmsKeyNames;
  }
}


class_alias(InstanceEncryptionConfig::class, 'Google_Service_Spanner_InstanceEncryptionConfig');
