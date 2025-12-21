<?php


namespace Google\Service\SecretManager;

class CustomerManagedEncryptionStatus extends \Google\Model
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


class_alias(CustomerManagedEncryptionStatus::class, 'Google_Service_SecretManager_CustomerManagedEncryptionStatus');
