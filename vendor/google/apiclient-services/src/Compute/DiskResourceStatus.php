<?php


namespace Google\Service\Compute;

class DiskResourceStatus extends \Google\Model
{
  protected $asyncPrimaryDiskType = DiskResourceStatusAsyncReplicationStatus::class;
  protected $asyncPrimaryDiskDataType = '';
  protected $asyncSecondaryDisksType = DiskResourceStatusAsyncReplicationStatus::class;
  protected $asyncSecondaryDisksDataType = 'map';

  
  public function setAsyncPrimaryDisk(DiskResourceStatusAsyncReplicationStatus $asyncPrimaryDisk)
  {
    $this->asyncPrimaryDisk = $asyncPrimaryDisk;
  }
  
  public function getAsyncPrimaryDisk()
  {
    return $this->asyncPrimaryDisk;
  }
  
  public function setAsyncSecondaryDisks($asyncSecondaryDisks)
  {
    $this->asyncSecondaryDisks = $asyncSecondaryDisks;
  }
  
  public function getAsyncSecondaryDisks()
  {
    return $this->asyncSecondaryDisks;
  }
}


class_alias(DiskResourceStatus::class, 'Google_Service_Compute_DiskResourceStatus');
