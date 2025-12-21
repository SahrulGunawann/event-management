<?php


namespace Google\Service\BigtableAdmin;

class EncryptionInfo extends \Google\Model
{
  
  public const ENCRYPTION_TYPE_ENCRYPTION_TYPE_UNSPECIFIED = 'ENCRYPTION_TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_GOOGLE_DEFAULT_ENCRYPTION = 'GOOGLE_DEFAULT_ENCRYPTION';
  
  public const ENCRYPTION_TYPE_CUSTOMER_MANAGED_ENCRYPTION = 'CUSTOMER_MANAGED_ENCRYPTION';
  protected $encryptionStatusType = Status::class;
  protected $encryptionStatusDataType = '';
  
  public $encryptionType;
  
  public $kmsKeyVersion;

  
  public function setEncryptionStatus(Status $encryptionStatus)
  {
    $this->encryptionStatus = $encryptionStatus;
  }
  
  public function getEncryptionStatus()
  {
    return $this->encryptionStatus;
  }
  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
}


class_alias(EncryptionInfo::class, 'Google_Service_BigtableAdmin_EncryptionInfo');
