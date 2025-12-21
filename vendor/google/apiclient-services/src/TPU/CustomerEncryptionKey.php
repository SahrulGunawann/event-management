<?php


namespace Google\Service\TPU;

class CustomerEncryptionKey extends \Google\Model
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


class_alias(CustomerEncryptionKey::class, 'Google_Service_TPU_CustomerEncryptionKey');
