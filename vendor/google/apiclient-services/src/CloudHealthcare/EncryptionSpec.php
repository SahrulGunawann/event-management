<?php


namespace Google\Service\CloudHealthcare;

class EncryptionSpec extends \Google\Model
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


class_alias(EncryptionSpec::class, 'Google_Service_CloudHealthcare_EncryptionSpec');
