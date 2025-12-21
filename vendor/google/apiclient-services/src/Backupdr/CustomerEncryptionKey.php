<?php


namespace Google\Service\Backupdr;

class CustomerEncryptionKey extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $kmsKeyServiceAccount;
  
  public $rawKey;
  
  public $rsaEncryptedKey;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyServiceAccount($kmsKeyServiceAccount)
  {
    $this->kmsKeyServiceAccount = $kmsKeyServiceAccount;
  }
  
  public function getKmsKeyServiceAccount()
  {
    return $this->kmsKeyServiceAccount;
  }
  
  public function setRawKey($rawKey)
  {
    $this->rawKey = $rawKey;
  }
  
  public function getRawKey()
  {
    return $this->rawKey;
  }
  
  public function setRsaEncryptedKey($rsaEncryptedKey)
  {
    $this->rsaEncryptedKey = $rsaEncryptedKey;
  }
  
  public function getRsaEncryptedKey()
  {
    return $this->rsaEncryptedKey;
  }
}


class_alias(CustomerEncryptionKey::class, 'Google_Service_Backupdr_CustomerEncryptionKey');
