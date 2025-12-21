<?php


namespace Google\Service\Dfareporting;

class EncryptionInfo extends \Google\Model
{
  public const ENCRYPTION_ENTITY_TYPE_ENCRYPTION_ENTITY_TYPE_UNKNOWN = 'ENCRYPTION_ENTITY_TYPE_UNKNOWN';
  public const ENCRYPTION_ENTITY_TYPE_DCM_ACCOUNT = 'DCM_ACCOUNT';
  public const ENCRYPTION_ENTITY_TYPE_DCM_ADVERTISER = 'DCM_ADVERTISER';
  public const ENCRYPTION_ENTITY_TYPE_DBM_PARTNER = 'DBM_PARTNER';
  public const ENCRYPTION_ENTITY_TYPE_DBM_ADVERTISER = 'DBM_ADVERTISER';
  public const ENCRYPTION_ENTITY_TYPE_ADWORDS_CUSTOMER = 'ADWORDS_CUSTOMER';
  public const ENCRYPTION_ENTITY_TYPE_DFP_NETWORK_CODE = 'DFP_NETWORK_CODE';
  public const ENCRYPTION_SOURCE_ENCRYPTION_SCOPE_UNKNOWN = 'ENCRYPTION_SCOPE_UNKNOWN';
  public const ENCRYPTION_SOURCE_AD_SERVING = 'AD_SERVING';
  public const ENCRYPTION_SOURCE_DATA_TRANSFER = 'DATA_TRANSFER';
  
  public $encryptionEntityId;
  
  public $encryptionEntityType;
  
  public $encryptionSource;
  
  public $kind;

  
  public function setEncryptionEntityId($encryptionEntityId)
  {
    $this->encryptionEntityId = $encryptionEntityId;
  }
  
  public function getEncryptionEntityId()
  {
    return $this->encryptionEntityId;
  }
  
  public function setEncryptionEntityType($encryptionEntityType)
  {
    $this->encryptionEntityType = $encryptionEntityType;
  }
  
  public function getEncryptionEntityType()
  {
    return $this->encryptionEntityType;
  }
  
  public function setEncryptionSource($encryptionSource)
  {
    $this->encryptionSource = $encryptionSource;
  }
  
  public function getEncryptionSource()
  {
    return $this->encryptionSource;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(EncryptionInfo::class, 'Google_Service_Dfareporting_EncryptionInfo');
