<?php


namespace Google\Service\Spanner;

class RestoreDatabaseEncryptionConfig extends \Google\Collection
{
  
  public const ENCRYPTION_TYPE_ENCRYPTION_TYPE_UNSPECIFIED = 'ENCRYPTION_TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_USE_CONFIG_DEFAULT_OR_BACKUP_ENCRYPTION = 'USE_CONFIG_DEFAULT_OR_BACKUP_ENCRYPTION';
  
  public const ENCRYPTION_TYPE_GOOGLE_DEFAULT_ENCRYPTION = 'GOOGLE_DEFAULT_ENCRYPTION';
  
  public const ENCRYPTION_TYPE_CUSTOMER_MANAGED_ENCRYPTION = 'CUSTOMER_MANAGED_ENCRYPTION';
  protected $collection_key = 'kmsKeyNames';
  
  public $encryptionType;
  
  public $kmsKeyName;
  
  public $kmsKeyNames;

  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyNames($kmsKeyNames)
  {
    $this->kmsKeyNames = $kmsKeyNames;
  }
  
  public function getKmsKeyNames()
  {
    return $this->kmsKeyNames;
  }
}


class_alias(RestoreDatabaseEncryptionConfig::class, 'Google_Service_Spanner_RestoreDatabaseEncryptionConfig');
