<?php


namespace Google\Service\BackupforGKE;

class EncryptionKey extends \Google\Model
{
  
  public $gcpKmsEncryptionKey;

  
  public function setGcpKmsEncryptionKey($gcpKmsEncryptionKey)
  {
    $this->gcpKmsEncryptionKey = $gcpKmsEncryptionKey;
  }
  
  public function getGcpKmsEncryptionKey()
  {
    return $this->gcpKmsEncryptionKey;
  }
}


class_alias(EncryptionKey::class, 'Google_Service_BackupforGKE_EncryptionKey');
