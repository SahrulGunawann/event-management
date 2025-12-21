<?php


namespace Google\Service\SecretManager;

class Replica extends \Google\Model
{
  protected $customerManagedEncryptionType = CustomerManagedEncryption::class;
  protected $customerManagedEncryptionDataType = '';
  
  public $location;

  
  public function setCustomerManagedEncryption(CustomerManagedEncryption $customerManagedEncryption)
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


class_alias(Replica::class, 'Google_Service_SecretManager_Replica');
