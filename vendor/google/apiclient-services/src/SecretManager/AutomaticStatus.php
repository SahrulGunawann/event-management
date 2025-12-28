<?php


namespace Google\Service\SecretManager;

class AutomaticStatus extends \Google\Model
{
  protected $customerManagedEncryptionType = CustomerManagedEncryptionStatus::class;
  protected $customerManagedEncryptionDataType = '';

  
  public function setCustomerManagedEncryption(CustomerManagedEncryptionStatus $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
}


class_alias(AutomaticStatus::class, 'Google_Service_SecretManager_AutomaticStatus');
