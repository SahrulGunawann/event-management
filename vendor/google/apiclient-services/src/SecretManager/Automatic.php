<?php


namespace Google\Service\SecretManager;

class Automatic extends \Google\Model
{
  protected $customerManagedEncryptionType = CustomerManagedEncryption::class;
  protected $customerManagedEncryptionDataType = '';

  
  public function setCustomerManagedEncryption(CustomerManagedEncryption $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
}


class_alias(Automatic::class, 'Google_Service_SecretManager_Automatic');
