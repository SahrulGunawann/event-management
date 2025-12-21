<?php


namespace Google\Service\Looker;

class EncryptionConfig extends \Google\Model
{
  
  public const KMS_KEY_STATE_KMS_KEY_STATE_UNSPECIFIED = 'KMS_KEY_STATE_UNSPECIFIED';
  
  public const KMS_KEY_STATE_VALID = 'VALID';
  
  public const KMS_KEY_STATE_REVOKED = 'REVOKED';
  
  public $kmsKeyName;
  
  public $kmsKeyNameVersion;
  
  public $kmsKeyState;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyNameVersion($kmsKeyNameVersion)
  {
    $this->kmsKeyNameVersion = $kmsKeyNameVersion;
  }
  
  public function getKmsKeyNameVersion()
  {
    return $this->kmsKeyNameVersion;
  }
  
  public function setKmsKeyState($kmsKeyState)
  {
    $this->kmsKeyState = $kmsKeyState;
  }
  
  public function getKmsKeyState()
  {
    return $this->kmsKeyState;
  }
}


class_alias(EncryptionConfig::class, 'Google_Service_Looker_EncryptionConfig');
