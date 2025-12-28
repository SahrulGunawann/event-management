<?php


namespace Google\Service\SQLAdmin;

class DiskEncryptionStatus extends \Google\Model
{
  
  public $kind;
  
  public $kmsKeyVersionName;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setKmsKeyVersionName($kmsKeyVersionName)
  {
    $this->kmsKeyVersionName = $kmsKeyVersionName;
  }
  
  public function getKmsKeyVersionName()
  {
    return $this->kmsKeyVersionName;
  }
}


class_alias(DiskEncryptionStatus::class, 'Google_Service_SQLAdmin_DiskEncryptionStatus');
