<?php


namespace Google\Service\Dataproc;

class EncryptionConfig extends \Google\Model
{
  
  public $gcePdKmsKeyName;
  
  public $kmsKey;

  
  public function setGcePdKmsKeyName($gcePdKmsKeyName)
  {
    $this->gcePdKmsKeyName = $gcePdKmsKeyName;
  }
  
  public function getGcePdKmsKeyName()
  {
    return $this->gcePdKmsKeyName;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(EncryptionConfig::class, 'Google_Service_Dataproc_EncryptionConfig');
