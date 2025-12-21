<?php


namespace Google\Service\Dataform;

class DataEncryptionState extends \Google\Model
{
  
  public $kmsKeyVersionName;

  
  public function setKmsKeyVersionName($kmsKeyVersionName)
  {
    $this->kmsKeyVersionName = $kmsKeyVersionName;
  }
  
  public function getKmsKeyVersionName()
  {
    return $this->kmsKeyVersionName;
  }
}


class_alias(DataEncryptionState::class, 'Google_Service_Dataform_DataEncryptionState');
