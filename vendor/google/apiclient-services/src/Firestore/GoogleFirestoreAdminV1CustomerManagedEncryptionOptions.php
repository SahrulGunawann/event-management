<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1CustomerManagedEncryptionOptions extends \Google\Model
{
  
  public $kmsKeyName;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(GoogleFirestoreAdminV1CustomerManagedEncryptionOptions::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1CustomerManagedEncryptionOptions');
