<?php


namespace Google\Service\Compute;

class CustomerEncryptionKeyProtectedDisk extends \Google\Model
{
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $source;

  
  public function setDiskEncryptionKey(CustomerEncryptionKey $diskEncryptionKey)
  {
    $this->diskEncryptionKey = $diskEncryptionKey;
  }
  
  public function getDiskEncryptionKey()
  {
    return $this->diskEncryptionKey;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(CustomerEncryptionKeyProtectedDisk::class, 'Google_Service_Compute_CustomerEncryptionKeyProtectedDisk');
