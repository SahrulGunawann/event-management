<?php


namespace Google\Service\SecretManager;

class ReplicaStatus extends \Google\Model
{
  protected $customerManagedEncryptionType = CustomerManagedEncryptionStatus::class;
  protected $customerManagedEncryptionDataType = '';
  
  public $location;

  
  public function setCustomerManagedEncryption(CustomerManagedEncryptionStatus $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(ReplicaStatus::class, 'Google_Service_SecretManager_ReplicaStatus');
