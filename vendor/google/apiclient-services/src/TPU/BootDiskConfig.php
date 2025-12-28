<?php


namespace Google\Service\TPU;

class BootDiskConfig extends \Google\Model
{
  protected $customerEncryptionKeyType = CustomerEncryptionKey::class;
  protected $customerEncryptionKeyDataType = '';

  
  public function setCustomerEncryptionKey(CustomerEncryptionKey $customerEncryptionKey)
  {
    $this->customerEncryptionKey = $customerEncryptionKey;
  }
  
  public function getCustomerEncryptionKey()
  {
    return $this->customerEncryptionKey;
  }
}


class_alias(BootDiskConfig::class, 'Google_Service_TPU_BootDiskConfig');
