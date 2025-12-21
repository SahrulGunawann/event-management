<?php


namespace Google\Service\CloudAlloyDBAdmin;

class EncryptionConfig extends \Google\Model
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


class_alias(EncryptionConfig::class, 'Google_Service_CloudAlloyDBAdmin_EncryptionConfig');
