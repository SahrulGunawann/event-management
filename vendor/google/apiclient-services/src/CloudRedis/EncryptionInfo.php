<?php


namespace Google\Service\CloudRedis;

class EncryptionInfo extends \Google\Collection
{
  
  public const ENCRYPTION_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_GOOGLE_DEFAULT_ENCRYPTION = 'GOOGLE_DEFAULT_ENCRYPTION';
  
  public const ENCRYPTION_TYPE_CUSTOMER_MANAGED_ENCRYPTION = 'CUSTOMER_MANAGED_ENCRYPTION';
  
  public const KMS_KEY_PRIMARY_STATE_KMS_KEY_STATE_UNSPECIFIED = 'KMS_KEY_STATE_UNSPECIFIED';
  
  public const KMS_KEY_PRIMARY_STATE_ENABLED = 'ENABLED';
  
  public const KMS_KEY_PRIMARY_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const KMS_KEY_PRIMARY_STATE_DISABLED = 'DISABLED';
  
  public const KMS_KEY_PRIMARY_STATE_DESTROYED = 'DESTROYED';
  
  public const KMS_KEY_PRIMARY_STATE_DESTROY_SCHEDULED = 'DESTROY_SCHEDULED';
  
  public const KMS_KEY_PRIMARY_STATE_EKM_KEY_UNREACHABLE_DETECTED = 'EKM_KEY_UNREACHABLE_DETECTED';
  
  public const KMS_KEY_PRIMARY_STATE_BILLING_DISABLED = 'BILLING_DISABLED';
  
  public const KMS_KEY_PRIMARY_STATE_UNKNOWN_FAILURE = 'UNKNOWN_FAILURE';
  protected $collection_key = 'kmsKeyVersions';
  
  public $encryptionType;
  
  public $kmsKeyPrimaryState;
  
  public $kmsKeyVersions;
  
  public $lastUpdateTime;

  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setKmsKeyPrimaryState($kmsKeyPrimaryState)
  {
    $this->kmsKeyPrimaryState = $kmsKeyPrimaryState;
  }
  
  public function getKmsKeyPrimaryState()
  {
    return $this->kmsKeyPrimaryState;
  }
  
  public function setKmsKeyVersions($kmsKeyVersions)
  {
    $this->kmsKeyVersions = $kmsKeyVersions;
  }
  
  public function getKmsKeyVersions()
  {
    return $this->kmsKeyVersions;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
}


class_alias(EncryptionInfo::class, 'Google_Service_CloudRedis_EncryptionInfo');
