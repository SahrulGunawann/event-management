<?php


namespace Google\Service\Compute;

class SourceDiskEncryptionKey extends \Google\Model
{
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $sourceDisk;

  
  public function setDiskEncryptionKey(CustomerEncryptionKey $diskEncryptionKey)
  {
    $this->diskEncryptionKey = $diskEncryptionKey;
  }
  
  public function getDiskEncryptionKey()
  {
    return $this->diskEncryptionKey;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
  }
}


class_alias(SourceDiskEncryptionKey::class, 'Google_Service_Compute_SourceDiskEncryptionKey');
