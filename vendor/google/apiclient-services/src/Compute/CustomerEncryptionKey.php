<?php


namespace Google\Service\Compute;

class CustomerEncryptionKey extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $kmsKeyServiceAccount;
  
  public $rawKey;
  
  public $rsaEncryptedKey;
  
  public $sha256;

  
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
  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
  }
}


class_alias(CustomerEncryptionKey::class, 'Google_Service_Compute_CustomerEncryptionKey');
