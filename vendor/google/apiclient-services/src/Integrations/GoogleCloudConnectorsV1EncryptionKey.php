<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EncryptionKey extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_GOOGLE_MANAGED = 'GOOGLE_MANAGED';
  
  public const TYPE_CUSTOMER_MANAGED = 'CUSTOMER_MANAGED';
  
  public $kmsKeyName;
  
  public $type;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudConnectorsV1EncryptionKey::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EncryptionKey');
