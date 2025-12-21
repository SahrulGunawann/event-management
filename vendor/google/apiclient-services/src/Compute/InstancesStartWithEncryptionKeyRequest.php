<?php


namespace Google\Service\Compute;

class InstancesStartWithEncryptionKeyRequest extends \Google\Collection
{
  protected $collection_key = 'disks';
  protected $disksType = CustomerEncryptionKeyProtectedDisk::class;
  protected $disksDataType = 'array';

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
}


class_alias(InstancesStartWithEncryptionKeyRequest::class, 'Google_Service_Compute_InstancesStartWithEncryptionKeyRequest');
