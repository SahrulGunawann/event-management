<?php


namespace Google\Service\SecretManager;

class CustomerManagedEncryption extends \Google\Model
{
  
  public $kmsKeyName;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(CustomerManagedEncryption::class, 'Google_Service_SecretManager_CustomerManagedEncryption');
