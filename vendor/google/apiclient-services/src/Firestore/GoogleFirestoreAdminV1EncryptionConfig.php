<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1EncryptionConfig extends \Google\Model
{
  protected $customerManagedEncryptionType = GoogleFirestoreAdminV1CustomerManagedEncryptionOptions::class;
  protected $customerManagedEncryptionDataType = '';
  protected $googleDefaultEncryptionType = GoogleFirestoreAdminV1GoogleDefaultEncryptionOptions::class;
  protected $googleDefaultEncryptionDataType = '';
  protected $useSourceEncryptionType = GoogleFirestoreAdminV1SourceEncryptionOptions::class;
  protected $useSourceEncryptionDataType = '';

  
  public function setCustomerManagedEncryption(GoogleFirestoreAdminV1CustomerManagedEncryptionOptions $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
  
  public function setGoogleDefaultEncryption(GoogleFirestoreAdminV1GoogleDefaultEncryptionOptions $googleDefaultEncryption)
  {
    $this->googleDefaultEncryption = $googleDefaultEncryption;
  }
  
  public function getGoogleDefaultEncryption()
  {
    return $this->googleDefaultEncryption;
  }
  
  public function setUseSourceEncryption(GoogleFirestoreAdminV1SourceEncryptionOptions $useSourceEncryption)
  {
    $this->useSourceEncryption = $useSourceEncryption;
  }
  
  public function getUseSourceEncryption()
  {
    return $this->useSourceEncryption;
  }
}


class_alias(GoogleFirestoreAdminV1EncryptionConfig::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1EncryptionConfig');
