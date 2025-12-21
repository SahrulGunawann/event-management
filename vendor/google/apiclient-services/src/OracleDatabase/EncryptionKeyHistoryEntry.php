<?php


namespace Google\Service\OracleDatabase;

class EncryptionKeyHistoryEntry extends \Google\Model
{
  
  public $activationTime;
  protected $encryptionKeyType = EncryptionKey::class;
  protected $encryptionKeyDataType = '';

  
  public function setActivationTime($activationTime)
  {
    $this->activationTime = $activationTime;
  }
  
  public function getActivationTime()
  {
    return $this->activationTime;
  }
  
  public function setEncryptionKey(EncryptionKey $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
}


class_alias(EncryptionKeyHistoryEntry::class, 'Google_Service_OracleDatabase_EncryptionKeyHistoryEntry');
