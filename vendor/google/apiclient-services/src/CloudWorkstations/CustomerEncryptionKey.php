<?php


namespace Google\Service\CloudWorkstations;

class CustomerEncryptionKey extends \Google\Model
{
  
  public $kmsKey;
  
  public $kmsKeyServiceAccount;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setKmsKeyServiceAccount($kmsKeyServiceAccount)
  {
    $this->kmsKeyServiceAccount = $kmsKeyServiceAccount;
  }
  
  public function getKmsKeyServiceAccount()
  {
    return $this->kmsKeyServiceAccount;
  }
}


class_alias(CustomerEncryptionKey::class, 'Google_Service_CloudWorkstations_CustomerEncryptionKey');
