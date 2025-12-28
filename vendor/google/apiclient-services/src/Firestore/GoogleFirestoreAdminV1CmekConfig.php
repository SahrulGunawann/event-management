<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1CmekConfig extends \Google\Collection
{
  protected $collection_key = 'activeKeyVersion';
  
  public $activeKeyVersion;
  
  public $kmsKeyName;

  
  public function setActiveKeyVersion($activeKeyVersion)
  {
    $this->activeKeyVersion = $activeKeyVersion;
  }
  
  public function getActiveKeyVersion()
  {
    return $this->activeKeyVersion;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(GoogleFirestoreAdminV1CmekConfig::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1CmekConfig');
