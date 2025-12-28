<?php


namespace Google\Service\CloudAlloyDBAdmin;

class EncryptionInfo extends \Google\Collection
{
  
  public const ENCRYPTION_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_GOOGLE_DEFAULT_ENCRYPTION = 'GOOGLE_DEFAULT_ENCRYPTION';
  
  public const ENCRYPTION_TYPE_CUSTOMER_MANAGED_ENCRYPTION = 'CUSTOMER_MANAGED_ENCRYPTION';
  protected $collection_key = 'kmsKeyVersions';
  
  public $encryptionType;
  
  public $kmsKeyVersions;

  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setKmsKeyVersions($kmsKeyVersions)
  {
    $this->kmsKeyVersions = $kmsKeyVersions;
  }
  
  public function getKmsKeyVersions()
  {
    return $this->kmsKeyVersions;
  }
}


class_alias(EncryptionInfo::class, 'Google_Service_CloudAlloyDBAdmin_EncryptionInfo');
