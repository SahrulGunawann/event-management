<?php


namespace Google\Service\Storage;

class BucketEncryption extends \Google\Model
{
  protected $customerManagedEncryptionEnforcementConfigType = BucketEncryptionCustomerManagedEncryptionEnforcementConfig::class;
  protected $customerManagedEncryptionEnforcementConfigDataType = '';
  protected $customerSuppliedEncryptionEnforcementConfigType = BucketEncryptionCustomerSuppliedEncryptionEnforcementConfig::class;
  protected $customerSuppliedEncryptionEnforcementConfigDataType = '';
  
  public $defaultKmsKeyName;
  protected $googleManagedEncryptionEnforcementConfigType = BucketEncryptionGoogleManagedEncryptionEnforcementConfig::class;
  protected $googleManagedEncryptionEnforcementConfigDataType = '';

  
  public function setCustomerManagedEncryptionEnforcementConfig(BucketEncryptionCustomerManagedEncryptionEnforcementConfig $customerManagedEncryptionEnforcementConfig)
  {
    $this->customerManagedEncryptionEnforcementConfig = $customerManagedEncryptionEnforcementConfig;
  }
  
  public function getCustomerManagedEncryptionEnforcementConfig()
  {
    return $this->customerManagedEncryptionEnforcementConfig;
  }
  
  public function setCustomerSuppliedEncryptionEnforcementConfig(BucketEncryptionCustomerSuppliedEncryptionEnforcementConfig $customerSuppliedEncryptionEnforcementConfig)
  {
    $this->customerSuppliedEncryptionEnforcementConfig = $customerSuppliedEncryptionEnforcementConfig;
  }
  
  public function getCustomerSuppliedEncryptionEnforcementConfig()
  {
    return $this->customerSuppliedEncryptionEnforcementConfig;
  }
  
  public function setDefaultKmsKeyName($defaultKmsKeyName)
  {
    $this->defaultKmsKeyName = $defaultKmsKeyName;
  }
  
  public function getDefaultKmsKeyName()
  {
    return $this->defaultKmsKeyName;
  }
  
  public function setGoogleManagedEncryptionEnforcementConfig(BucketEncryptionGoogleManagedEncryptionEnforcementConfig $googleManagedEncryptionEnforcementConfig)
  {
    $this->googleManagedEncryptionEnforcementConfig = $googleManagedEncryptionEnforcementConfig;
  }
  
  public function getGoogleManagedEncryptionEnforcementConfig()
  {
    return $this->googleManagedEncryptionEnforcementConfig;
  }
}


class_alias(BucketEncryption::class, 'Google_Service_Storage_BucketEncryption');
