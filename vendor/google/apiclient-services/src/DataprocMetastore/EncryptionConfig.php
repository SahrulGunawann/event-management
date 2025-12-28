<?php


namespace Google\Service\DataprocMetastore;

class EncryptionConfig extends \Google\Model
{
  
  public $kmsKey;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(EncryptionConfig::class, 'Google_Service_DataprocMetastore_EncryptionConfig');
